<?php

namespace App\Models\Ahhob;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

/**
 * 보안 로그 모델
 * 
 * 시스템의 모든 보안 관련 이벤트를 추적하고 기록하는 모델
 * 로그인 시도, 2FA 인증, CAPTCHA 검증, IP 차단 등의 이벤트를 관리
 */
class SecurityLog extends Model
{
    use HasFactory;

    /**
     * 테이블명 지정
     */
    protected $table = 'security_logs';

    /**
     * updated_at 컬럼 사용 안 함 (로그는 수정되지 않음)
     */
    public $timestamps = false;

    /**
     * 대량 할당 가능한 속성들
     */
    protected $fillable = [
        // 기본 이벤트 정보
        'event_type',
        'event_category',
        'event_description',
        
        // 사용자 관련 정보
        'user_id',
        'email',
        'user_agent',
        
        // 네트워크 정보
        'ip_address',
        'country_code',
        'city',
        'location_data',
        
        // 보안 컨텍스트
        'risk_level',
        'is_suspicious',
        'is_blocked',
        'attempt_count',
        
        // 세션 및 인증 정보
        'session_id',
        'device_fingerprint',
        'auth_method',
        'two_factor_used',
        
        // 추가 메타데이터
        'metadata',
        'referrer_url',
        'request_method',
        
        // 시간 정보
        'created_at',
        'resolved_at',
    ];

    /**
     * 속성 타입 캐스팅
     */
    protected $casts = [
        'location_data' => 'array', // JSON을 배열로 캐스팅
        'metadata' => 'array', // JSON을 배열로 캐스팅
        'is_suspicious' => 'boolean',
        'is_blocked' => 'boolean',
        'two_factor_used' => 'boolean',
        'created_at' => 'datetime',
        'resolved_at' => 'datetime',
        'attempt_count' => 'integer',
    ];

    /**
     * 이벤트 타입 상수 정의 (타입 안전성을 위해)
     */
    public const EVENT_LOGIN_ATTEMPT = 'login_attempt'; // 로그인 시도
    public const EVENT_LOGIN_SUCCESS = 'login_success'; // 로그인 성공
    public const EVENT_LOGIN_FAILED = 'login_failed'; // 로그인 실패
    public const EVENT_CAPTCHA_REQUIRED = 'captcha_required'; // CAPTCHA 표시
    public const EVENT_CAPTCHA_FAILED = 'captcha_failed'; // CAPTCHA 실패
    public const EVENT_IP_BLOCKED = 'ip_blocked'; // IP 차단
    public const EVENT_2FA_CHALLENGE = '2fa_challenge'; // 2FA 인증 요청
    public const EVENT_2FA_SUCCESS = '2fa_success'; // 2FA 인증 성공
    public const EVENT_2FA_FAILED = '2fa_failed'; // 2FA 인증 실패
    public const EVENT_LOGOUT = 'logout'; // 로그아웃
    public const EVENT_PASSWORD_CHANGE = 'password_change'; // 비밀번호 변경
    public const EVENT_SUSPICIOUS_ACTIVITY = 'suspicious_activity'; // 의심스러운 활동

    /**
     * 이벤트 카테고리 상수 정의
     */
    public const CATEGORY_AUTHENTICATION = 'authentication'; // 인증 관련
    public const CATEGORY_AUTHORIZATION = 'authorization'; // 권한 관련
    public const CATEGORY_SUSPICIOUS_ACTIVITY = 'suspicious_activity'; // 의심스러운 활동
    public const CATEGORY_SYSTEM = 'system'; // 시스템 이벤트

    /**
     * 위험도 수준 상수 정의
     */
    public const RISK_LOW = 'low'; // 낮음
    public const RISK_MEDIUM = 'medium'; // 보통
    public const RISK_HIGH = 'high'; // 높음
    public const RISK_CRITICAL = 'critical'; // 위험

    /**
     * 인증 방법 상수 정의
     */
    public const AUTH_PASSWORD = 'password'; // 비밀번호 인증
    public const AUTH_SOCIAL_GOOGLE = 'social_google'; // 구글 소셜 로그인
    public const AUTH_SOCIAL_KAKAO = 'social_kakao'; // 카카오 소셜 로그인
    public const AUTH_SOCIAL_NAVER = 'social_naver'; // 네이버 소셜 로그인
    public const AUTH_2FA = '2fa'; // 2FA 인증
    public const AUTH_RECOVERY_CODE = 'recovery_code'; // 복구 코드

    /**
     * 사용자와의 관계 정의 (belongsTo)
     * 보안 로그는 특정 사용자에 속할 수 있음 (nullable)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 스코프: 특정 이벤트 타입으로 필터링
     */
    public function scopeEventType($query, string $eventType)
    {
        return $query->where('event_type', $eventType);
    }

    /**
     * 스코프: 특정 IP 주소로 필터링
     */
    public function scopeByIp($query, string $ipAddress)
    {
        return $query->where('ip_address', $ipAddress);
    }

    /**
     * 스코프: 의심스러운 활동만 조회
     */
    public function scopeSuspicious($query)
    {
        return $query->where('is_suspicious', true);
    }

    /**
     * 스코프: 특정 위험도 수준으로 필터링
     */
    public function scopeRiskLevel($query, string $riskLevel)
    {
        return $query->where('risk_level', $riskLevel);
    }

    /**
     * 스코프: 특정 기간 동안의 로그 조회
     */
    public function scopeInPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * 스코프: 최근 로그 조회 (기본 24시간)
     */
    public function scopeRecent($query, int $hours = 24)
    {
        return $query->where('created_at', '>=', now()->subHours($hours));
    }

    /**
     * 정적 메서드: 보안 로그 생성 헬퍼
     * 
     * @param string $eventType 이벤트 타입
     * @param string $description 이벤트 설명
     * @param array $additionalData 추가 데이터
     * @return self
     */
    public static function createLog(
        string $eventType,
        string $description,
        array $additionalData = []
    ): self {
        // 기본 데이터 설정
        $logData = [
            'event_type' => $eventType,
            'event_description' => $description,
            'created_at' => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'session_id' => session()->getId(),
            'request_method' => request()->method(),
            'referrer_url' => request()->header('referer'),
        ];

        // 추가 데이터 병합
        $logData = array_merge($logData, $additionalData);

        return self::create($logData);
    }

    /**
     * 접근자: 이벤트 타입의 한글 이름 반환
     */
    public function getEventTypeNameAttribute(): string
    {
        $eventTypeNames = [
            self::EVENT_LOGIN_ATTEMPT => '로그인 시도',
            self::EVENT_LOGIN_SUCCESS => '로그인 성공',
            self::EVENT_LOGIN_FAILED => '로그인 실패',
            self::EVENT_CAPTCHA_REQUIRED => 'CAPTCHA 표시',
            self::EVENT_CAPTCHA_FAILED => 'CAPTCHA 실패',
            self::EVENT_IP_BLOCKED => 'IP 차단',
            self::EVENT_2FA_CHALLENGE => '2FA 인증 요청',
            self::EVENT_2FA_SUCCESS => '2FA 인증 성공',
            self::EVENT_2FA_FAILED => '2FA 인증 실패',
            self::EVENT_LOGOUT => '로그아웃',
            self::EVENT_PASSWORD_CHANGE => '비밀번호 변경',
            self::EVENT_SUSPICIOUS_ACTIVITY => '의심스러운 활동',
        ];

        return $eventTypeNames[$this->event_type] ?? $this->event_type;
    }

    /**
     * 접근자: 위험도 수준의 한글 이름과 색상 반환
     */
    public function getRiskLevelInfoAttribute(): array
    {
        $riskLevels = [
            self::RISK_LOW => ['name' => '낮음', 'color' => 'green', 'bg' => 'bg-green-100', 'text' => 'text-green-800'],
            self::RISK_MEDIUM => ['name' => '보통', 'color' => 'yellow', 'bg' => 'bg-yellow-100', 'text' => 'text-yellow-800'],
            self::RISK_HIGH => ['name' => '높음', 'color' => 'orange', 'bg' => 'bg-orange-100', 'text' => 'text-orange-800'],
            self::RISK_CRITICAL => ['name' => '위험', 'color' => 'red', 'bg' => 'bg-red-100', 'text' => 'text-red-800'],
        ];

        return $riskLevels[$this->risk_level] ?? $riskLevels[self::RISK_MEDIUM];
    }

    /**
     * 접근자: 브라우저 정보 파싱
     */
    public function getBrowserInfoAttribute(): array
    {
        if (!$this->user_agent) {
            return ['browser' => '알 수 없음', 'platform' => '알 수 없음'];
        }

        // 간단한 User-Agent 파싱 (실제로는 전용 라이브러리 사용 권장)
        $userAgent = $this->user_agent;
        
        // 브라우저 감지
        $browser = '알 수 없음';
        if (strpos($userAgent, 'Chrome') !== false) $browser = 'Chrome';
        elseif (strpos($userAgent, 'Firefox') !== false) $browser = 'Firefox';
        elseif (strpos($userAgent, 'Safari') !== false) $browser = 'Safari';
        elseif (strpos($userAgent, 'Edge') !== false) $browser = 'Edge';

        // 플랫폼 감지
        $platform = '알 수 없음';
        if (strpos($userAgent, 'Windows') !== false) $platform = 'Windows';
        elseif (strpos($userAgent, 'Mac') !== false) $platform = 'macOS';
        elseif (strpos($userAgent, 'Linux') !== false) $platform = 'Linux';
        elseif (strpos($userAgent, 'Android') !== false) $platform = 'Android';
        elseif (strpos($userAgent, 'iOS') !== false) $platform = 'iOS';

        return [
            'browser' => $browser,
            'platform' => $platform,
            'full' => $userAgent
        ];
    }
}
