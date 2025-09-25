<?php

namespace App\Http\Controllers\Ahhob\Auth;

use App\Http\Controllers\Ahhob\AhhobController;
use App\Models\Ahhob\TrustedDevice;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;
use Jenssegers\Agent\Agent;
use App\Services\SecurityLogService;
use App\Models\Ahhob\SecurityLog;

class TwoFactorChallengeController extends AhhobController
{
    /**
     * 2FA 인증 페이지 표시
     */
    public function show(): View
    {
        $user = session('login.user');
        
        if (!$user) {
            return redirect()->route('admin.login');
        }

        // 신뢰할 수 있는 기기인지 확인
        $deviceFingerprint = $this->generateDeviceFingerprint(request());
        $trustedDevice = TrustedDevice::where('user_id', $user->id)
            ->where('device_fingerprint', $deviceFingerprint)
            ->valid()
            ->first();

        if ($trustedDevice) {
            // 신뢰할 수 있는 기기에서 접속한 경우 자동 로그인
            $trustedDevice->updateLastUsed();
            Auth::login($user, session('login.remember', false));
            session()->forget(['login.user', 'login.remember']);
            return redirect()->intended(route('admin.dashboard'));
        }

        return view('admin.auth.two-factor.challenge');
    }

    /**
     * 2FA 인증 코드 검증
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'nullable|string|max:6',
            'recovery_code' => 'nullable|string'
        ], [
            'code.max' => '인증 코드는 6자리여야 합니다.',
        ]);

        $user = session('login.user');
        
        if (!$user) {
            return redirect()->route('admin.login')
                ->withErrors(['email' => '세션이 만료되었습니다. 다시 로그인해주세요.']);
        }

        $verified = false;

        // 일반 2FA 코드 검증
        if ($request->filled('code')) {
            $google2fa = new Google2FA();
            $secret = decrypt($user->two_factor_secret);
            
            $verified = $google2fa->verifyKey($secret, $request->code);
        }
        // 백업 복구 코드 검증
        elseif ($request->filled('recovery_code')) {
            $verified = $user->useRecoveryCode($request->recovery_code);
        }

        if (!$verified) {
            return back()->withErrors([
                'code' => '올바르지 않은 인증 코드입니다.',
            ]);
        }

        // 성공적으로 인증된 경우
        Auth::login($user, session('login.remember', false));
        // 2FA 인증 완료 표시
        session(['two_factor_authenticated' => true]);

        // 신뢰할 수 있는 기기로 저장할지 확인
        if ($request->boolean('trust_device')) {
            $this->createTrustedDevice($user, $request);
        }

        // 세션 정리
        session()->forget(['login.user', 'login.remember']);

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', '로그인이 완료되었습니다.');
    }

    /**
     * 백업 복구 코드 표시 토글
     */
    public function showRecovery(Request $request)
    {
        return response()->json(['show_recovery' => true]);
    }

    /**
     * 기기 지문 생성
     */
    private function generateDeviceFingerprint(Request $request): string
    {
        $agent = new Agent();
        
        $components = [
            $request->ip(),
            $agent->browser(),
            $agent->version($agent->browser()),
            $agent->platform(),
            $agent->version($agent->platform()),
            $request->header('User-Agent')
        ];

        return hash('sha256', implode('|', $components));
    }

    /**
     * 신뢰할 수 있는 기기 생성
     */
    private function createTrustedDevice($user, Request $request): void
    {
        $agent = new Agent();
        
        // 기존 신뢰할 수 있는 기기 중 같은 지문을 가진 것이 있다면 제거
        $deviceFingerprint = $this->generateDeviceFingerprint($request);
        TrustedDevice::where('user_id', $user->id)
            ->where('device_fingerprint', $deviceFingerprint)
            ->delete();

        // 디바이스명 생성
        $deviceName = $this->generateDeviceName($agent, $request->ip());

        TrustedDevice::create([
            'user_id' => $user->id,
            'device_name' => $deviceName,
            'device_fingerprint' => $deviceFingerprint,
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
            'last_used_at' => now(),
            'expires_at' => now()->addDays(30)
        ]);
    }

    /**
     * 기기명 생성
     */
    private function generateDeviceName(Agent $agent, string $ip): string
    {
        $device = 'Desktop';
        $browser = $agent->browser();
        $platform = $agent->platform();

        if ($agent->isMobile()) {
            $device = 'Mobile';
        } elseif ($agent->isTablet()) {
            $device = 'Tablet';
        }

        // 위치 정보 추가 (간단한 IP 기반)
        $location = $this->getLocationFromIp($ip);

        return sprintf('%s %s on %s %s', $device, $browser, $platform, $location);
    }

    /**
     * IP 기반 간단한 위치 정보 추출 (실제로는 GeoIP 서비스 사용)
     */
    private function getLocationFromIp(string $ip): string
    {
        // 로컬 개발환경의 경우
        if ($ip === '127.0.0.1' || $ip === '::1' || str_starts_with($ip, '192.168.')) {
            return '(Local)';
        }

        // 실제 환경에서는 MaxMind GeoIP2나 다른 지오로케이션 서비스 사용
        return '(Unknown Location)';
    }
}
