<?php

namespace App\Observers\Ahhob;

use App\Models\Ahhob\Post;
use App\Observers\Ahhob\SitemapCacheObserver;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Post 모델 Observer
 *
 * Post 모델의 생성, 수정, 삭제 이벤트를 감지하여
 * sitemap 캐시를 자동으로 무효화하고 관련 캐시를 정리합니다.
 *
 * 처리하는 이벤트:
 * - created: 새 포스트 생성 시
 * - updated: 포스트 수정 시
 * - deleted: 포스트 삭제 시
 * - saved: 생성 또는 수정 시 (created, updated 통합)
 *
 * @package App\Observers\Ahhob
 */
class PostObserver
{
    protected SitemapCacheObserver $sitemapObserver;

    public function __construct(SitemapCacheObserver $sitemapObserver)
    {
        $this->sitemapObserver = $sitemapObserver;
    }

    /**
     * 포스트 생성 시 처리
     *
     * 새로운 포스트가 생성되면 sitemap과 RSS 피드 캐시를 무효화하여
     * 검색엔진이 새로운 콘텐츠를 즉시 발견할 수 있도록 합니다.
     */
    public function created(Post $post): void
    {
        $this->sitemapObserver->handlePostEvent($post);
        $this->invalidatePostRelatedCaches($post, 'created');

        Log::info("Post 생성됨 - Sitemap 캐시 무효화", [
            'post_id' => $post->id,
            'post_slug' => $post->slug,
            'post_title' => $post->title,
            'status' => $post->status,
            'action' => 'created'
        ]);
    }

    /**
     * 포스트 수정 시 처리
     *
     * 포스트가 수정되면 관련 캐시를 무효화합니다.
     * 특히 상태가 draft → published로 변경되거나 slug가 변경된 경우
     * sitemap 즉시 갱신이 중요합니다.
     */
    public function updated(Post $post): void
    {
        $this->sitemapObserver->handlePostEvent($post);
        $this->invalidatePostRelatedCaches($post, 'updated');

        // 상태 변경 추적
        $statusChanged = $post->isDirty('status');
        $slugChanged = $post->isDirty('slug');

        Log::info("Post 수정됨 - Sitemap 캐시 무효화", [
            'post_id' => $post->id,
            'post_slug' => $post->slug,
            'post_title' => $post->title,
            'status' => $post->status,
            'status_changed' => $statusChanged,
            'slug_changed' => $slugChanged,
            'action' => 'updated'
        ]);
    }

    /**
     * 포스트 삭제 시 처리
     *
     * 포스트가 삭제되면 해당 포스트와 관련된 모든 캐시를 제거하고
     * sitemap에서도 즉시 제거되도록 캐시를 무효화합니다.
     */
    public function deleted(Post $post): void
    {
        $this->sitemapObserver->handlePostEvent($post);
        $this->invalidatePostRelatedCaches($post, 'deleted');

        // 삭제된 포스트의 개별 캐시도 제거
        Cache::forget("post.{$post->id}");
        Cache::forget("post.slug.{$post->slug}");

        Log::info("Post 삭제됨 - Sitemap 캐시 무효화", [
            'post_id' => $post->id,
            'post_slug' => $post->slug,
            'post_title' => $post->title,
            'action' => 'deleted'
        ]);
    }

    /**
     * 포스트 복원 시 처리 (Soft Delete 사용 시)
     */
    public function restored(Post $post): void
    {
        $this->sitemapObserver->handlePostEvent($post);
        $this->invalidatePostRelatedCaches($post, 'restored');

        Log::info("Post 복원됨 - Sitemap 캐시 무효화", [
            'post_id' => $post->id,
            'post_slug' => $post->slug,
            'post_title' => $post->title,
            'action' => 'restored'
        ]);
    }

    /**
     * 포스트 관련 캐시 무효화
     *
     * 포스트 변경 시 관련된 모든 캐시를 제거합니다:
     * - 개별 포스트 캐시
     * - 포스트 목록 캐시
     * - 카테고리별 포스트 캐시
     * - 태그별 포스트 캐시
     * - 인기/최신 포스트 캐시
     * - RSS 피드 캐시
     */
    protected function invalidatePostRelatedCaches(Post $post, string $action): void
    {
        // 개별 포스트 캐시
        Cache::forget("post.{$post->id}");
        Cache::forget("post.slug.{$post->slug}");

        // 포스트 목록 캐시
        Cache::forget('posts.published');
        Cache::forget('posts.recent');
        Cache::forget('posts.popular');
        Cache::forget('posts.featured');

        // 카테고리별 포스트 캐시
        if ($post->category_id) {
            Cache::forget("category.{$post->category_id}.posts");
            Cache::forget("category.posts.{$post->category_id}");
        }

        // 태그별 포스트 캐시 (포스트의 모든 태그에 대해)
        if ($post->relationLoaded('tags')) {
            foreach ($post->tags as $tag) {
                Cache::forget("tag.{$tag->id}.posts");
                Cache::forget("tag.posts.{$tag->id}");
            }
        }

        // 검색 관련 캐시
        Cache::forget('search.posts');
        Cache::forget('search.autocomplete');

        // RSS 피드 캐시
        Cache::forget('rss_feed');
        Cache::forget('atom_feed');
        if ($post->category_id) {
            Cache::forget("rss_feed.category.{$post->category_id}");
        }

        // 통계 캐시
        Cache::forget('blog.statistics');
        Cache::forget('dashboard.statistics');
    }
}