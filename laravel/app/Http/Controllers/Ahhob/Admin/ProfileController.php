<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Http\Controllers\Ahhob\AhhobController;
use App\Http\Requests\Ahhob\UpdateProfileRequest;
use App\Http\Requests\Ahhob\ChangePasswordRequest;
use App\Http\Requests\Ahhob\VerifyEmailChangeRequest;
use App\Services\Ahhob\SecurityLogService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\Laravel\Facades\Image;

/**
 * 프로필 관리 컨트롤러
 *
 * 관리자의 프로필 정보 수정, 패스워드 변경, 이메일 변경 인증 등을 처리합니다.
 * Laravel 11 모범 사례를 적용하여 보안성과 사용자 경험을 최적화했습니다.
 *
 * @package App\Http\Controllers\Ahhob\Admin
 */
class ProfileController extends AhhobController
{
    /**
     * 보안 로그 서비스
     *
     * @var SecurityLogService
     */
    protected SecurityLogService $securityLogService;

    /**
     * 생성자 - 의존성 주입
     *
     * @param SecurityLogService $securityLogService
     */
    public function __construct(SecurityLogService $securityLogService)
    {
        $this->securityLogService = $securityLogService;
    }

    /**
     * 프로필 관리 페이지 표시
     *
     * 현재 로그인한 관리자의 프로필 정보와 설정을 표시합니다.
     *
     * @return View
     */
    public function index(): View
    {
        // 현재 인증된 사용자 정보 가져오기
        $user = Auth::user();

        // 최근 프로필 변경 이력 조회 (보안 로그에서)
        $recentChanges = $this->securityLogService->getRecentSecurityLogs(
            $user->id,
            ['profile_updated', 'password_changed', 'email_change_requested'],
            10
        );

        // 신뢰 기기 목록 조회
        $trustedDevices = $user->trustedDevices()
            ->valid()
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.profile.index', compact(
            'user',
            'recentChanges',
            'trustedDevices'
        ));
    }

    /**
     * 프로필 정보 수정 처리
     *
     * 이름, 이메일, bio, 아바타 등의 프로필 정보를 수정합니다.
     * 이메일 변경 시에는 인증 메일을 발송합니다.
     *
     * @param UpdateProfileRequest $request
     * @return RedirectResponse
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        try {
            // 현재 사용자 정보 가져오기
            $user = Auth::user();
            $originalEmail = $user->email;

            // 검증된 데이터 가져오기
            $validated = $request->validated();

            // 아바타 파일 처리
            if ($request->hasFile('avatar')) {
                $validated['avatar'] = $this->handleAvatarUpload($request->file('avatar'), $user);
            }

            // 이메일 변경 여부 확인
            $emailChanged = $validated['email'] !== $originalEmail;

            if ($emailChanged) {
                // 이메일 변경 시 인증 처리
                $this->handleEmailChange($user, $validated['email']);

                // 이메일은 일단 업데이트하지 않고 기존 이메일 유지
                unset($validated['email']);

                // 보안 로그 기록
                $this->securityLogService->logSecurityEvent(
                    $user->id,
                    'email_change_requested',
                    '이메일 변경 요청됨',
                    ['old_email' => $originalEmail, 'new_email' => $request->email],
                    'medium'
                );

                $message = '프로필이 업데이트되었습니다. 이메일 변경을 완료하려면 새 이메일로 발송된 인증 링크를 클릭해주세요.';
            } else {
                $message = '프로필이 성공적으로 업데이트되었습니다.';
            }

            // 사용자 정보 업데이트
            $user->update($validated);

            // 보안 로그 기록
            $this->securityLogService->logSecurityEvent(
                $user->id,
                'profile_updated',
                '프로필 정보 업데이트됨',
                ['fields' => array_keys($validated)],
                'low'
            );

            return redirect()
                ->route('admin.profile.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            // 에러 로그 기록
            \Log::error('프로필 업데이트 실패', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', '프로필 업데이트 중 오류가 발생했습니다. 다시 시도해주세요.');
        }
    }

    /**
     * 패스워드 변경 처리
     *
     * 현재 패스워드를 확인한 후 새 패스워드로 변경합니다.
     * 변경 후 모든 세션을 무효화하여 보안을 강화합니다.
     *
     * @param ChangePasswordRequest $request
     * @return RedirectResponse
     */
    public function changePassword(ChangePasswordRequest $request): RedirectResponse
    {
        try {
            // 현재 사용자 정보 가져오기
            $user = Auth::user();

            // 검증된 데이터 가져오기
            $validated = $request->validated();

            // 새 패스워드로 업데이트
            $user->update([
                'password' => Hash::make($validated['new_password'])
            ]);

            // 보안 로그 기록
            $this->securityLogService->logSecurityEvent(
                $user->id,
                'password_changed',
                '패스워드 변경됨',
                ['ip' => request()->ip()],
                'medium'
            );

            // 현재 세션을 제외한 모든 세션 무효화 (보안 강화)
            Auth::logoutOtherDevices($validated['new_password']);

            return redirect()
                ->route('admin.profile.index')
                ->with('success', '패스워드가 성공적으로 변경되었습니다. 보안을 위해 다른 기기의 세션이 종료되었습니다.');

        } catch (\Exception $e) {
            // 에러 로그 기록
            \Log::error('패스워드 변경 실패', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()
                ->back()
                ->with('error', '패스워드 변경 중 오류가 발생했습니다. 다시 시도해주세요.');
        }
    }

    /**
     * 이메일 변경 인증 처리
     *
     * 이메일 변경 인증 토큰을 확인하고 새 이메일로 변경합니다.
     *
     * @param VerifyEmailChangeRequest $request
     * @return RedirectResponse
     */
    public function verifyEmailChange(VerifyEmailChangeRequest $request): RedirectResponse
    {
        try {
            // 검증된 데이터 가져오기
            $validated = $request->validated();

            // 캐시에서 이메일 변경 요청 정보 확인
            $cacheKey = "email_change_{$validated['token']}";
            $emailChangeData = cache()->get($cacheKey);

            if (!$emailChangeData || $emailChangeData['user_id'] !== Auth::id()) {
                return redirect()
                    ->route('admin.profile.index')
                    ->with('error', '유효하지 않거나 만료된 인증 토큰입니다.');
            }

            // 현재 사용자 정보 가져오기
            $user = Auth::user();
            $oldEmail = $user->email;

            // 이메일 업데이트
            $user->update([
                'email' => $validated['new_email'],
                'email_verified_at' => now()
            ]);

            // 캐시에서 인증 토큰 삭제
            cache()->forget($cacheKey);

            // 보안 로그 기록
            $this->securityLogService->logSecurityEvent(
                $user->id,
                'email_changed',
                '이메일 변경 완료됨',
                ['old_email' => $oldEmail, 'new_email' => $validated['new_email']],
                'high'
            );

            return redirect()
                ->route('admin.profile.index')
                ->with('success', '이메일이 성공적으로 변경되었습니다.');

        } catch (\Exception $e) {
            // 에러 로그 기록
            \Log::error('이메일 변경 인증 실패', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()
                ->route('admin.profile.index')
                ->with('error', '이메일 변경 인증 중 오류가 발생했습니다. 다시 시도해주세요.');
        }
    }

    /**
     * 아바타 이미지 업로드 처리
     *
     * 업로드된 아바타 이미지를 최적화하고 저장합니다.
     * 기존 아바타가 있다면 삭제합니다.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param \App\Models\User $user
     * @return string
     */
    protected function handleAvatarUpload($file, $user): string
    {
        try {
            // 기존 아바타 삭제 (기본 아바타가 아닌 경우)
            if ($user->avatar && !str_contains($user->avatar, 'ui-avatars.com')) {
                Storage::disk('public')->delete($user->avatar);
            }

            // 새 파일명 생성 (UUID 기반)
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $avatarPath = 'avatars/' . $filename;

            // Intervention Image를 사용하여 이미지 최적화
            $image = Image::read($file->getPathname());

            // 정사각형으로 크롭하고 300x300으로 리사이즈
            $image->cover(300, 300);

            // 품질 90%로 저장
            $image->toJpeg(90);

            // Storage에 저장
            Storage::disk('public')->put($avatarPath, $image->encode());

            return $avatarPath;

        } catch (\Exception $e) {
            // 에러 로그 기록
            \Log::error('아바타 업로드 실패', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw new \Exception('아바타 업로드 중 오류가 발생했습니다.');
        }
    }

    /**
     * 이메일 변경 처리
     *
     * 새 이메일로 인증 링크를 발송하고 캐시에 요청 정보를 저장합니다.
     *
     * @param \App\Models\User $user
     * @param string $newEmail
     * @return void
     */
    protected function handleEmailChange($user, string $newEmail): void
    {
        try {
            // 인증 토큰 생성
            $token = Str::random(60);

            // 캐시에 이메일 변경 요청 정보 저장 (1시간 유효)
            $cacheKey = "email_change_{$token}";
            cache()->put($cacheKey, [
                'user_id' => $user->id,
                'old_email' => $user->email,
                'new_email' => $newEmail,
                'token' => $token,
                'created_at' => now()
            ], now()->addHour());

            // 인증 메일 발송 (새 이메일로)
            $verificationUrl = route('admin.profile.verify-email', ['token' => $token]);

            // 간단한 인증 메일 발송 (실제 운영에서는 Mailable 클래스 사용 권장)
            Mail::raw(
                "안녕하세요 {$user->name}님,\n\n" .
                "이메일 변경을 완료하려면 아래 링크를 클릭해주세요:\n\n" .
                $verificationUrl . "\n\n" .
                "이 링크는 1시간 동안 유효합니다.\n\n" .
                "감사합니다.",
                function ($message) use ($newEmail, $user) {
                    $message->to($newEmail)
                            ->subject('[' . config('app.name') . '] 이메일 변경 인증');
                }
            );

        } catch (\Exception $e) {
            // 에러 로그 기록
            \Log::error('이메일 변경 인증 메일 발송 실패', [
                'user_id' => $user->id,
                'new_email' => $newEmail,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw new \Exception('인증 메일 발송 중 오류가 발생했습니다.');
        }
    }

    /**
     * 신뢰 기기 삭제
     *
     * 지정된 신뢰 기기를 삭제합니다.
     *
     * @param Request $request
     * @param int $deviceId
     * @return RedirectResponse
     */
    public function removeTrustedDevice(Request $request, int $deviceId): RedirectResponse
    {
        try {
            $user = Auth::user();

            // 현재 사용자의 신뢰 기기인지 확인 후 삭제
            $device = $user->trustedDevices()->findOrFail($deviceId);
            $device->delete();

            // 보안 로그 기록
            $this->securityLogService->logSecurityEvent(
                $user->id,
                'trusted_device_removed',
                '신뢰 기기 삭제됨',
                ['device_name' => $device->device_name],
                'medium'
            );

            return redirect()
                ->route('admin.profile.index')
                ->with('success', '신뢰 기기가 삭제되었습니다.');

        } catch (\Exception $e) {
            // 에러 로그 기록
            \Log::error('신뢰 기기 삭제 실패', [
                'user_id' => Auth::id(),
                'device_id' => $deviceId,
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->back()
                ->with('error', '신뢰 기기 삭제 중 오류가 발생했습니다.');
        }
    }
}