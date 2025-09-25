<?php

namespace App\Services\Ahhob;

use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;
use App\Models\Ahhob\Analytics\PageView;
use App\Models\Ahhob\Analytics\ContentAnalytics;
use App\Models\Ahhob\Analytics\UserSession;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class ContentPerformanceService
{
    protected int $cacheTimeout = 3600;

    public function getPostPerformance(int $postId, array $options = []): array
    {
        $post = Post::with(['category', 'tags'])->findOrFail($postId);
        $period = $options['period'] ?? 30;
        $startDate = Carbon::now()->subDays($period);

        return [
            'post_info' => [
                'id' => $post->id,
                'title' => $post->title,
                'slug' => $post->slug,
                'published_at' => $post->published_at,
                'category' => $post->category?->name,
                'tags' => $post->tags->pluck('name')->toArray(),
            ],
            'metrics' => [
                'total_views' => $this->getPostTotalViews($postId, $startDate),
                'unique_visitors' => $this->getPostUniqueVisitors($postId, $startDate),
                'engagement_score' => $this->calculatePostEngagementScore($postId, $startDate),
            ],
        ];
    }

    protected function getPostTotalViews(int $postId, Carbon $startDate): int
    {
        return PageView::where('content_type', Post::class)
            ->where('content_id', $postId)
            ->where('viewed_at', '>=', $startDate)
            ->count();
    }

    protected function getPostUniqueVisitors(int $postId, Carbon $startDate): int
    {
        return PageView::where('content_type', Post::class)
            ->where('content_id', $postId)
            ->where('viewed_at', '>=', $startDate)
            ->distinct('session_id')
            ->count('session_id');
    }

    protected function calculatePostEngagementScore(int $postId, Carbon $startDate): float
    {
        $views = $this->getPostTotalViews($postId, $startDate);
        $uniqueVisitors = $this->getPostUniqueVisitors($postId, $startDate);

        if ($views === 0) {
            return 0.0;
        }

        $uniqueVisitorRatio = $uniqueVisitors / $views;
        return round($uniqueVisitorRatio * 100, 2);
    }
}
