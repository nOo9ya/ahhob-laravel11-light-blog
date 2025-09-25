<?php

namespace App\Models\Ahhob\Analytics;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

/**
 * 검색 분석 모델
 * 
 * 사이트 내 검색 키워드와 성과를 추적합니다.
 * 사용자가 찾고 있는 콘텐츠와 검색 패턴을 분석할 수 있습니다.
 */
class SearchAnalytics extends Model
{
    protected $fillable = [
        'query',
        'locale',
        'search_count',
        'results_count',
        'click_count',
        'click_through_rate',
        'date',
    ];

    protected $casts = [
        'date' => 'date',
        'click_through_rate' => 'decimal:2',
    ];

    /**
     * 스코프: 특정 기간 내 조회
     */
    public function scopeInPeriod(Builder $query, Carbon $start, Carbon $end): Builder
    {
        return $query->whereBetween('date', [$start->toDateString(), $end->toDateString()]);
    }

    /**
     * 스코프: 특정 언어
     */
    public function scopeLocale(Builder $query, string $locale): Builder
    {
        return $query->where('locale', $locale);
    }

    /**
     * 인기 검색어 조회
     */
    public static function getPopularQueries(Carbon $start, Carbon $end, string $locale = null, int $limit = 20): array
    {
        $query = static::selectRaw('query, SUM(search_count) as total_searches, AVG(click_through_rate) as avg_ctr')
                        ->inPeriod($start, $end)
                        ->groupBy('query')
                        ->orderBy('total_searches', 'desc')
                        ->limit($limit);

        if ($locale) {
            $query->locale($locale);
        }

        return $query->get()->toArray();
    }

    /**
     * 검색 성과가 낮은 키워드 (개선 필요)
     */
    public static function getLowPerformingQueries(Carbon $start, Carbon $end, string $locale = null, int $limit = 20): array
    {
        $query = static::selectRaw('query, SUM(search_count) as total_searches, AVG(results_count) as avg_results, AVG(click_through_rate) as avg_ctr')
                        ->inPeriod($start, $end)
                        ->where('click_through_rate', '<', 10) // CTR < 10%
                        ->groupBy('query')
                        ->orderBy('total_searches', 'desc')
                        ->limit($limit);

        if ($locale) {
            $query->locale($locale);
        }

        return $query->get()->toArray();
    }

    /**
     * 검색 트렌드 (일별)
     */
    public static function getSearchTrend(Carbon $start, Carbon $end, string $locale = null): array
    {
        $query = static::selectRaw('date, SUM(search_count) as daily_searches, COUNT(DISTINCT query) as unique_queries')
                        ->inPeriod($start, $end)
                        ->groupBy('date')
                        ->orderBy('date');

        if ($locale) {
            $query->locale($locale);
        }

        return $query->get()->toArray();
    }

    /**
     * 검색 기록 추가/업데이트
     */
    public static function recordSearch(string $query, string $locale, int $resultsCount, bool $hasClick = false): void
    {
        $date = now()->toDateString();
        
        $record = static::firstOrCreate([
            'query' => $query,
            'locale' => $locale,
            'date' => $date,
        ], [
            'search_count' => 0,
            'results_count' => $resultsCount,
            'click_count' => 0,
            'click_through_rate' => 0,
        ]);

        $record->increment('search_count');
        
        if ($hasClick) {
            $record->increment('click_count');
        }

        // CTR 재계산
        $record->update([
            'click_through_rate' => $record->search_count > 0 ? ($record->click_count / $record->search_count) * 100 : 0
        ]);
    }

    /**
     * 월별 검색 요약
     */
    public static function getMonthlySummary(int $year, int $month, string $locale = null): array
    {
        $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        
        $query = static::selectRaw('
                SUM(search_count) as total_searches,
                COUNT(DISTINCT query) as unique_queries,
                AVG(click_through_rate) as avg_ctr,
                AVG(results_count) as avg_results
            ')
            ->inPeriod($start, $end);

        if ($locale) {
            $query->locale($locale);
        }

        return $query->first()->toArray();
    }
}
