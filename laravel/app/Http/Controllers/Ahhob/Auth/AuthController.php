<?php

namespace App\Http\Controllers\Ahhob\Auth;

use App\Http\Controllers\Ahhob\AhhobController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Session;
use App\Services\CaptchaService;
use App\Services\SecurityLogService;
use App\Models\Ahhob\SecurityLog;

class AuthController extends AhhobController
{
    /**
     * 관리자 로그인 폼 표시
     * IP별 실패 횟수에 따라 CAPTCHA 표시 여부 결정
     */
    public function showLoginForm(Request $request, CaptchaService $captchaService)
    {
        // 1. 이미 로그인된 관리자는 대시보드로 리다이렉트
        if (Auth::check() && Auth::user()->role === "admin") {
            return redirect()->route("admin.dashboard");
        }

        // 2. 현재 사용자 IP 주소 확인
        $userIp = $request->ip();

        // 3. IP가 차단되었는지 확인 (5회 이상 실패 시 30분 차단)
        if ($captchaService->isBlocked($userIp)) {
            return view("admin.auth.login")->withErrors([
                "email" => "너무 많은 로그인 시도로 인해 30분간 차단되었습니다."
            ]);
        }

        // 4. CAPTCHA 표시 여부 결정 (3회 이상 실패 시 CAPTCHA 표시)
        $showCaptcha = $captchaService->shouldShowCaptcha($userIp);

        // 5. 로그인 페이지 반환 (CAPTCHA 표시 여부 포함)
        return view("admin.auth.login", [
            "showCaptcha" => $showCaptcha,
            "failureCount" => $showCaptcha ? "3회 이상 실패로 인한 보안 확인" : null
        ]);
    }

    /**
     * 관리자 로그인 처리
     * CAPTCHA 검증 및 브루트포스 공격 방지 포함
     * 모든 보안 이벤트는 SecurityLogService를 통해 기록됨
     */
    public function login(Request $request, CaptchaService $captchaService, SecurityLogService $securityLogService)
    {
        // 1. 현재 사용자 IP 주소 확인
        $userIp = $request->ip();

        // 2. IP 차단 상태 확인 (5회 이상 실패 시 차단됨)
        if ($captchaService->isBlocked($userIp)) {
            // 차단된 IP에서의 접속 시도 로깅
            $securityLogService->logIpBlocked(
                $userIp, 
                5, 
                "연속 로그인 실패로 인한 자동 차단 - 접속 시도 거부"
            );
            
            throw ValidationException::withMessages([
                "email" => "너무 많은 로그인 시도로 인해 30분간 차단되었습니다."
            ]);
        }

        // 3. 기본 입력 검증 (이메일, 비밀번호)
        $credentials = $request->validate([
            "email" => ["required", "email"],
            "password" => ["required"],
        ], [
            "email.required" => "이메일을 입력해주세요.",
            "email.email" => "올바른 이메일 형식을 입력해주세요.",
            "password.required" => "비밀번호를 입력해주세요.",
        ]);

        // 4. CAPTCHA 필요 여부 확인 및 검증
        if ($captchaService->shouldShowCaptcha($userIp)) {
            // CAPTCHA 입력값 검증
            $request->validate([
                "captcha_key" => ["required"],
                "captcha_answer" => ["required", "numeric"],
            ], [
                "captcha_key.required" => "보안 인증이 필요합니다. 페이지를 새로고침해주세요.",
                "captcha_answer.required" => "보안 문제의 답을 입력해주세요.",
                "captcha_answer.numeric" => "숫자만 입력 가능합니다.",
            ]);

            // CAPTCHA 답안 검증
            if (!$captchaService->verify($request->captcha_key, $request->captcha_answer)) {
                // CAPTCHA 실패 로깅
                $securityLogService->logCaptchaEvent(
                    $credentials["email"], 
                    false, 
                    [
                        "provided_answer" => $request->captcha_answer,
                        "captcha_key" => $request->captcha_key,
                        "user_ip" => $userIp
                    ]
                );
                
                // CAPTCHA 실패 시 로그인 실패로 기록
                $captchaService->recordFailure($userIp);
                
                throw ValidationException::withMessages([
                    "captcha_answer" => "보안 문제의 답이 올바르지 않습니다. 다시 확인해주세요."
                ]);
            } else {
                // CAPTCHA 성공 로깅
                $securityLogService->logCaptchaEvent(
                    $credentials["email"], 
                    true, 
                    [
                        "captcha_key" => $request->captcha_key,
                        "user_ip" => $userIp
                    ]
                );
            }
        }

        // 5. Remember me 옵션 확인
        $remember = $request->boolean("remember");

        // 6. 관리자 계정 로그인 시도
        if (Auth::attempt($credentials, false)) { // 일단 remember 없이 로그인
            $user = Auth::user();

            // 7. 관리자 권한 확인
            if ($user->role !== "admin") {
                Auth::logout();
                Session::invalidate();
                Session::regenerateToken();

                // 권한 없음 로깅 (보안 위험 - 일반 사용자가 관리자 패널 접근 시도)
                $securityLogService->logSuspiciousActivity(
                    "관리자 패널 무권한 접근 시도",
                    "일반 사용자 계정으로 관리자 패널 접근 시도",
                    [
                        "attempted_email" => $credentials["email"],
                        "user_role" => $user->role,
                        "user_ip" => $userIp
                    ]
                );

                // 권한 없음도 실패로 기록
                $captchaService->recordFailure($userIp);

                throw ValidationException::withMessages([
                    "email" => "관리자 권한이 없습니다."
                ]);
            }

            // 8. 로그인 성공 - 실패 기록 초기화
            $captchaService->clearFailures($userIp);

            // 9. 로그인 성공 로깅
            $securityLogService->logLoginAttempt(
                $credentials["email"], 
                true, 
                SecurityLog::AUTH_PASSWORD,
                [
                    "remember_me" => $remember,
                    "user_ip" => $userIp,
                    "requires_2fa" => $user->hasTwoFactorEnabled()
                ]
            );

            // 10. 2FA가 활성화된 경우 2FA 인증 단계로 이동
            if ($user->hasTwoFactorEnabled()) {
                Auth::logout(); // 일단 로그아웃

                // 2FA 챌린지 시작 로깅
                $securityLogService->log2FAEvent(
                    $user->id,
                    SecurityLog::EVENT_2FA_CHALLENGE,
                    true,
                    "authenticator_code"
                );

                // 세션에 사용자 정보 저장
                session([
                    "login.user" => $user,
                    "login.remember" => $remember
                ]);

                return redirect()->route("admin.two-factor.challenge");
            }

            // 11. 2FA가 비활성화된 경우 바로 로그인 완료
            if ($remember) {
                Auth::login($user, true); // remember 옵션으로 다시 로그인
            }

            $request->session()->regenerate();

            return redirect()->intended(route("admin.dashboard"))
                ->with("success", $user->name . "님, 환영합니다!");
        }

        // 12. 로그인 실패 - 실패 기록 및 에러 메시지
        $captchaService->recordFailure($userIp);

        // 13. 로그인 실패 로깅
        $securityLogService->logLoginAttempt(
            $credentials["email"], 
            false, 
            SecurityLog::AUTH_PASSWORD,
            [
                "failure_reason" => "invalid_credentials",
                "user_ip" => $userIp,
                "attempted_password_length" => strlen($credentials["password"])
            ]
        );

        throw ValidationException::withMessages([
            "email" => "입력하신 정보와 일치하는 계정을 찾을 수 없습니다.",
        ]);
    }

    /**
     * 관리자 로그아웃
     * 2FA 인증 세션 및 CAPTCHA 관련 세션 정리 포함
     * 로그아웃 이벤트도 보안 로그에 기록
     */
    public function logout(Request $request, CaptchaService $captchaService, SecurityLogService $securityLogService)
    {
        // 1. 현재 사용자 정보 저장 (로그아웃 전에 기록해야 함)
        $user = Auth::user();
        $userIp = $request->ip();

        // 2. 로그아웃 이벤트 로깅
        if ($user) {
            $securityLogService->log(
                SecurityLog::EVENT_LOGOUT,
                "사용자 ID {$user->id} ({$user->email}) 로그아웃",
                $request,
                [
                    "user_id" => $user->id,
                    "email" => $user->email,
                    "risk_level" => SecurityLog::RISK_LOW,
                    "event_category" => SecurityLog::CATEGORY_AUTHENTICATION,
                    "metadata" => [
                        "logout_type" => "user_requested",
                        "session_duration" => "unknown", // 향후 세션 시작 시간 추적 가능
                    ]
                ]
            );
        }

        // 3. 로그아웃 시 해당 IP의 실패 기록 초기화 (정상적인 로그아웃)
        $captchaService->clearFailures($userIp);

        // 4. Laravel Auth 로그아웃 처리
        Auth::logout();

        // 5. 2FA 인증 세션 정리
        $request->session()->forget("two_factor_authenticated");

        // 6. 세션 무효화 및 토큰 재생성
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route("admin.login")
            ->with("success", "성공적으로 로그아웃되었습니다.");
    }

    /**
     * 비밀번호 변경 폼 표시
     */
    public function showChangePasswordForm()
    {
        return view("admin.auth.change-password");
    }

    /**
     * 비밀번호 변경 처리
     * 비밀번호 변경 이벤트도 보안 로그에 기록
     */
    public function changePassword(Request $request, SecurityLogService $securityLogService)
    {
        $request->validate([
            "current_password" => ["required"],
            "password" => ["required", "min:8", "confirmed"],
        ], [
            "current_password.required" => "현재 비밀번호를 입력해주세요.",
            "password.required" => "새 비밀번호를 입력해주세요.",
            "password.min" => "비밀번호는 최소 8자 이상이어야 합니다.",
            "password.confirmed" => "비밀번호 확인이 일치하지 않습니다.",
        ]);

        $user = Auth::user();

        // 현재 비밀번호 확인
        if (!Hash::check($request->current_password, $user->password)) {
            // 비밀번호 변경 실패 로깅 (현재 비밀번호 오류)
            $securityLogService->logSuspiciousActivity(
                "비밀번호 변경 실패",
                "현재 비밀번호 불일치",
                [
                    "user_id" => $user->id,
                    "user_email" => $user->email,
                    "failure_reason" => "current_password_mismatch"
                ]
            );

            throw ValidationException::withMessages([
                "current_password" => "현재 비밀번호가 올바르지 않습니다.",
            ]);
        }

        // 새 비밀번호로 업데이트
        $user->update([
            "password" => Hash::make($request->password),
        ]);

        // 비밀번호 변경 성공 로깅
        $securityLogService->logPasswordChange($user->id, false);

        return redirect()->back()
            ->with("success", "비밀번호가 성공적으로 변경되었습니다.");
    }

    /**
     * 프로필 정보 폼 표시
     */
    public function showProfileForm()
    {
        return view("admin.auth.profile", [
            "user" => Auth::user()
        ]);
    }

    /**
     * 프로필 정보 업데이트
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            "name" => ["required", "string", "max:255"],
            "email" => ["required", "string", "email", "max:255", "unique:users,email," . $user->id],
            "bio" => ["nullable", "string", "max:500"],
        ], [
            "name.required" => "이름을 입력해주세요.",
            "name.max" => "이름은 255자를 초과할 수 없습니다.",
            "email.required" => "이메일을 입력해주세요.",
            "email.email" => "올바른 이메일 형식을 입력해주세요.",
            "email.unique" => "이미 사용 중인 이메일입니다.",
            "bio.max" => "소개는 500자를 초과할 수 없습니다.",
        ]);

        $user->update([
            "name" => $request->name,
            "email" => $request->email,
            "bio" => $request->bio,
        ]);

        return redirect()->back()
            ->with("success", "프로필이 성공적으로 업데이트되었습니다.");
    }
}
