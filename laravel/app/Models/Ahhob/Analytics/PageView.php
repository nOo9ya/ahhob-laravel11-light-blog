<?php

namespace App\Models\Ahhob\Analytics;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

/**
 * 페이지 뷰 추적 모델
 * 
 * 모든 페이지 방문을 추적하고 분석하는 모델입니다.
 * 사용자 행동, 콘텐츠 성과, 트래픽 소스 등을 분석할 수 있습니다.
 */
class PageView extends Model
{
    protected $fillable = [
        'session_id',
        'user_id', 
        'url',
        'page_type',
        'content_id',
        'content_type',
        'referrer',
        'user_agent',
        'ip_address',
        'country',
        'device_type',
        'browser',
        'platform',
        'locale',
        'viewed_at',
    ];

    protected $casts = [
        'viewed_at' => 'datetime',
    ];

    /**
     * 다형성 관계 - 콘텐츠 (Post, Category, Tag 등)
     */
    public function content(): MorphTo
    {
        return $this->morphTo('content', 'content_type', 'content_id');
    }

    /**
     * 스코프: 특정 기간 내 조회
     */
    public function scopeInPeriod(Builder $query, Carbon $start, Carbon $end): Builder
    {
        return $query->whereBetween('viewed_at', [$start, $end]);
    }

    /**
     * 스코프: 특정 페이지 타입 조회
     */
    public function scopePageType(Builder $query, string $pageType): Builder
    {
        return $query->where('page_type', $pageType);
    }

    /**
     * 스코프: 특정 언어 조회
     */
    public function scopeLocale(Builder $query, string $locale): Builder
    {
        return $query->where('locale', $locale);
    }

    /**
     * 스코프: 유니크 방문자 (세션 기준)
     */
    public function scopeUniqueVisitors(Builder $query): Builder
    {
        return $query->distinct('session_id');
    }

    /**
     * 스코프: 특정 콘텐츠 조회
     */
    public function scopeForContent(Builder $query, string $contentType, int $contentId): Builder
    {
        return $query->where('content_type', $contentType)
                     ->where('content_id', $contentId);
    }

    /**
     * 스코프: 모바일 기기 조회
     */
    public function scopeMobile(Builder $query): Builder
    {
        return $query->whereIn('device_type', ['mobile', 'tablet']);
    }

    /**
     * 스코프: 데스크탑 조회
     */
    public function scopeDesktop(Builder $query): Builder
    {
        return $query->where('device_type', 'desktop');
    }

    /**
     * 바운스 여부 확인 (해당 세션의 유일한 페이지 뷰인지)
     */
    public function isBounce(): bool
    {
        return static::where('session_id', $this->session_id)->count() === 1;
    }

    /**
     * 실시간 방문자 수 (최근 5분)
     */
    public static function getActiveVisitorsCount(): int
    {
        return static::where('viewed_at', '>=', now()->subMinutes(5))->distinct('session_id')->count();
    }

    /**
     * 인기 페이지 조회 (특정 기간)
     */
    public static function getPopularPages(Carbon $start, Carbon $end, int $limit = 10): array
    {
        return static::selectRaw('url, page_type, content_id, COUNT(*) as views')
                     ->inPeriod($start, $end)
                     ->groupBy(['url', 'page_type', 'content_id'])
                     ->orderBy('views', 'desc')
                     ->limit($limit)
                     ->get()
                     ->toArray();
    }

    /**
     * 트래픽 소스 분석
     */
    public static function getTrafficSources(Carbon $start, Carbon $end): array
    {
        return static::selectRaw('
                CASE 
                    WHEN referrer IS NULL OR referrer = "" THEN "Direct"
                    WHEN referrer LIKE "%google%" THEN "Google"
                    WHEN referrer LIKE "%facebook%" THEN "Facebook"
                    WHEN referrer LIKE "%twitter%" THEN "Twitter"
                    ELSE "Other"
                END as source,
                COUNT(*) as visits
            ')
            ->inPeriod($start, $end)
            ->groupBy('source')
            ->orderBy('visits', 'desc')
            ->get()
            ->toArray();
    }
}
