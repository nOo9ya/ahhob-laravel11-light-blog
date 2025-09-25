<?php

namespace App\Services\Ahhob;

use App\Models\Ahhob\Post;
use App\Models\Ahhob\Analytics\PageView;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class AdvancedSeoAnalysisService extends SeoAnalysisService
{
    /**
     * Get SEO performance trends over time
     */
    public function getSeoPerformanceTrends(int $postId, int $days = 30): array
    {
        $cacheKey = "seo_performance_trends_{$postId}_{$days}";

        return Cache::remember($cacheKey, $this->cacheTimeout, function () use ($postId, $days) {
            $startDate = Carbon::now()->subDays($days);
            $post = Post::findOrFail($postId);

            // Get daily view counts
            $dailyViews = PageView::where('content_type', Post::class)
                ->where('content_id', $postId)
                ->where('viewed_at', '>=', $startDate)
                ->selectRaw('DATE(viewed_at) as date, COUNT(*) as views')
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->pluck('views', 'date')
                ->toArray();

            // Calculate trends
            $currentScore = $this->calculateSeoScore($post);

            return [
                'post_id' => $postId,
                'current_seo_score' => $currentScore['overall'],
                'daily_views' => $dailyViews,
                'total_views' => array_sum($dailyViews),
                'avg_daily_views' => count($dailyViews) > 0 ? round(array_sum($dailyViews) / count($dailyViews), 1) : 0,
                'performance_grade' => $this->getPerformanceGrade($currentScore['overall']),
                'improvement_potential' => $this->calculateImprovementPotential($post),
            ];
        });
    }

    /**
     * Get performance grade based on SEO score
     */
    public function getPerformanceGrade(float $score): string
    {
        if ($score >= 90) return 'A+';
        if ($score >= 85) return 'A';
        if ($score >= 80) return 'B+';
        if ($score >= 75) return 'B';
        if ($score >= 70) return 'C+';
        if ($score >= 65) return 'C';
        if ($score >= 60) return 'D+';
        if ($score >= 55) return 'D';
        return 'F';
    }

    /**
     * Calculate improvement potential
     */
    protected function calculateImprovementPotential(Post $post): array
    {
        $scores = $this->calculateSeoScore($post);
        $improvements = [];

        // Check each scoring factor for improvement potential
        if ($scores['meta'] < 80) {
            $improvements['meta_optimization'] = [
                'current_score' => $scores['meta'],
                'potential_gain' => 100 - $scores['meta'],
                'priority' => $scores['meta'] < 50 ? 'high' : 'medium'
            ];
        }

        if ($scores['content'] < 80) {
            $improvements['content_optimization'] = [
                'current_score' => $scores['content'],
                'potential_gain' => 100 - $scores['content'],
                'priority' => $scores['content'] < 50 ? 'high' : 'medium'
            ];
        }

        if ($scores['technical'] < 80) {
            $improvements['technical_seo'] = [
                'current_score' => $scores['technical'],
                'potential_gain' => 100 - $scores['technical'],
                'priority' => $scores['technical'] < 50 ? 'high' : 'medium'
            ];
        }

        return $improvements;
    }

    /**
     * Bulk analyze posts for SEO issues
     */
    public function bulkAnalyzePosts(array $postIds = null): array
    {
        $cacheKey = 'bulk_seo_analysis_' . md5(json_encode($postIds ?? []));

        return Cache::remember($cacheKey, $this->cacheTimeout, function () use ($postIds) {
            $query = Post::where('status', 'published');

            if ($postIds) {
                $query->whereIn('id', $postIds);
            }

            $posts = $query->get();
            $results = [];

            foreach ($posts as $post) {
                $scores = $this->calculateSeoScore($post);
                $results[] = [
                    'post_id' => $post->id,
                    'title' => $post->title,
                    'slug' => $post->slug,
                    'overall_score' => $scores['overall'],
                    'grade' => $this->getPerformanceGrade($scores['overall']),
                    'critical_issues' => $this->getCriticalIssues($post, $scores),
                    'published_at' => $post->published_at,
                ];
            }

            // Sort by score (lowest first to prioritize fixes)
            usort($results, function($a, $b) {
                return $a['overall_score'] <=> $b['overall_score'];
            });

            return [
                'analyzed_count' => count($results),
                'average_score' => count($results) > 0 ? round(array_sum(array_column($results, 'overall_score')) / count($results), 1) : 0,
                'posts' => $results,
                'summary' => $this->getBulkAnalysisSummary($results),
            ];
        });
    }

    /**
     * Get critical SEO issues for a post
     */
    protected function getCriticalIssues(Post $post, array $scores): array
    {
        $issues = [];

        if (empty($post->meta_description)) {
            $issues[] = 'missing_meta_description';
        }

        if (strlen($post->title) < 40) {
            $issues[] = 'title_too_short';
        }

        if (str_word_count(strip_tags($post->content)) < 300) {
            $issues[] = 'content_too_short';
        }

        if (empty($post->featured_image_alt) && !empty($post->featured_image)) {
            $issues[] = 'missing_alt_text';
        }

        if ($scores['overall'] < 50) {
            $issues[] = 'low_overall_score';
        }

        return $issues;
    }

    /**
     * Get summary of bulk analysis
     */
    protected function getBulkAnalysisSummary(array $results): array
    {
        $gradeCounts = array_count_values(array_column($results, 'grade'));
        $issueCount = 0;

        foreach ($results as $result) {
            $issueCount += count($result['critical_issues']);
        }

        return [
            'grade_distribution' => $gradeCounts,
            'total_critical_issues' => $issueCount,
            'posts_needing_attention' => count(array_filter($results, function($r) { return $r['overall_score'] < 70; })),
            'top_performers' => array_slice(array_reverse($results), 0, 5), // Top 5 by score
        ];
    }
}
