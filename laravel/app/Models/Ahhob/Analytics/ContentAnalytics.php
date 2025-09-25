<?php

namespace App\Models\Ahhob\Analytics;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

/**
 * 콘텐츠 성과 통계 모델
 * 
 * 포스트, 카테고리, 태그별 일별 성과를 집계하여 저장합니다.
 * 트렌드 분석과 성과 비교에 사용됩니다.
 */
class ContentAnalytics extends Model
{
    protected $fillable = [
        'content_type',
        'content_id',
        'date',
        'locale',
        'views',
        'unique_views',
        'bounce_rate',
        'avg_time_on_page',
        'shares',
        'comments',
        'referrer_breakdown',
        'device_breakdown',
    ];

    protected $casts = [
        'date' => 'date',
        'referrer_breakdown' => 'array',
        'device_breakdown' => 'array',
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
        return $query->whereBetween('date', [$start->toDateString(), $end->toDateString()]);
    }

    /**
     * 스코프: 특정 콘텐츠 타입
     */
    public function scopeContentType(Builder $query, string $contentType): Builder
    {
        return $query->where('content_type', $contentType);
    }

    /**
     * 스코프: 특정 언어
     */
    public function scopeLocale(Builder $query, string $locale): Builder
    {
        return $query->where('locale', $locale);
    }

    /**
     * 상위 퍼포먼스 콘텐츠 조회
     */
    public static function getTopPerformingContent(string $contentType, Carbon $start, Carbon $end, string $metric = 'views', int $limit = 10): array
    {
        return static::selectRaw('content_id, SUM(views) as total_views, SUM(unique_views) as total_unique_views, AVG(bounce_rate) as avg_bounce_rate')
                     ->contentType($contentType)
                     ->inPeriod($start, $end)
                     ->groupBy('content_id')
                     ->orderBy('total_' . $metric, 'desc')
                     ->limit($limit)
                     ->get()
                     ->toArray();
    }

    /**
     * 언어별 성과 비교
     */
    public static function getLanguageComparison(Carbon $start, Carbon $end): array
    {
        return static::selectRaw('locale, SUM(views) as total_views, SUM(unique_views) as total_unique_views, AVG(bounce_rate) as avg_bounce_rate')
                     ->inPeriod($start, $end)
                     ->groupBy('locale')
                     ->orderBy('total_views', 'desc')
                     ->get()
                     ->toArray();
    }

    /**
     * 일별 트렌드 데이터
     */
    public static function getDailyTrend(Carbon $start, Carbon $end, string $contentType = null): array
    {
        $query = static::selectRaw('date, SUM(views) as daily_views, SUM(unique_views) as daily_unique_views, AVG(bounce_rate) as daily_bounce_rate')
                        ->inPeriod($start, $end)
                        ->groupBy('date')
                        ->orderBy('date');

        if ($contentType) {
            $query->contentType($contentType);
        }

        return $query->get()->toArray();
    }

    /**
     * 특정 콘텐츠의 성과 기록 생성/업데이트
     */
    public static function recordPerformance(string $contentType, int $contentId, string $locale, array $metrics): void
    {
        $date = now()->toDateString();
        
        static::updateOrCreate([
            'content_type' => $contentType,
            'content_id' => $contentId,
            'date' => $date,
            'locale' => $locale,
        ], $metrics);
    }

    /**
     * 월별 성과 요약
     */
    public static function getMonthlySummary(int $year, int $month, string $locale = null): array
    {
        $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        
        $query = static::selectRaw('
                SUM(views) as total_views,
                SUM(unique_views) as total_unique_views,
                AVG(bounce_rate) as avg_bounce_rate,
                AVG(avg_time_on_page) as avg_time_on_page,
                SUM(shares) as total_shares,
                SUM(comments) as total_comments
            ')
            ->inPeriod($start, $end);

        if ($locale) {
            $query->locale($locale);
        }

        return $query->first()->toArray();
    }
}
