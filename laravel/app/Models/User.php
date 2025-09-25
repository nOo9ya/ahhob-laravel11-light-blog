<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Ahhob\TrustedDevice;

/**
 * 사용자 모델 클래스
 *
 * 관리자 계정 정보를 관리하며, 소셜 로그인과 권한 시스템을 지원합니다.
 * Laravel Permission 패키지를 통한 역할 기반 접근 제어를 구현합니다.
 * Google 2FA 인증 시스템을 지원합니다.
 *
 * @package App\Models
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * 대량 할당 가능한 속성들
     * 사용자 계정 정보, 소셜 로그인, 2FA 인증 관련 필드
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'bio',
        'provider',
        'provider_id',
        'provider_token',
        'last_login_at',
        'two_factor_secret',
        'two_factor_confirmed_at',
        'two_factor_recovery_codes',
    ];

    /**
     * JSON 직렬화 시 숨겨야 할 속성들
     * 보안상 중요한 비밀번호, 토큰, 2FA 비밀 키 등
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'provider_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * 속성 자동 캐스팅 설정
     * 날짜, 비밀번호 해시, 2FA 복구 코드 등
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'two_factor_recovery_codes' => 'encrypted:array',
        ];
    }

    /**
     * 사용자와 포스트의 관계 (일대다)
     *
     * @return HasMany
     */
    public function posts(): HasMany
    {
        // 사용자가 작성한 모든 포스트 관계 (1:다)
        return $this->hasMany(Post::class);
    }

    /**
     * 사용자와 신뢰 기기의 관계 (일대다)
     *
     * @return HasMany
     */
    public function trustedDevices(): HasMany
    {
        // 사용자의 신뢰 기기 목록 관계 (2FA 용)
        return $this->hasMany(TrustedDevice::class);
    }

    /**
     * 관리자 권한 확인
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * 편집자 권한 확인
     *
     * @return bool
     */
    public function isEditor(): bool
    {
        return $this->role === 'editor';
    }

    /**
     * 소셜 로그인 사용자 확인
     *
     * @return bool
     */
    public function isSocialUser(): bool
    {
        return !empty($this->provider) && !empty($this->provider_id);
    }

    /**
     * 2FA가 활성화되어 있는지 확인
     *
     * @return bool
     */
    public function hasTwoFactorEnabled(): bool
    {
        return !empty($this->two_factor_secret) && !empty($this->two_factor_confirmed_at);
    }

    /**
     * 2FA가 설정되어 있지만 아직 확인되지 않았는지 확인
     *
     * @return bool
     */
    public function hasTwoFactorPending(): bool
    {
        return !empty($this->two_factor_secret) && empty($this->two_factor_confirmed_at);
    }

    /**
     * 백업 복구 코드가 있는지 확인
     *
     * @return bool
     */
    public function hasRecoveryCodes(): bool
    {
        return !empty($this->two_factor_recovery_codes) && is_array($this->two_factor_recovery_codes);
    }

    /**
     * 백업 복구 코드 중 하나를 사용 (일회용)
     *
     * @param string $code
     * @return bool
     */
    public function useRecoveryCode(string $code): bool
    {
        if (!$this->hasRecoveryCodes()) {
            return false;
        }

        $codes = $this->two_factor_recovery_codes;
        $index = array_search($code, $codes);

        if ($index !== false) {
            unset($codes[$index]);
            $this->two_factor_recovery_codes = array_values($codes);
            $this->save();
            return true;
        }

        return false;
    }

    /**
     * 새로운 백업 복구 코드 생성
     *
     * @return array
     */
    public function generateRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtoupper(substr(bin2hex(random_bytes(5)), 0, 8));
        }

        $this->two_factor_recovery_codes = $codes;
        $this->save();

        return $codes;
    }

    /**
     * 현재 기기가 신뢰 기기인지 확인
     *
     * @param string $fingerprint
     * @return bool
     */
    public function hasTrustedDevice(string $fingerprint): bool
    {
        return $this->trustedDevices()
            ->where('device_fingerprint', $fingerprint)
            ->valid()
            ->exists();
    }

    /**
     * 아바타 이미지 URL 반환 (기본값 포함)
     *
     * @return string
     */
    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar ?: 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=6366f1&color=ffffff';
    }
}
