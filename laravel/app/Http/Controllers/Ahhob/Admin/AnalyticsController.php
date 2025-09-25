<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Http\Controllers\Ahhob\AhhobController;
use App\Services\Ahhob\AnalyticsService;
use App\Services\Ahhob\ContentPerformanceService;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;
use App\Models\Ahhob\Analytics\PageView;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class AnalyticsController extends AhhobController
{
    protected AnalyticsService $analyticsService;
    protected ContentPerformanceService $contentPerformanceService;

    public function __construct(
        AnalyticsService $analyticsService,
        ContentPerformanceService $contentPerformanceService
    ) {
        $this->analyticsService = $analyticsService;
        $this->contentPerformanceService = $contentPerformanceService;
    }

    public function dashboard(Request $request)
    {
        $period = $request->get('period', 30);

        $overallStats = [
            'total_posts' => Post::where('status', 'published')->count(),
            'total_categories' => Category::count(),
            'total_tags' => Tag::count(),
            'total_views_30d' => PageView::where('viewed_at', '>=', Carbon::now()->subDays(30))->count(),
            'active_visitors' => PageView::where("viewed_at", ">=", Carbon::now()->subMinutes(5))->distinct("session_id")->count("session_id"),
        ];

        $topPosts = $this->getTopPerformingPosts($period, 10);

        return view('admin.analytics.dashboard', compact('overallStats', 'topPosts', 'period'));
    }

    public function realtimeDashboard()
    {
        return view('admin.analytics.realtime');
    }

    public function realTimeStats(): JsonResponse
    {
        $stats = [
            'active_visitors' => PageView::where("viewed_at", ">=", Carbon::now()->subMinutes(5))->distinct("session_id")->count("session_id"),
            'views_last_hour' => PageView::where('viewed_at', '>=', Carbon::now()->subHour())->count(),
            'views_today' => PageView::whereDate('viewed_at', Carbon::today())->count(),
        ];

        return response()->json($stats);
    }

    public function advancedRealTimeStats(): JsonResponse
    {
        $stats = [
            'active_visitors' => PageView::where("viewed_at", ">=", Carbon::now()->subMinutes(5))->distinct("session_id")->count("session_id"),
            'views_last_hour' => PageView::where('viewed_at', '>=', Carbon::now()->subHour())->count(),
            'views_today' => PageView::whereDate('viewed_at', Carbon::today())->count(),
            'performance_score' => $this->calculateRealTimePerformanceScore(),
            'latest_visitors' => $this->getLatestVisitors(10),
            'top_pages_today' => $this->getTodayTopPages(5),
        ];

        return response()->json($stats);
    }

    protected function calculateRealTimePerformanceScore(): float
    {
        $viewsToday = PageView::whereDate('viewed_at', Carbon::today())->count();
        $uniqueVisitorsToday = PageView::whereDate('viewed_at', Carbon::today())
            ->distinct('session_id')->count('session_id');
            
        if ($viewsToday === 0) {
            return 0.0;
        }
        
        $uniqueRatio = $uniqueVisitorsToday / $viewsToday;
        $activeVisitors = PageView::where("viewed_at", ">=", Carbon::now()->subMinutes(5))->distinct("session_id")->count("session_id");
        $activityScore = min($activeVisitors / 10, 1);
        
        return round(($uniqueRatio * 0.7 + $activityScore * 0.3) * 100, 1);
    }

    protected function getLatestVisitors(int $limit): array
    {
        return PageView::where('viewed_at', '>=', Carbon::now()->subMinutes(5))
            ->select('ip_address', 'country', 'device_type', 'viewed_at')
            ->orderByDesc('viewed_at')
            ->limit($limit)
            ->get()
            ->map(function ($view) {
                return [
                    'country' => $view->country ?: 'Unknown',
                    'device_type' => $view->device_type ?: 'Unknown',
                    'created_at' => $view->viewed_at->toISOString()
                ];
            })
            ->toArray();
    }

    protected function getTodayTopPages(int $limit): array
    {
        $topPageData = PageView::whereDate('viewed_at', Carbon::today())
            ->where('content_type', Post::class)
            ->select('content_id', \DB::raw('count(*) as views'))
            ->groupBy('content_id')
            ->orderByDesc('views')
            ->limit($limit)
            ->get();

        $postIds = $topPageData->pluck('content_id')->toArray();
        $posts = Post::whereIn('id', $postIds)->get()->keyBy('id');

        return $topPageData->map(function ($data) use ($posts) {
            $post = $posts->get($data->content_id);
            return [
                'title' => $post ? $post->title : 'Unknown',
                'views' => $data->views
            ];
        })->toArray();
    }

    protected function getTopPerformingPosts(int $period, int $limit): array
    {
        $startDate = Carbon::now()->subDays($period);

        $topPostIds = PageView::where('content_type', Post::class)
            ->where('viewed_at', '>=', $startDate)
            ->select('content_id', \DB::raw('count(*) as views'))
            ->groupBy('content_id')
            ->orderByDesc('views')
            ->limit($limit)
            ->pluck('content_id')
            ->toArray();

        return Post::whereIn('id', $topPostIds)
            ->select('id', 'title', 'slug', 'published_at')
            ->get()
            ->map(function ($post) use ($startDate) {
                $views = PageView::where('content_type', Post::class)
                    ->where('content_id', $post->id)
                    ->where('viewed_at', '>=', $startDate)
                    ->count();

                return [
                    'id' => $post->id,
                    'title' => $post->title,
                    'slug' => $post->slug,
                    'views' => $views,
                ];
            })
            ->sortByDesc('views')
            ->values()
            ->toArray();
    }
}
