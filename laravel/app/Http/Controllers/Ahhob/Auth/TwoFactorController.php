<?php

namespace App\Http\Controllers\Ahhob\Auth;

use App\Http\Controllers\Ahhob\AhhobController;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use PragmaRX\Google2FA\Google2FA;
use PragmaRX\Google2FA\Exceptions\InvalidCharactersException;

/**
 * 2FA (Two Factor Authentication) 컨트롤러
 *
 * Google Authenticator를 이용한 이중 인증 시스템을 관리합니다.
 * TOTP (Time-based One-Time Password) 방식을 사용합니다.
 *
 * @package App\Http\Controllers\Ahhob\Auth
 */
class TwoFactorController extends AhhobController
{
    /**
     * Google 2FA 인스턴스
     *
     * @var Google2FA
     */
    private Google2FA $google2fa;

    /**
     * 생성자
     */
    public function __construct()
    {
        parent::__construct();
        $this->google2fa = new Google2FA();
    }

    /**
     * 2FA 설정 페이지 표시
     *
     * @return View
     */
    public function show(): View
    {
        $user = Auth::user();

        // 2FA가 이미 활성화된 경우
        if ($user->hasTwoFactorEnabled()) {
            return view('admin.auth.two-factor.manage', [
                'user' => $user,
                'recoveryCodes' => $user->two_factor_recovery_codes ?? [],
                'trustedDevices' => $user->trustedDevices()->valid()->get(),
            ]);
        }

        // 2FA 설정이 진행 중인 경우
        if ($user->hasTwoFactorPending()) {
            $qrCodeUrl = $this->generateQrCodeUrl($user);

            return view('admin.auth.two-factor.confirm', [
                'user' => $user,
                'qrCodeUrl' => $qrCodeUrl,
                'secret' => $user->two_factor_secret,
            ]);
        }

        // 2FA 미설정 상태
        return view('admin.auth.two-factor.enable');
    }

    /**
     * 2FA 활성화 시작
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function enable(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // 이미 활성화된 경우
        if ($user->hasTwoFactorEnabled()) {
            return redirect()->route('admin.two-factor.show')
                ->with('error', '2FA가 이미 활성화되어 있습니다.');
        }

        // 시크릿 키 생성
        $secret = $this->google2fa->generateSecretKey();

        // 사용자에게 시크릿 저장 (아직 확인되지 않음)
        $user->update([
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => null,
        ]);

        return redirect()->route('admin.two-factor.show')
            ->with('success', '2FA 설정을 시작했습니다. QR 코드를 스캔하고 인증 코드를 입력하세요.');
    }

    /**
     * 2FA 설정 확인 및 완료
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function confirm(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ], [
            'code.required' => '인증 코드를 입력해주세요.',
            'code.size' => '인증 코드는 6자리여야 합니다.',
        ]);

        $user = Auth::user();

        // 2FA가 설정되지 않은 경우
        if (!$user->two_factor_secret) {
            return redirect()->route('admin.two-factor.show')
                ->with('error', '2FA 설정을 먼저 시작해주세요.');
        }

        // 코드 검증
        try {
            $isValid = $this->google2fa->verifyKey($user->two_factor_secret, $request->code);
        } catch (InvalidCharactersException $e) {
            throw ValidationException::withMessages([
                'code' => '잘못된 인증 코드 형식입니다.',
            ]);
        }

        if (!$isValid) {
            throw ValidationException::withMessages([
                'code' => '인증 코드가 올바르지 않습니다.',
            ]);
        }

        // 2FA 활성화 완료
        $user->update([
            'two_factor_confirmed_at' => now(),
        ]);

        // 백업 복구 코드 생성
        $recoveryCodes = $user->generateRecoveryCodes();

        return redirect()->route('admin.two-factor.show')
            ->with('success', '2FA가 성공적으로 활성화되었습니다!')
            ->with('recoveryCodes', $recoveryCodes);
    }

    /**
     * 2FA 비활성화
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function disable(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => 'required',
        ], [
            'password.required' => '비밀번호를 입력해주세요.',
        ]);

        $user = Auth::user();

        // 비밀번호 확인
        if (!$user->password || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'password' => '비밀번호가 올바르지 않습니다.',
            ]);
        }

        // 2FA 관련 데이터 제거
        $user->update([
            'two_factor_secret' => null,
            'two_factor_confirmed_at' => null,
            'two_factor_recovery_codes' => null,
        ]);

        // 모든 신뢰 기기 제거
        $user->trustedDevices()->delete();

        return redirect()->route('admin.two-factor.show')
            ->with('success', '2FA가 비활성화되었습니다.');
    }

    /**
     * 백업 복구 코드 재생성
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function regenerateRecoveryCodes(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->hasTwoFactorEnabled()) {
            return redirect()->route('admin.two-factor.show')
                ->with('error', '2FA가 활성화되지 않았습니다.');
        }

        $recoveryCodes = $user->generateRecoveryCodes();

        return redirect()->route('admin.two-factor.show')
            ->with('success', '새로운 백업 코드가 생성되었습니다!')
            ->with('recoveryCodes', $recoveryCodes);
    }

    /**
     * QR 코드 URL 생성
     *
     * @param User $user
     * @return string
     */
    private function generateQrCodeUrl($user): string
    {
        $company = config('app.name', 'Laravel Blog');
        $email = $user->email;
        $secret = $user->two_factor_secret;

        return $this->google2fa->getQRCodeUrl(
            $company,
            $email,
            $secret
        );
    }
}
