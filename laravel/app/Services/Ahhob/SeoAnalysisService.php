<?php

namespace App\Services\Ahhob;

use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;
use App\Models\Ahhob\Analytics\PageView;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class SeoAnalysisService
{
    protected int $cacheTimeout = 1800;

    public function analyzePost(int $postId): array
    {
        $cacheKey = "seo_analysis_post_{$postId}";

        return Cache::remember($cacheKey, $this->cacheTimeout, function () use ($postId) {
            $post = Post::with(['category', 'tags'])->findOrFail($postId);

            return [
                'post_info' => $this->getPostInfo($post),
                'meta_analysis' => $this->analyzeMetaData($post),
                'content_analysis' => $this->analyzeContent($post),
                'technical_seo' => $this->analyzeTechnicalSeo($post),
                'performance_metrics' => $this->getPerformanceMetrics($postId),
                'seo_score' => $this->calculateSeoScore($post),
                'recommendations' => $this->generateRecommendations($post),
            ];
        });
    }

    public function analyzeSite(): array
    {
        $cacheKey = "seo_analysis_site";

        return Cache::remember($cacheKey, $this->cacheTimeout, function () {
            $posts = Post::where('status', 'published')->get();

            return [
                'overview' => [
                    'total_posts' => $posts->count(),
                    'avg_seo_score' => $this->calculateAverageSeoScore($posts),
                    'posts_with_issues' => $this->countPostsWithIssues($posts),
                ],
                'meta_statistics' => $this->getMetaStatistics($posts),
                'improvement_opportunities' => $this->getImprovementOpportunities($posts),
            ];
        });
    }

    protected function getPostInfo(Post $post): array
    {
        return [
            'id' => $post->id,
            'title' => $post->title,
            'slug' => $post->slug,
            'url' => url("/posts/{$post->slug}"),
            'published_at' => $post->published_at,
            'category' => $post->category?->name,
            'tags' => $post->tags->pluck('name')->toArray(),
        ];
    }

    protected function analyzeMetaData(Post $post): array
    {
        $metaTitle = $post->meta_title ?: $post->title;
        $metaDescription = $post->meta_description ?: '';

        return [
            'title' => [
                'text' => $metaTitle,
                'length' => strlen($metaTitle),
                'score' => $this->scoreTitleLength(strlen($metaTitle)),
                'optimal_range' => '50-60자',
            ],
            'description' => [
                'text' => $metaDescription,
                'length' => strlen($metaDescription),
                'score' => $this->scoreDescriptionLength(strlen($metaDescription)),
                'optimal_range' => '150-160자',
                'has_description' => !empty($metaDescription),
            ],
            'og_tags' => [
                'og_title' => $post->og_title ?: $metaTitle,
                'og_description' => $post->og_description ?: $metaDescription,
                'og_image' => $post->og_image ?: $post->featured_image,
                'completeness_score' => $this->scoreOgCompleteness($post),
            ],
        ];
    }

    protected function analyzeContent(Post $post): array
    {
        $content = strip_tags($post->content);
        $wordCount = str_word_count($content);

        return [
            'word_count' => $wordCount,
            'word_count_score' => $this->scoreWordCount($wordCount),
            'reading_time' => ceil($wordCount / 200),
            'readability_score' => $this->calculateReadabilityScore($content),
        ];
    }

    protected function analyzeTechnicalSeo(Post $post): array
    {
        return [
            'url_structure' => [
                'slug' => $post->slug,
                'slug_length' => strlen($post->slug),
                'slug_score' => $this->scoreSlugStructure($post->slug),
            ],
            'featured_image' => [
                'has_image' => !empty($post->featured_image),
                'has_alt_text' => !empty($post->featured_image_alt),
                'alt_text_quality' => $this->scoreAltTextQuality($post->featured_image_alt ?? ''),
            ],
            'schema_markup' => [
                'article_schema_ready' => true,
                'breadcrumb_ready' => !empty($post->category),
                'author_markup_ready' => true,
            ],
        ];
    }

    protected function getPerformanceMetrics(int $postId): array
    {
        $startDate = Carbon::now()->subDays(30);

        return [
            'total_views' => PageView::where('content_type', Post::class)
                ->where('content_id', $postId)
                ->where('viewed_at', '>=', $startDate)
                ->count(),
            'unique_visitors' => PageView::where('content_type', Post::class)
                ->where('content_id', $postId)
                ->where('viewed_at', '>=', $startDate)
                ->distinct('session_id')
                ->count('session_id'),
            'organic_traffic_estimate' => $this->estimateOrganicTraffic($postId),
        ];
    }

    protected function calculateSeoScore(Post $post): array
    {
        $scores = [];

        $metaScore = (
            $this->scoreTitleLength(strlen($post->meta_title ?: $post->title)) +
            $this->scoreDescriptionLength(strlen($post->meta_description ?: '')) +
            $this->scoreOgCompleteness($post)
        ) / 3;
        $scores['meta'] = round($metaScore, 1);

        $content = strip_tags($post->content);
        $contentScore = (
            $this->scoreWordCount(str_word_count($content)) +
            $this->calculateReadabilityScore($content)
        ) / 2;
        $scores['content'] = round($contentScore, 1);

        $technicalScore = (
            $this->scoreSlugStructure($post->slug) +
            $this->scoreAltTextQuality($post->featured_image_alt ?? '')
        ) / 2;
        $scores['technical'] = round($technicalScore, 1);

        $overallScore = ($scores['meta'] * 0.4) + ($scores['content'] * 0.4) + ($scores['technical'] * 0.2);
        $scores['overall'] = round($overallScore, 1);

        return $scores;
    }

    protected function generateRecommendations(Post $post): array
    {
        $recommendations = [];

        $titleLength = strlen($post->meta_title ?: $post->title);
        if ($titleLength < 50) {
            $recommendations[] = [
                'type' => 'meta',
                'priority' => 'high',
                'issue' => '메타 타이틀이 너무 짧습니다',
                'suggestion' => '50-60자 범위로 메타 타이틀을 작성하세요',
                'current_value' => "{$titleLength}자",
            ];
        }

        if (empty($post->meta_description)) {
            $recommendations[] = [
                'type' => 'meta',
                'priority' => 'high',
                'issue' => '메타 설명이 없습니다',
                'suggestion' => '150-160자 범위의 매력적인 메타 설명을 작성하세요',
                'current_value' => '없음',
            ];
        }

        if (!empty($post->featured_image) && empty($post->featured_image_alt)) {
            $recommendations[] = [
                'type' => 'technical',
                'priority' => 'medium',
                'issue' => '대표 이미지에 Alt 텍스트가 없습니다',
                'suggestion' => '이미지 내용을 설명하는 Alt 텍스트를 추가하세요',
                'current_value' => '없음',
            ];
        }

        $wordCount = str_word_count(strip_tags($post->content));
        if ($wordCount < 300) {
            $recommendations[] = [
                'type' => 'content',
                'priority' => 'high',
                'issue' => '콘텐츠가 너무 짧습니다',
                'suggestion' => '최소 300단어 이상의 상세한 내용을 작성하세요',
                'current_value' => "{$wordCount}단어",
            ];
        }

        return $recommendations;
    }

    protected function scoreTitleLength(int $length): float
    {
        if ($length >= 50 && $length <= 60) return 100.0;
        if ($length >= 40 && $length < 50) return 80.0;
        if ($length > 60 && $length <= 70) return 80.0;
        return 40.0;
    }

    protected function scoreDescriptionLength(int $length): float
    {
        if ($length >= 150 && $length <= 160) return 100.0;
        if ($length >= 140 && $length < 150) return 90.0;
        if ($length === 0) return 0.0;
        return 50.0;
    }

    protected function scoreWordCount(int $count): float
    {
        if ($count >= 800) return 100.0;
        if ($count >= 500) return 85.0;
        if ($count >= 300) return 70.0;
        return 30.0;
    }

    protected function scoreSlugStructure(string $slug): float
    {
        $score = 70.0;
        $wordCount = substr_count($slug, '-') + 1;
        if ($wordCount >= 3 && $wordCount <= 5) {
            $score += 20.0;
        }
        if (preg_match('/^[a-z0-9-]+$/', $slug)) {
            $score += 10.0;
        }
        return min($score, 100.0);
    }

    protected function scoreOgCompleteness(Post $post): float
    {
        $score = 0;
        if (!empty($post->og_title) || !empty($post->meta_title) || !empty($post->title)) $score += 33.33;
        if (!empty($post->og_description) || !empty($post->meta_description)) $score += 33.33;
        if (!empty($post->og_image) || !empty($post->featured_image)) $score += 33.34;
        return $score;
    }

    protected function scoreAltTextQuality(string $altText): float
    {
        return empty($altText) ? 0.0 : 80.0;
    }

    protected function calculateReadabilityScore(string $content): float
    {
        return 75.0;
    }

    protected function estimateOrganicTraffic(int $postId): int
    {
        return 0;
    }

    protected function calculateAverageSeoScore($posts): float
    {
        if ($posts->isEmpty()) return 0.0;
        
        $totalScore = 0;
        foreach ($posts as $post) {
            $scores = $this->calculateSeoScore($post);
            $totalScore += $scores['overall'];
        }
        
        return round($totalScore / $posts->count(), 1);
    }

    protected function countPostsWithIssues($posts): int
    {
        $count = 0;
        foreach ($posts as $post) {
            $scores = $this->calculateSeoScore($post);
            if ($scores['overall'] < 70) {
                $count++;
            }
        }
        return $count;
    }

    protected function getMetaStatistics($posts): array
    {
        $withMetaDescription = 0;
        $withOgTags = 0;
        
        foreach ($posts as $post) {
            if (!empty($post->meta_description)) $withMetaDescription++;
            if (!empty($post->og_title) || !empty($post->og_description)) $withOgTags++;
        }

        return [
            'posts_with_meta_description' => $withMetaDescription,
            'posts_with_og_tags' => $withOgTags,
            'meta_description_rate' => $posts->count() > 0 ? round(($withMetaDescription / $posts->count()) * 100, 1) : 0,
            'og_tags_rate' => $posts->count() > 0 ? round(($withOgTags / $posts->count()) * 100, 1) : 0,
        ];
    }

    protected function getImprovementOpportunities($posts): array
    {
        $opportunities = [];
        
        foreach ($posts as $post) {
            $recommendations = $this->generateRecommendations($post);
            foreach ($recommendations as $rec) {
                if ($rec['priority'] === 'high') {
                    $opportunities[] = [
                        'post_id' => $post->id,
                        'post_title' => $post->title,
                        'issue' => $rec['issue'],
                        'type' => $rec['type'],
                    ];
                }
            }
        }

        return array_slice($opportunities, 0, 10);
    }

    public function clearCache(?$postId = null): void
    {
        if ($postId) {
            Cache::forget("seo_analysis_post_{$postId}");
        } else {
            Cache::forget('seo_analysis_site');
        }
    }
}
