<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Http\Controllers\Ahhob\AhhobController;
use App\Services\Ahhob\SeoAnalysisService;
use App\Services\Ahhob\AdvancedSeoAnalysisService;
use App\Services\Ahhob\SeoRecommendationService;
use App\Models\Ahhob\Post;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SeoController extends AhhobController
{
    protected SeoAnalysisService $seoAnalysisService;
    protected AdvancedSeoAnalysisService $advancedSeoAnalysisService;
    protected SeoRecommendationService $seoRecommendationService;

    public function __construct(
        SeoAnalysisService $seoAnalysisService,
        AdvancedSeoAnalysisService $advancedSeoAnalysisService,
        SeoRecommendationService $seoRecommendationService
    ) {
        $this->seoAnalysisService = $seoAnalysisService;
        $this->advancedSeoAnalysisService = $advancedSeoAnalysisService;
        $this->seoRecommendationService = $seoRecommendationService;
    }

    public function dashboard()
    {
        $siteAnalysis = $this->seoAnalysisService->analyzeSite();
        
        return view('admin.seo.dashboard', compact('siteAnalysis'));
    }

    public function analyzePost(Request $request, int $postId)
    {
        $post = Post::findOrFail($postId);
        $analysis = $this->seoAnalysisService->analyzePost($postId);

        if ($request->expectsJson()) {
            return response()->json($analysis);
        }

        return view('admin.seo.post-analysis', compact('post', 'analysis'));
    }

    public function postsList(Request $request)
    {
        $posts = Post::where('status', 'published')
            ->with(['category', 'tags'])
            ->orderByDesc('created_at')
            ->paginate(20);

        $postsWithScores = $posts->getCollection()->map(function ($post) {
            $scores = $this->seoAnalysisService->calculateSeoScore($post);
            $post->seo_score = $scores['overall'];
            return $post;
        });

        $posts->setCollection($postsWithScores);

        return view('admin.seo.posts-list', compact('posts'));
    }

    public function bulkAnalyze(Request $request): JsonResponse
    {
        $postIds = $request->input('post_ids', []);
        $results = [];

        foreach ($postIds as $postId) {
            try {
                $analysis = $this->seoAnalysisService->analyzePost($postId);
                $results[$postId] = [
                    'success' => true,
                    'seo_score' => $analysis['seo_score']['overall'],
                    'issues_count' => count($analysis['recommendations'])
                ];
            } catch (\Exception $e) {
                $results[$postId] = [
                    'success' => false,
                    'error' => $e->getMessage()
                ];
            }
        }

        return response()->json($results);
    }

    public function generateSitemap(): JsonResponse
    {
        try {
            $posts = Post::where('status', 'published')
                ->select('slug', 'updated_at')
                ->get();

            $sitemap = [
                'generated_at' => now()->toISOString(),
                'total_urls' => $posts->count(),
                'urls' => $posts->map(function ($post) {
                    return [
                        'url' => url("/posts/{$post->slug}"),
                        'lastmod' => $post->updated_at->toISOString(),
                        'priority' => '0.8'
                    ];
                })
            ];

            return response()->json([
                'success' => true,
                'sitemap' => $sitemap
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function performanceTrends(Request $request, int $postId): JsonResponse
    {
        try {
            $days = $request->input('days', 30);
            $trends = $this->advancedSeoAnalysisService->getSeoPerformanceTrends($postId, $days);

            return response()->json([
                'success' => true,
                'trends' => $trends
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function advancedBulkAnalyze(Request $request): JsonResponse
    {
        try {
            $postIds = $request->input('post_ids');
            $analysis = $this->advancedSeoAnalysisService->bulkAnalyzePosts($postIds);

            return response()->json([
                'success' => true,
                'analysis' => $analysis
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function performanceGrade(Request $request, int $postId): JsonResponse
    {
        try {
            $post = Post::findOrFail($postId);
            $scores = $this->seoAnalysisService->calculateSeoScore($post);
            $grade = $this->advancedSeoAnalysisService->getPerformanceGrade($scores['overall']);

            return response()->json([
                'success' => true,
                'post_id' => $postId,
                'seo_score' => $scores['overall'],
                'grade' => $grade,
                'breakdown' => $scores
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getRecommendations(Request $request, int $postId): JsonResponse
    {
        try {
            $recommendations = $this->seoRecommendationService->generateRecommendations($postId);

            return response()->json([
                'success' => true,
                'recommendations' => $recommendations
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function recommendationsView(Request $request, int $postId)
    {
        try {
            $post = Post::findOrFail($postId);
            $recommendations = $this->seoRecommendationService->generateRecommendations($postId);

            return view('admin.seo.recommendations', compact('post', 'recommendations'));
        } catch (\Exception $e) {
            return back()->with('error', 'SEO 추천을 생성하는 중 오류가 발생했습니다: ' . $e->getMessage());
        }
    }

    public function actionPlan(Request $request, int $postId): JsonResponse
    {
        try {
            $recommendations = $this->seoRecommendationService->generateRecommendations($postId);
            $actionPlan = $recommendations['action_plan'];

            return response()->json([
                'success' => true,
                'action_plan' => $actionPlan,
                'quick_wins' => $recommendations['quick_wins'],
                'potential_improvement' => $recommendations['potential_score'] - $recommendations['current_score']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function bulkRecommendations(Request $request): JsonResponse
    {
        try {
            $postIds = $request->input('post_ids', []);
            $results = [];

            foreach ($postIds as $postId) {
                try {
                    $recommendations = $this->seoRecommendationService->generateRecommendations($postId);
                    $post = Post::find($postId);

                    $results[] = [
                        'post_id' => $postId,
                        'post_title' => $post ? $post->title : 'Unknown',
                        'current_score' => $recommendations['current_score'],
                        'potential_score' => $recommendations['potential_score'],
                        'improvement_potential' => $recommendations['potential_score'] - $recommendations['current_score'],
                        'critical_issues' => count($recommendations['recommendations']['critical']),
                        'quick_wins_count' => count($recommendations['quick_wins'])
                    ];
                } catch (\Exception $e) {
                    $results[] = [
                        'post_id' => $postId,
                        'error' => $e->getMessage()
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'results' => $results,
                'summary' => [
                    'total_posts' => count($results),
                    'avg_improvement_potential' => collect($results)->avg('improvement_potential') ?? 0,
                    'posts_with_high_potential' => collect($results)->where('improvement_potential', '>', 20)->count()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function clearCache(Request $request): JsonResponse
    {
        try {
            $postId = $request->input('post_id');
            $this->seoAnalysisService->clearCache($postId);
            $this->seoRecommendationService->clearCache($postId);

            return response()->json([
                'success' => true,
                'message' => 'SEO 분석 및 추천 캐시가 삭제되었습니다.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
