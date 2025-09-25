<?php

namespace App\Models\Ahhob\Analytics;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

/**
 * 실시간 방문자 추적 모델
 * 
 * 현재 웹사이트에 접속 중인 사용자들을 실시간으로 추적합니다.
 * 실시간 대시보드와 라이브 통계에 사용됩니다.
 */
class ActiveVisitor extends Model
{
    protected $fillable = [
        'session_id',
        'user_id',
        'current_page',
        'page_type',
        'content_id',
        'locale',
        'ip_address',
        'country',
        'device_type',
        'last_seen_at',
    ];

    protected $casts = [
        'last_seen_at' => 'datetime',
    ];

    /**
     * 스코프: 활성 방문자 (최근 5분)
     */
    public function scopeActive(Builder $query, int $minutes = 5): Builder
    {
        return $query->where('last_seen_at', '>=', now()->subMinutes($minutes));
    }

    /**
     * 스코프: 특정 페이지 타입
     */
    public function scopePageType(Builder $query, string $pageType): Builder
    {
        return $query->where('page_type', $pageType);
    }

    /**
     * 스코프: 특정 언어
     */
    public function scopeLocale(Builder $query, string $locale): Builder
    {
        return $query->where('locale', $locale);
    }

    /**
     * 현재 활성 방문자 수
     */
    public static function getActiveCount(int $minutes = 5): int
    {
        return static::active($minutes)->count();
    }

    /**
     * 페이지별 실시간 방문자 수
     */
    public static function getActiveByPage(int $minutes = 5): array
    {
        return static::selectRaw('current_page, page_type, COUNT(*) as visitors')
                     ->active($minutes)
                     ->groupBy(['current_page', 'page_type'])
                     ->orderBy('visitors', 'desc')
                     ->get()
                     ->toArray();
    }

    /**
     * 국가별 실시간 방문자
     */
    public static function getActiveByCountry(int $minutes = 5): array
    {
        return static::selectRaw('country, COUNT(*) as visitors')
                     ->active($minutes)
                     ->whereNotNull('country')
                     ->groupBy('country')
                     ->orderBy('visitors', 'desc')
                     ->get()
                     ->toArray();
    }

    /**
     * 디바이스별 실시간 방문자
     */
    public static function getActiveByDevice(int $minutes = 5): array
    {
        return static::selectRaw('device_type, COUNT(*) as visitors')
                     ->active($minutes)
                     ->groupBy('device_type')
                     ->orderBy('visitors', 'desc')
                     ->get()
                     ->toArray();
    }

    /**
     * 방문자 활동 업데이트
     */
    public static function updateActivity(string $sessionId, array $data): void
    {
        static::updateOrCreate([
            'session_id' => $sessionId,
        ], array_merge($data, [
            'last_seen_at' => now(),
        ]));
    }

    /**
     * 비활성 방문자 정리 (5분 이상 비활성)
     */
    public static function cleanupInactiveVisitors(): int
    {
        return static::where('last_seen_at', '<', now()->subMinutes(5))->delete();
    }

    /**
     * 실시간 통계 요약
     */
    public static function getRealTimeStats(): array
    {
        $activeVisitors = static::active();
        
        return [
            'total_active' => $activeVisitors->count(),
            'by_device' => $activeVisitors->selectRaw('device_type, COUNT(*) as count')
                                          ->groupBy('device_type')
                                          ->pluck('count', 'device_type')
                                          ->toArray(),
            'by_locale' => $activeVisitors->selectRaw('locale, COUNT(*) as count')
                                          ->groupBy('locale')
                                          ->pluck('count', 'locale')
                                          ->toArray(),
            'top_pages' => $activeVisitors->selectRaw('current_page, COUNT(*) as count')
                                          ->groupBy('current_page')
                                          ->orderBy('count', 'desc')
                                          ->limit(5)
                                          ->pluck('count', 'current_page')
                                          ->toArray(),
        ];
    }
}
