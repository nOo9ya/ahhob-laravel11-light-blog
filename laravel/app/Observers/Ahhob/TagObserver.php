<?php

namespace App\Observers\Ahhob;

use App\Models\Ahhob\Tag;
use App\Observers\Ahhob\SitemapCacheObserver;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Tag 모델 Observer
 *
 * Tag 모델의 생성, 수정, 삭제 이벤트를 감지하여
 * sitemap 캐시를 자동으로 무효화하고 관련 캐시를 정리합니다.
 *
 * 처리하는 이벤트:
 * - created: 새 태그 생성 시
 * - updated: 태그 수정 시 (이름, 슬러그, 색상 등)
 * - deleted: 태그 삭제 시
 * - restored: 태그 복원 시 (Soft Delete 사용 시)
 *
 * @package App\Observers\Ahhob
 */
class TagObserver
{
    protected SitemapCacheObserver $sitemapObserver;

    public function __construct(SitemapCacheObserver $sitemapObserver)
    {
        $this->sitemapObserver = $sitemapObserver;
    }

    /**
     * 태그 생성 시 처리
     *
     * 새로운 태그가 생성되면 sitemap 캐시를 무효화하여
     * 검색엔진이 새로운 태그 페이지를 즉시 발견할 수 있도록 합니다.
     */
    public function created(Tag $tag): void
    {
        $this->sitemapObserver->handleTagEvent($tag);
        $this->invalidateTagRelatedCaches($tag, 'created');

        Log::info("Tag 생성됨 - Sitemap 캐시 무효화", [
            'tag_id' => $tag->id,
            'tag_slug' => $tag->slug,
            'tag_name' => $tag->name,
            'tag_color' => $tag->color,
            'action' => 'created'
        ]);
    }

    /**
     * 태그 수정 시 처리
     *
     * 태그가 수정되면 관련 캐시를 무효화합니다.
     * 특히 slug, name, color 변경 시 sitemap과 태그 클라우드 즉시 갱신이 중요합니다.
     */
    public function updated(Tag $tag): void
    {
        $this->sitemapObserver->handleTagEvent($tag);
        $this->invalidateTagRelatedCaches($tag, 'updated');

        // 중요 필드 변경 추적
        $slugChanged = $tag->isDirty('slug');
        $nameChanged = $tag->isDirty('name');
        $colorChanged = $tag->isDirty('color');
        $descriptionChanged = $tag->isDirty('description');

        Log::info("Tag 수정됨 - Sitemap 캐시 무효화", [
            'tag_id' => $tag->id,
            'tag_slug' => $tag->slug,
            'tag_name' => $tag->name,
            'tag_color' => $tag->color,
            'slug_changed' => $slugChanged,
            'name_changed' => $nameChanged,
            'color_changed' => $colorChanged,
            'description_changed' => $descriptionChanged,
            'action' => 'updated'
        ]);
    }

    /**
     * 태그 삭제 시 처리
     *
     * 태그가 삭제되면 해당 태그와 관련된 모든 캐시를 제거하고
     * sitemap에서도 즉시 제거되도록 캐시를 무효화합니다.
     */
    public function deleted(Tag $tag): void
    {
        $this->sitemapObserver->handleTagEvent($tag);
        $this->invalidateTagRelatedCaches($tag, 'deleted');

        // 삭제된 태그의 개별 캐시도 제거
        Cache::forget("tag.{$tag->id}");
        Cache::forget("tag.slug.{$tag->slug}");

        Log::info("Tag 삭제됨 - Sitemap 캐시 무효화", [
            'tag_id' => $tag->id,
            'tag_slug' => $tag->slug,
            'tag_name' => $tag->name,
            'action' => 'deleted'
        ]);
    }

    /**
     * 태그 복원 시 처리 (Soft Delete 사용 시)
     */
    public function restored(Tag $tag): void
    {
        $this->sitemapObserver->handleTagEvent($tag);
        $this->invalidateTagRelatedCaches($tag, 'restored');

        Log::info("Tag 복원됨 - Sitemap 캐시 무효화", [
            'tag_id' => $tag->id,
            'tag_slug' => $tag->slug,
            'tag_name' => $tag->name,
            'action' => 'restored'
        ]);
    }

    /**
     * 태그 관련 캐시 무효화
     *
     * 태그 변경 시 관련된 모든 캐시를 제거합니다:
     * - 개별 태그 캐시
     * - 태그 목록 캐시
     * - 태그별 포스트 캐시
     * - 태그 클라우드 캐시
     * - 인기 태그 캐시
     * - 검색 자동완성 캐시
     */
    protected function invalidateTagRelatedCaches(Tag $tag, string $action): void
    {
        // 개별 태그 캐시
        Cache::forget("tag.{$tag->id}");
        Cache::forget("tag.slug.{$tag->slug}");

        // 태그 목록 캐시
        Cache::forget('tags.all');
        Cache::forget('tags.popular');
        Cache::forget('tags.alphabetical');
        Cache::forget('tags.with_posts_count');
        Cache::forget('tags.with_published_posts');

        // 태그 클라우드 캐시
        Cache::forget('tags.cloud');
        Cache::forget('tags.cloud.weighted');
        Cache::forget('tags.sidebar');

        // 태그별 포스트 캐시
        Cache::forget("tag.{$tag->id}.posts");
        Cache::forget("tag.posts.{$tag->id}");
        Cache::forget("tag.{$tag->slug}.posts");

        // 인기 태그 캐시
        Cache::forget('tags.trending');
        Cache::forget('tags.most_used');
        Cache::forget('tags.recent');

        // 관련 포스트들의 캐시도 무효화
        // (태그가 변경되면 해당 태그를 사용하는 모든 포스트 영향)
        if ($tag->relationLoaded('posts')) {
            foreach ($tag->posts as $post) {
                Cache::forget("post.{$post->id}");
                Cache::forget("post.slug.{$post->slug}");
            }
        }

        // 검색 관련 캐시
        Cache::forget('search.tags');
        Cache::forget('search.autocomplete');
        Cache::forget('search.suggestions');

        // 네비게이션 및 위젯 캐시
        Cache::forget('sidebar.tag_cloud');
        Cache::forget('widget.popular_tags');
        Cache::forget('navigation.tags');

        // RSS 피드 태그별 캐시 (있다면)
        Cache::forget("rss_feed.tag.{$tag->id}");
        Cache::forget("atom_feed.tag.{$tag->id}");

        // 통계 캐시
        Cache::forget('blog.statistics');
        Cache::forget('dashboard.statistics');
        Cache::forget('tags.statistics');
    }

    /**
     * 태그-포스트 관계 변경 시 처리
     *
     * 포스트에 태그가 추가되거나 제거될 때 호출됩니다.
     * pivot 테이블 변경 시에는 별도 처리가 필요할 수 있습니다.
     */
    public function handleTagPostRelationChange(Tag $tag, $postIds = []): void
    {
        $this->sitemapObserver->handleTagEvent($tag);
        $this->invalidateTagRelatedCaches($tag, 'relation_changed');

        // 관련된 포스트들의 캐시도 무효화
        if (!empty($postIds)) {
            foreach ($postIds as $postId) {
                Cache::forget("post.{$postId}");
            }
        }

        Log::info("Tag-Post 관계 변경됨 - 캐시 무효화", [
            'tag_id' => $tag->id,
            'tag_slug' => $tag->slug,
            'affected_posts' => $postIds,
            'action' => 'relation_changed'
        ]);
    }
}