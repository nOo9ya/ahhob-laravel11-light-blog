<?php

namespace App\Models\Ahhob\Analytics;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

/**
 * 사용자 세션 추적 모델
 * 
 * 사용자의 웹사이트 방문 세션을 추적하고 분석합니다.
 * 세션 지속 시간, 페이지 뷰 수, 바운스율 등을 계산합니다.
 */
class UserSession extends Model
{
    protected $fillable = [
        'session_id',
        'user_id',
        'ip_address',
        'user_agent',
        'country',
        'device_type',
        'browser',
        'platform',
        'locale',
        'started_at',
        'last_activity_at',
        'page_views_count',
        'duration_seconds',
        'is_bounce',
        'entry_page',
        'exit_page',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'last_activity_at' => 'datetime',
        'is_bounce' => 'boolean',
    ];

    /**
     * 세션의 페이지 뷰들
     */
    public function pageViews(): HasMany
    {
        return $this->hasMany(PageView::class, 'session_id', 'session_id');
    }

    /**
     * 스코프: 특정 기간 내 세션
     */
    public function scopeInPeriod(Builder $query, Carbon $start, Carbon $end): Builder
    {
        return $query->whereBetween('started_at', [$start, $end]);
    }

    /**
     * 스코프: 바운스 세션 (단일 페이지 방문)
     */
    public function scopeBounce(Builder $query): Builder
    {
        return $query->where('is_bounce', true);
    }

    /**
     * 스코프: 활성 세션 (최근 30분)
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('last_activity_at', '>=', now()->subMinutes(30));
    }

    /**
     * 스코프: 특정 언어
     */
    public function scopeLocale(Builder $query, string $locale): Builder
    {
        return $query->where('locale', $locale);
    }

    /**
     * 스코프: 모바일 기기
     */
    public function scopeMobile(Builder $query): Builder
    {
        return $query->whereIn('device_type', ['mobile', 'tablet']);
    }

    /**
     * 세션 업데이트 (새로운 페이지 뷰 추가 시)
     */
    public function updateActivity(string $currentPage): void
    {
        $this->update([
            'last_activity_at' => now(),
            'page_views_count' => $this->page_views_count + 1,
            'duration_seconds' => now()->diffInSeconds($this->started_at),
            'is_bounce' => $this->page_views_count === 0, // 첫 번째 페이지인지 확인
            'exit_page' => $currentPage,
        ]);
    }

    /**
     * 평균 세션 지속 시간 (특정 기간)
     */
    public static function getAverageSessionDuration(Carbon $start, Carbon $end): float
    {
        return static::inPeriod($start, $end)
                     ->where('duration_seconds', '>', 0)
                     ->avg('duration_seconds') ?? 0;
    }

    /**
     * 바운스율 계산 (특정 기간)
     */
    public static function getBounceRate(Carbon $start, Carbon $end): float
    {
        $totalSessions = static::inPeriod($start, $end)->count();
        
        if ($totalSessions === 0) {
            return 0;
        }

        $bounceSessions = static::inPeriod($start, $end)->bounce()->count();
        
        return round(($bounceSessions / $totalSessions) * 100, 2);
    }

    /**
     * 디바이스별 통계
     */
    public static function getDeviceBreakdown(Carbon $start, Carbon $end): array
    {
        return static::selectRaw('device_type, COUNT(*) as sessions')
                     ->inPeriod($start, $end)
                     ->groupBy('device_type')
                     ->orderBy('sessions', 'desc')
                     ->get()
                     ->toArray();
    }

    /**
     * 국가별 방문자 통계
     */
    public static function getCountryBreakdown(Carbon $start, Carbon $end, int $limit = 10): array
    {
        return static::selectRaw('country, COUNT(*) as sessions')
                     ->inPeriod($start, $end)
                     ->whereNotNull('country')
                     ->groupBy('country')
                     ->orderBy('sessions', 'desc')
                     ->limit($limit)
                     ->get()
                     ->toArray();
    }
}
