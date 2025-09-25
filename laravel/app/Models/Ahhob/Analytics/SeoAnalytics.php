<?php

namespace App\Models\Ahhob\Analytics;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

/**
 * SEO 성과 추적 모델
 * 
 * 검색 엔진 최적화 성과를 추적하고 분석합니다.
 * 오가닉 트래픽, 검색 순위, 키워드 성과 등을 모니터링합니다.
 */
class SeoAnalytics extends Model
{
    protected $fillable = [
        'url',
        'page_type',
        'content_id',
        'locale',
        'date',
        'organic_views',
        'organic_clicks',
        'avg_position',
        'click_through_rate',
        'keywords',
        'backlinks_count',
        'page_speed_score',
    ];

    protected $casts = [
        'date' => 'date',
        'avg_position' => 'decimal:2',
        'click_through_rate' => 'decimal:2',
        'keywords' => 'array',
        'page_speed_score' => 'decimal:1',
    ];

    /**
     * 스코프: 특정 기간 내 조회
     */
    public function scopeInPeriod(Builder $query, Carbon $start, Carbon $end): Builder
    {
        return $query->whereBetween('date', [$start->toDateString(), $end->toDateString()]);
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
     * SEO 성과 상위 페이지
     */
    public static function getTopSeoPages(Carbon $start, Carbon $end, string $locale = null, int $limit = 10): array
    {
        $query = static::selectRaw('
                url, 
                page_type, 
                content_id,
                SUM(organic_clicks) as total_clicks,
                AVG(avg_position) as avg_position,
                AVG(click_through_rate) as avg_ctr
            ')
            ->inPeriod($start, $end)
            ->groupBy(['url', 'page_type', 'content_id'])
            ->orderBy('total_clicks', 'desc')
            ->limit($limit);

        if ($locale) {
            $query->locale($locale);
        }

        return $query->get()->toArray();
    }

    /**
     * 키워드 성과 분석
     */
    public static function getKeywordPerformance(Carbon $start, Carbon $end, string $locale = null): array
    {
        $records = static::select('keywords', 'organic_clicks', 'avg_position')
                          ->inPeriod($start, $end)
                          ->whereNotNull('keywords');

        if ($locale) {
            $records->locale($locale);
        }

        $keywordStats = [];
        
        foreach ($records->get() as $record) {
            if (is_array($record->keywords)) {
                foreach ($record->keywords as $keyword) {
                    if (!isset($keywordStats[$keyword])) {
                        $keywordStats[$keyword] = [
                            'clicks' => 0,
                            'impressions' => 0,
                            'avg_position' => 0,
                            'pages' => 0
                        ];
                    }
                    
                    $keywordStats[$keyword]['clicks'] += $record->organic_clicks;
                    $keywordStats[$keyword]['avg_position'] += $record->avg_position;
                    $keywordStats[$keyword]['pages']++;
                }
            }
        }

        // 평균 포지션 계산
        foreach ($keywordStats as $keyword => &$stats) {
            $stats['avg_position'] = $stats['pages'] > 0 ? $stats['avg_position'] / $stats['pages'] : 0;
        }

        // 클릭 수로 정렬
        uasort($keywordStats, function($a, $b) {
            return $b['clicks'] <=> $a['clicks'];
        });

        return array_slice($keywordStats, 0, 50, true);
    }

    /**
     * 오가닉 트래픽 트렌드
     */
    public static function getOrganicTrafficTrend(Carbon $start, Carbon $end, string $locale = null): array
    {
        $query = static::selectRaw('date, SUM(organic_clicks) as daily_clicks, SUM(organic_views) as daily_views, AVG(avg_position) as avg_position')
                        ->inPeriod($start, $end)
                        ->groupBy('date')
                        ->orderBy('date');

        if ($locale) {
            $query->locale($locale);
        }

        return $query->get()->toArray();
    }

    /**
     * 페이지 속도 분석
     */
    public static function getPageSpeedAnalysis(Carbon $start, Carbon $end): array
    {
        return static::selectRaw('
                page_type,
                AVG(page_speed_score) as avg_speed,
                COUNT(*) as pages_count,
                SUM(CASE WHEN page_speed_score >= 90 THEN 1 ELSE 0 END) as fast_pages,
                SUM(CASE WHEN page_speed_score BETWEEN 50 AND 89 THEN 1 ELSE 0 END) as medium_pages,
                SUM(CASE WHEN page_speed_score < 50 THEN 1 ELSE 0 END) as slow_pages
            ')
            ->inPeriod($start, $end)
            ->whereNotNull('page_speed_score')
            ->groupBy('page_type')
            ->get()
            ->toArray();
    }

    /**
     * SEO 점수 종합 분석
     */
    public static function getSeoScorecard(Carbon $start, Carbon $end, string $locale = null): array
    {
        $query = static::inPeriod($start, $end);
        
        if ($locale) {
            $query->locale($locale);
        }

        $data = $query->selectRaw('
                SUM(organic_clicks) as total_organic_clicks,
                SUM(organic_views) as total_organic_views,
                AVG(click_through_rate) as avg_ctr,
                AVG(avg_position) as avg_position,
                AVG(page_speed_score) as avg_page_speed,
                COUNT(DISTINCT url) as total_pages
            ')->first();

        return [
            'organic_performance' => [
                'clicks' => $data->total_organic_clicks ?? 0,
                'impressions' => $data->total_organic_views ?? 0,
                'ctr' => round($data->avg_ctr ?? 0, 2),
                'position' => round($data->avg_position ?? 0, 2),
            ],
            'technical_seo' => [
                'avg_page_speed' => round($data->avg_page_speed ?? 0, 1),
                'total_pages' => $data->total_pages ?? 0,
            ],
            'recommendations' => static::generateRecommendations($data),
        ];
    }

    /**
     * SEO 개선 권장사항 생성
     */
    protected static function generateRecommendations($data): array
    {
        $recommendations = [];

        if ($data->avg_ctr < 3) {
            $recommendations[] = 'CTR이 낮습니다. 메타 설명과 제목을 더 매력적으로 작성해보세요.';
        }

        if ($data->avg_position > 10) {
            $recommendations[] = '평균 검색 순위가 낮습니다. 콘텐츠 품질과 SEO 최적화를 개선해보세요.';
        }

        if ($data->avg_page_speed < 70) {
            $recommendations[] = '페이지 로딩 속도가 느립니다. 이미지 최적화와 캐싱을 검토해보세요.';
        }

        if (empty($recommendations)) {
            $recommendations[] = 'SEO 성과가 양호합니다. 현재 전략을 유지하세요.';
        }

        return $recommendations;
    }

    /**
     * SEO 데이터 기록
     */
    public static function recordSeoData(string $url, array $data): void
    {
        $date = now()->toDateString();
        
        static::updateOrCreate([
            'url' => $url,
            'date' => $date,
            'locale' => $data['locale'] ?? 'ko',
        ], $data);
    }
}
