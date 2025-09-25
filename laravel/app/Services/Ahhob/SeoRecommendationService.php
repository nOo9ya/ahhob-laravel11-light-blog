<?php

namespace App\Services\Ahhob;

use App\Models\Ahhob\Post;
use App\Services\Ahhob\SeoAnalysisService;
use Illuminate\Support\Facades\Cache;

class SeoRecommendationService
{
    protected SeoAnalysisService $seoAnalysisService;
    protected int $cacheTimeout = 1800; // 30 minutes

    public function __construct(SeoAnalysisService $seoAnalysisService)
    {
        $this->seoAnalysisService = $seoAnalysisService;
    }

    /**
     * Generate intelligent SEO improvement recommendations for a post
     */
    public function generateRecommendations(int $postId): array
    {
        $cacheKey = "seo_recommendations_{$postId}";

        return Cache::remember($cacheKey, $this->cacheTimeout, function () use ($postId) {
            $post = Post::findOrFail($postId);
            $analysis = $this->seoAnalysisService->analyzePost($postId);
            $scores = $analysis['seo_score'];

            $recommendations = [];

            // Priority-based recommendations
            $recommendations['critical'] = $this->getCriticalRecommendations($post, $scores);
            $recommendations['important'] = $this->getImportantRecommendations($post, $scores);
            $recommendations['suggested'] = $this->getSuggestedRecommendations($post, $scores);

            // Calculate impact scores
            foreach ($recommendations as $priority => &$items) {
                foreach ($items as &$item) {
                    $item['impact_score'] = $this->calculateImpactScore($item, $scores);
                    $item['difficulty'] = $this->calculateDifficulty($item);
                    $item['estimated_time'] = $this->estimateImplementationTime($item);
                }
                // Sort by impact score
                usort($items, function($a, $b) {
                    return $b['impact_score'] <=> $a['impact_score'];
                });
            }

            return [
                'post_id' => $postId,
                'current_score' => $scores['overall'],
                'potential_score' => $this->calculatePotentialScore($scores, $recommendations),
                'recommendations' => $recommendations,
                'quick_wins' => $this->identifyQuickWins($recommendations),
                'action_plan' => $this->generateActionPlan($recommendations),
                'generated_at' => now()->toISOString(),
            ];
        });
    }

    /**
     * Get critical recommendations (high impact, must fix)
     */
    protected function getCriticalRecommendations(Post $post, array $scores): array
    {
        $recommendations = [];

        // Missing meta description
        if (empty($post->meta_description)) {
            $recommendations[] = [
                'type' => 'meta_description',
                'category' => 'meta_data',
                'title' => '메타 설명 추가 필요',
                'description' => '검색 결과에 표시될 매력적인 메타 설명을 작성하세요.',
                'action' => '150-160자 범위의 메타 설명을 작성하여 검색 클릭률을 높이세요.',
                'example' => '이 포스트에서는 [주요 키워드]에 대해 자세히 알아보고 실용적인 팁을 제공합니다.',
                'current_value' => '없음',
                'target_value' => '150-160자',
                'seo_benefit' => '검색 클릭률 30-50% 향상 예상',
                'priority_score' => 95
            ];
        }

        // Title too short
        $titleLength = strlen($post->meta_title ?: $post->title);
        if ($titleLength < 40) {
            $recommendations[] = [
                'type' => 'title_length',
                'category' => 'meta_data',
                'title' => '제목이 너무 짧습니다',
                'description' => '검색 엔진 최적화를 위해 제목을 50-60자로 확장하세요.',
                'action' => '주요 키워드를 포함하여 제목을 더 구체적이고 설명적으로 작성하세요.',
                'example' => '현재: "' . $post->title . '" → 개선: "[키워드] 완벽 가이드: 실무진이 알려주는 5가지 핵심 전략"',
                'current_value' => $titleLength . '자',
                'target_value' => '50-60자',
                'seo_benefit' => '검색 순위 개선 및 클릭률 향상',
                'priority_score' => 90
            ];
        }

        return $recommendations;
    }

    /**
     * Get important recommendations (medium impact, should fix)
     */
    protected function getImportantRecommendations(Post $post, array $scores): array
    {
        $recommendations = [];

        // Missing Open Graph tags
        if (empty($post->og_title) && empty($post->og_description)) {
            $recommendations[] = [
                'type' => 'open_graph',
                'category' => 'social_seo',
                'title' => 'Open Graph 태그 설정',
                'description' => '소셜 미디어 공유 시 더 매력적으로 표시됩니다.',
                'action' => 'og:title, og:description, og:image 태그를 설정하세요.',
                'example' => 'Facebook, LinkedIn 등에서 공유할 때 제목, 설명, 이미지가 자동으로 표시됩니다.',
                'current_value' => '설정 안됨',
                'target_value' => '완전한 OG 태그 세트',
                'seo_benefit' => '소셜 미디어 트래픽 20-40% 증가',
                'priority_score' => 70
            ];
        }

        return $recommendations;
    }

    /**
     * Get suggested recommendations (nice to have)
     */
    protected function getSuggestedRecommendations(Post $post, array $scores): array
    {
        $recommendations = [];

        $recommendations[] = [
            'type' => 'schema_markup',
            'category' => 'technical_seo',
            'title' => '구조화된 데이터 마크업',
            'description' => 'Article Schema를 추가하여 검색 결과를 더 풍부하게 만드세요.',
            'action' => 'JSON-LD 형식의 Article Schema를 페이지에 추가하세요.',
            'example' => '작성자, 발행일, 수정일, 카테고리 등의 구조화된 정보 추가',
            'current_value' => '기본 설정',
            'target_value' => '완전한 Article Schema',
            'seo_benefit' => '리치 스니펫 가능성, 검색 가시성 향상',
            'priority_score' => 45
        ];

        return $recommendations;
    }

    /**
     * Calculate potential impact score for a recommendation
     */
    protected function calculateImpactScore(array $recommendation, array $currentScores): float
    {
        $baseScore = $recommendation['priority_score'] ?? 50;

        // Adjust based on current SEO score
        if ($currentScores['overall'] < 50) {
            $baseScore *= 1.3; // Higher impact for poor performing content
        } elseif ($currentScores['overall'] > 80) {
            $baseScore *= 0.8; // Lower impact for already good content
        }

        return min($baseScore, 100);
    }

    /**
     * Calculate implementation difficulty
     */
    protected function calculateDifficulty(array $recommendation): string
    {
        $difficultyMap = [
            'meta_description' => 'easy',
            'title_length' => 'easy',
            'image_alt_text' => 'easy',
            'open_graph' => 'medium',
            'content_structure' => 'medium',
            'content_length' => 'hard',
            'link_building' => 'medium',
            'keyword_density' => 'medium',
            'schema_markup' => 'hard'
        ];

        return $difficultyMap[$recommendation['type']] ?? 'medium';
    }

    /**
     * Estimate implementation time
     */
    protected function estimateImplementationTime(array $recommendation): string
    {
        $timeMap = [
            'meta_description' => '5분',
            'title_length' => '10분',
            'image_alt_text' => '2분',
            'open_graph' => '15분',
            'content_structure' => '30분',
            'content_length' => '2-3시간',
            'link_building' => '20분',
            'keyword_density' => '30분',
            'schema_markup' => '1시간'
        ];

        return $timeMap[$recommendation['type']] ?? '30분';
    }

    /**
     * Calculate potential score after implementing recommendations
     */
    protected function calculatePotentialScore(array $currentScores, array $recommendations): float
    {
        $potentialGain = 0;
        $totalRecommendations = 0;

        foreach ($recommendations as $priority => $items) {
            foreach ($items as $item) {
                $gain = ($item['impact_score'] / 100) * 0.1; // Each recommendation can improve up to 10%
                $potentialGain += $gain;
                $totalRecommendations++;
            }
        }

        // Diminishing returns for multiple recommendations
        $effectiveGain = $potentialGain * (1 - ($totalRecommendations * 0.05));

        return min($currentScores['overall'] + $effectiveGain, 100);
    }

    /**
     * Identify quick wins (easy + high impact)
     */
    protected function identifyQuickWins(array $recommendations): array
    {
        $quickWins = [];

        foreach ($recommendations as $priority => $items) {
            foreach ($items as $item) {
                if ($item['difficulty'] === 'easy' && $item['impact_score'] > 60) {
                    $quickWins[] = $item;
                }
            }
        }

        // Sort by impact score
        usort($quickWins, function($a, $b) {
            return $b['impact_score'] <=> $a['impact_score'];
        });

        return array_slice($quickWins, 0, 3); // Top 3 quick wins
    }

    /**
     * Generate step-by-step action plan
     */
    protected function generateActionPlan(array $recommendations): array
    {
        $actionPlan = [];
        $allItems = [];

        // Flatten all recommendations
        foreach ($recommendations as $priority => $items) {
            foreach ($items as $item) {
                $item['priority_level'] = $priority;
                $allItems[] = $item;
            }
        }

        // Sort by priority score and difficulty
        usort($allItems, function($a, $b) {
            if ($a['difficulty'] === $b['difficulty']) {
                return $b['impact_score'] <=> $a['impact_score'];
            }

            $difficultyOrder = ['easy' => 1, 'medium' => 2, 'hard' => 3];
            return $difficultyOrder[$a['difficulty']] <=> $difficultyOrder[$b['difficulty']];
        });

        // Group into phases
        $phase1 = array_filter($allItems, fn($item) => $item['difficulty'] === 'easy');
        $phase2 = array_filter($allItems, fn($item) => $item['difficulty'] === 'medium');
        $phase3 = array_filter($allItems, fn($item) => $item['difficulty'] === 'hard');

        if (!empty($phase1)) {
            $actionPlan[] = [
                'phase' => 1,
                'title' => '즉시 실행 (Quick Wins)',
                'duration' => '30분 이내',
                'items' => array_values($phase1)
            ];
        }

        if (!empty($phase2)) {
            $actionPlan[] = [
                'phase' => 2,
                'title' => '단기 개선',
                'duration' => '1-2시간',
                'items' => array_values($phase2)
            ];
        }

        if (!empty($phase3)) {
            $actionPlan[] = [
                'phase' => 3,
                'title' => '장기 최적화',
                'duration' => '반나절 이상',
                'items' => array_values($phase3)
            ];
        }

        return $actionPlan;
    }

    /**
     * Clear recommendation cache
     */
    public function clearCache(?int $postId = null): void
    {
        if ($postId) {
            Cache::forget("seo_recommendations_{$postId}");
        }
    }
}
