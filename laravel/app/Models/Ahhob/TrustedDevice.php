<?php

namespace App\Models\Ahhob;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class TrustedDevice extends Model
{
    use HasFactory;

    /**
     * 데이터베이스 테이블
     */
    protected $table = 'trusted_devices';

    /**
     * 대량 할당 가능한 필드
     */
    protected $fillable = [
        'user_id',
        'device_name',
        'device_fingerprint',
        'ip_address',
        'user_agent',
        'last_used_at',
        'expires_at',
    ];

    /**
     * 날짜 캐스팅
     */
    protected $casts = [
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * 사용자 관계
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 기기가 만료되었는지 확인
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * 기기가 아직 유효한지 확인
     */
    public function isValid(): bool
    {
        return !$this->isExpired();
    }

    /**
     * 기기 사용 시간 업데이트
     */
    public function updateLastUsed(): void
    {
        $this->update(['last_used_at' => now()]);
    }

    /**
     * 만료된 기기들 정리 (스코프)
     */
    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<', now());
    }

    /**
     * 유효한 기기들만 조회 (스코프)
     */
    public function scopeValid($query)
    {
        return $query->where('expires_at', '>', now());
    }

    /**
     * 특정 사용자의 기기들 조회 (스코프)
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
