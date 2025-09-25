<?php

namespace App\Services;

use App\Models\Ahhob\SecurityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Jenssegers\Agent\Agent;

/**
 * 보안 로그 서비스
 * 
 * 시스템의 모든 보안 이벤트를 체계적으로 로깅하고 분석하는 서비스
 * 로그인 시도, 인증 실패, 의심스러운 활동 등을 추적하여 보안 모니터링 제공
 */
class SecurityLogService
{
    /**
     * 보안 이벤트 로그 생성
     * 
     * @param string $eventType 이벤트 타입
     * @param string $description 이벤트 설명
     * @param Request|null $request HTTP 요청 객체
     * @param array $options 추가 옵션
     * @return SecurityLog
     */
    public function log(
        string $eventType,
        string $description,
        ?Request $request = null,
        array $options = []
    ): SecurityLog {
        // 1. 요청 객체가 없으면 현재 요청 사용
        $request = $request ?? request();
        
        // 2. 기본 로그 데이터 구성
        $logData = $this->buildBaseLogData($eventType, $description, $request);
        
        // 3. 추가 옵션 데이터 병합
        $logData = array_merge($logData, $options);
        
        // 4. 위험도 자동 계산 (옵션에 없는 경우)
        if (!isset($logData['risk_level'])) {
            $logData['risk_level'] = $this->calculateRiskLevel($eventType, $logData);
        }
        
        // 5. 의심스러운 활동 자동 감지
        if (!isset($logData['is_suspicious'])) {
            $logData['is_suspicious'] = $this->detectSuspiciousActivity($eventType, $logData);
        }
        
        // 6. 보안 로그 생성 및 반환
        return SecurityLog::create($logData);
    }

    /**
     * 로그인 시도 로깅
     * 
     * @param string $email 시도된 이메일
     * @param bool $success 성공 여부
     * @param string|null $authMethod 인증 방법
     * @param array $metadata 추가 메타데이터
     * @return SecurityLog
     */
    public function logLoginAttempt(
        string $email,
        bool $success,
        ?string $authMethod = SecurityLog::AUTH_PASSWORD,
        array $metadata = []
    ): SecurityLog {
        // 1. 성공/실패에 따른 이벤트 타입 결정
        $eventType = $success ? SecurityLog::EVENT_LOGIN_SUCCESS : SecurityLog::EVENT_LOGIN_FAILED;
        
        // 2. 성공/실패에 따른 설명 생성
        $description = $success
            ? "\"{$email}\" 계정 로그인 성공"
            : "\"{$email}\" 계정 로그인 실패 - 잘못된 인증 정보";
        
        // 3. 위험도 설정 (실패는 medium, 성공은 low)
        $riskLevel = $success ? SecurityLog::RISK_LOW : SecurityLog::RISK_MEDIUM;
        
        // 4. 사용자 ID 조회 (성공한 경우)
        $userId = $success && Auth::check() ? Auth::id() : null;
        
        // 5. 메타데이터에 인증 방법 추가
        $metadata['auth_method_used'] = $authMethod;
        $metadata['login_success'] = $success;
        
        return $this->log($eventType, $description, null, [
            'email' => $email,
            'user_id' => $userId,
            'auth_method' => $authMethod,
            'risk_level' => $riskLevel,
            'metadata' => $metadata,
            'event_category' => SecurityLog::CATEGORY_AUTHENTICATION,
        ]);
    }

    /**
     * CAPTCHA 이벤트 로깅
     * 
     * @param string $email 시도된 이메일
     * @param bool $success CAPTCHA 성공 여부
     * @param array $metadata 추가 메타데이터
     * @return SecurityLog
     */
    public function logCaptchaEvent(
        string $email,
        bool $success,
        array $metadata = []
    ): SecurityLog {
        // 1. 성공/실패에 따른 이벤트 타입 및 설명
        if ($success) {
            $eventType = SecurityLog::EVENT_LOGIN_ATTEMPT;
            $description = "\"{$email}\" 계정 CAPTCHA 인증 성공";
            $riskLevel = SecurityLog::RISK_LOW;
        } else {
            $eventType = SecurityLog::EVENT_CAPTCHA_FAILED;
            $description = "\"{$email}\" 계정 CAPTCHA 인증 실패 - 잘못된 답안";
            $riskLevel = SecurityLog::RISK_HIGH; // CAPTCHA 실패는 위험도 높음
        }
        
        // 2. 메타데이터에 CAPTCHA 관련 정보 추가
        $metadata['captcha_success'] = $success;
        $metadata['security_check'] = 'captcha';
        
        return $this->log($eventType, $description, null, [
            'email' => $email,
            'risk_level' => $riskLevel,
            'metadata' => $metadata,
            'event_category' => SecurityLog::CATEGORY_AUTHENTICATION,
            'is_suspicious' => !$success, // 실패시 의심스러운 활동으로 분류
        ]);
    }

    /**
     * IP 차단 이벤트 로깅
     * 
     * @param string $ipAddress 차단된 IP 주소
     * @param int $attemptCount 시도 횟수
     * @param string $reason 차단 이유
     * @return SecurityLog
     */
    public function logIpBlocked(
        string $ipAddress,
        int $attemptCount,
        string $reason = '다수의 로그인 실패'
    ): SecurityLog {
        $description = "IP {$ipAddress} 주소 차단 - {$reason} (총 {$attemptCount}회 시도)";
        
        return $this->log(SecurityLog::EVENT_IP_BLOCKED, $description, null, [
            'ip_address' => $ipAddress,
            'attempt_count' => $attemptCount,
            'is_blocked' => true,
            'is_suspicious' => true,
            'risk_level' => SecurityLog::RISK_CRITICAL, // IP 차단은 최고 위험도
            'metadata' => [
                'block_reason' => $reason,
                'total_attempts' => $attemptCount,
                'auto_blocked' => true,
            ],
            'event_category' => SecurityLog::CATEGORY_SUSPICIOUS_ACTIVITY,
        ]);
    }

    /**
     * 2FA 이벤트 로깅
     * 
     * @param int $userId 사용자 ID
     * @param string $eventType 2FA 이벤트 타입
     * @param bool $success 성공 여부
     * @param string $method 2FA 방법 (코드/복구코드)
     * @return SecurityLog
     */
    public function log2FAEvent(
        int $userId,
        string $eventType,
        bool $success,
        string $method = 'authenticator_code'
    ): SecurityLog {
        // 1. 성공/실패에 따른 설명 생성
        $methodName = $method === 'recovery_code' ? '복구 코드' : '인증 앱 코드';
        $statusText = $success ? '성공' : '실패';
        $description = "사용자 ID {$userId} - 2FA {$methodName} 인증 {$statusText}";
        
        // 2. 위험도 설정
        $riskLevel = $success ? SecurityLog::RISK_LOW : SecurityLog::RISK_HIGH;
        
        return $this->log($eventType, $description, null, [
            'user_id' => $userId,
            'auth_method' => SecurityLog::AUTH_2FA,
            'two_factor_used' => true,
            'risk_level' => $riskLevel,
            'is_suspicious' => !$success, // 실패시 의심스러운 활동
            'metadata' => [
                '2fa_method' => $method,
                '2fa_success' => $success,
            ],
            'event_category' => SecurityLog::CATEGORY_AUTHENTICATION,
        ]);
    }

    /**
     * 비밀번호 변경 로깅
     * 
     * @param int $userId 사용자 ID
     * @param bool $forced 강제 변경 여부
     * @return SecurityLog
     */
    public function logPasswordChange(int $userId, bool $forced = false): SecurityLog
    {
        $description = $forced 
            ? "사용자 ID {$userId} - 관리자에 의한 강제 비밀번호 변경"
            : "사용자 ID {$userId} - 사용자 요청 비밀번호 변경";
        
        return $this->log(SecurityLog::EVENT_PASSWORD_CHANGE, $description, null, [
            'user_id' => $userId,
            'risk_level' => $forced ? SecurityLog::RISK_HIGH : SecurityLog::RISK_LOW,
            'metadata' => [
                'forced_change' => $forced,
                'change_method' => $forced ? 'admin_forced' : 'user_requested',
            ],
            'event_category' => SecurityLog::CATEGORY_AUTHENTICATION,
        ]);
    }

    /**
     * 의심스러운 활동 로깅
     * 
     * @param string $activity 활동 내용
     * @param string $reason 의심스러운 이유
     * @param array $evidenceData 증거 데이터
     * @return SecurityLog
     */
    public function logSuspiciousActivity(
        string $activity,
        string $reason,
        array $evidenceData = []
    ): SecurityLog {
        $description = "의심스러운 활동 감지: {$activity} - {$reason}";
        
        return $this->log(SecurityLog::EVENT_SUSPICIOUS_ACTIVITY, $description, null, [
            'is_suspicious' => true,
            'risk_level' => SecurityLog::RISK_HIGH,
            'metadata' => array_merge([
                'activity_type' => $activity,
                'suspicion_reason' => $reason,
                'detected_at' => now()->toISOString(),
            ], $evidenceData),
            'event_category' => SecurityLog::CATEGORY_SUSPICIOUS_ACTIVITY,
        ]);
    }

    /**
     * 기본 로그 데이터 구성
     * 
     * @param string $eventType 이벤트 타입
     * @param string $description 설명
     * @param Request $request 요청 객체
     * @return array
     */
    private function buildBaseLogData(
        string $eventType,
        string $description,
        Request $request
    ): array {
        // 1. Agent 라이브러리로 디바이스 정보 수집
        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());
        
        // 2. 디바이스 핑거프린트 생성 (TwoFactorChallengeController와 동일한 방식)
        $deviceFingerprint = $this->generateDeviceFingerprint($request, $agent);
        
        return [
            // 기본 이벤트 정보
            'event_type' => $eventType,
            'event_description' => $description,
            'created_at' => now(),
            
            // 네트워크 정보
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            
            // 세션 및 요청 정보
            'session_id' => $request->session()->getId(),
            'request_method' => $request->method(),
            'referrer_url' => $request->header('referer'),
            'device_fingerprint' => $deviceFingerprint,
            
            // 사용자 정보 (로그인된 경우)
            'user_id' => Auth::id(),
            'email' => Auth::user()?->email,
            
            // 기본 메타데이터
            'metadata' => [
                'browser' => $agent->browser(),
                'browser_version' => $agent->version($agent->browser()),
                'platform' => $agent->platform(),
                'platform_version' => $agent->version($agent->platform()),
                'device_type' => $this->getDeviceType($agent),
                'is_mobile' => $agent->isMobile(),
                'is_tablet' => $agent->isTablet(),
                'is_desktop' => $agent->isDesktop(),
            ],
        ];
    }

    /**
     * 디바이스 핑거프린트 생성
     * 
     * @param Request $request 요청 객체
     * @param Agent $agent Agent 객체
     * @return string
     */
    private function generateDeviceFingerprint(Request $request, Agent $agent): string
    {
        $components = [
            $request->ip(),
            $agent->browser(),
            $agent->version($agent->browser()),
            $agent->platform(),
            $agent->version($agent->platform()),
            $request->userAgent(),
        ];

        return hash('sha256', implode('|', $components));
    }

    /**
     * 디바이스 타입 결정
     * 
     * @param Agent $agent Agent 객체
     * @return string
     */
    private function getDeviceType(Agent $agent): string
    {
        if ($agent->isMobile()) return 'mobile';
        if ($agent->isTablet()) return 'tablet';
        if ($agent->isDesktop()) return 'desktop';
        return 'unknown';
    }

    /**
     * 위험도 자동 계산
     * 
     * @param string $eventType 이벤트 타입
     * @param array $logData 로그 데이터
     * @return string
     */
    private function calculateRiskLevel(string $eventType, array $logData): string
    {
        // 1. 이벤트 타입별 기본 위험도
        $baseRiskLevels = [
            SecurityLog::EVENT_LOGIN_SUCCESS => SecurityLog::RISK_LOW,
            SecurityLog::EVENT_LOGIN_FAILED => SecurityLog::RISK_MEDIUM,
            SecurityLog::EVENT_CAPTCHA_FAILED => SecurityLog::RISK_HIGH,
            SecurityLog::EVENT_IP_BLOCKED => SecurityLog::RISK_CRITICAL,
            SecurityLog::EVENT_2FA_FAILED => SecurityLog::RISK_HIGH,
            SecurityLog::EVENT_SUSPICIOUS_ACTIVITY => SecurityLog::RISK_HIGH,
        ];
        
        $baseRisk = $baseRiskLevels[$eventType] ?? SecurityLog::RISK_MEDIUM;
        
        // 2. 추가 요인으로 위험도 조정
        // 차단된 시도는 위험도 상승
        if ($logData['is_blocked'] ?? false) {
            return SecurityLog::RISK_CRITICAL;
        }
        
        // 의심스러운 활동은 위험도 상승
        if ($logData['is_suspicious'] ?? false) {
            return $this->elevateRiskLevel($baseRisk);
        }
        
        return $baseRisk;
    }

    /**
     * 의심스러운 활동 자동 감지
     * 
     * @param string $eventType 이벤트 타입
     * @param array $logData 로그 데이터
     * @return bool
     */
    private function detectSuspiciousActivity(string $eventType, array $logData): bool
    {
        // 1. 차단된 시도는 의심스러운 활동
        if ($logData['is_blocked'] ?? false) {
            return true;
        }
        
        // 2. CAPTCHA 실패는 의심스러운 활동
        if ($eventType === SecurityLog::EVENT_CAPTCHA_FAILED) {
            return true;
        }
        
        // 3. 짧은 시간 내 다수 실패
        if (isset($logData['attempt_count']) && $logData['attempt_count'] >= 3) {
            return true;
        }
        
        // 4. 알려지지 않은 디바이스에서의 로그인 시도 (향후 구현)
        // 5. 비정상적인 지역에서의 접속 (향후 구현)
        
        return false;
    }

    /**
     * 위험도 단계 상승
     * 
     * @param string $currentLevel 현재 위험도
     * @return string
     */
    private function elevateRiskLevel(string $currentLevel): string
    {
        $levels = [
            SecurityLog::RISK_LOW => SecurityLog::RISK_MEDIUM,
            SecurityLog::RISK_MEDIUM => SecurityLog::RISK_HIGH,
            SecurityLog::RISK_HIGH => SecurityLog::RISK_CRITICAL,
            SecurityLog::RISK_CRITICAL => SecurityLog::RISK_CRITICAL,
        ];
        
        return $levels[$currentLevel] ?? SecurityLog::RISK_MEDIUM;
    }

    /**
     * 보안 통계 조회
     * 
     * @param int $days 조회할 일수 (기본 7일)
     * @return array
     */
    public function getSecurityStats(int $days = 7): array
    {
        $startDate = now()->subDays($days);
        
        return [
            'total_events' => SecurityLog::where('created_at', '>=', $startDate)->count(),
            'suspicious_activities' => SecurityLog::where('created_at', '>=', $startDate)
                ->where('is_suspicious', true)->count(),
            'blocked_attempts' => SecurityLog::where('created_at', '>=', $startDate)
                ->where('is_blocked', true)->count(),
            'login_failures' => SecurityLog::where('created_at', '>=', $startDate)
                ->where('event_type', SecurityLog::EVENT_LOGIN_FAILED)->count(),
            'captcha_failures' => SecurityLog::where('created_at', '>=', $startDate)
                ->where('event_type', SecurityLog::EVENT_CAPTCHA_FAILED)->count(),
            'critical_events' => SecurityLog::where('created_at', '>=', $startDate)
                ->where('risk_level', SecurityLog::RISK_CRITICAL)->count(),
        ];
    }
}
