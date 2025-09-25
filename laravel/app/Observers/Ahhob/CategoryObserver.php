<?php

namespace App\Observers\Ahhob;

use App\Models\Ahhob\Category;
use App\Observers\Ahhob\SitemapCacheObserver;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Category 모델 Observer
 *
 * Category 모델의 생성, 수정, 삭제 이벤트를 감지하여
 * sitemap 캐시를 자동으로 무효화하고 관련 캐시를 정리합니다.
 *
 * 처리하는 이벤트:
 * - created: 새 카테고리 생성 시
 * - updated: 카테고리 수정 시 (이름, 슬러그, 활성화 상태 등)
 * - deleted: 카테고리 삭제 시
 * - restored: 카테고리 복원 시 (Soft Delete 사용 시)
 *
 * @package App\Observers\Ahhob
 */
class CategoryObserver
{
    protected SitemapCacheObserver $sitemapObserver;

    public function __construct(SitemapCacheObserver $sitemapObserver)
    {
        $this->sitemapObserver = $sitemapObserver;
    }

    /**
     * 카테고리 생성 시 처리
     *
     * 새로운 카테고리가 생성되면 sitemap 캐시를 무효화하여
     * 검색엔진이 새로운 카테고리 페이지를 즉시 발견할 수 있도록 합니다.
     */
    public function created(Category $category): void
    {
        $this->sitemapObserver->handleCategoryEvent($category);
        $this->invalidateCategoryRelatedCaches($category, 'created');

        Log::info("Category 생성됨 - Sitemap 캐시 무효화", [
            'category_id' => $category->id,
            'category_slug' => $category->slug,
            'category_name' => $category->name,
            'is_active' => $category->is_active,
            'parent_id' => $category->parent_id,
            'action' => 'created'
        ]);
    }

    /**
     * 카테고리 수정 시 처리
     *
     * 카테고리가 수정되면 관련 캐시를 무효화합니다.
     * 특히 slug, is_active 상태, 계층 구조 변경 시 sitemap 즉시 갱신이 중요합니다.
     */
    public function updated(Category $category): void
    {
        $this->sitemapObserver->handleCategoryEvent($category);
        $this->invalidateCategoryRelatedCaches($category, 'updated');

        // 중요 필드 변경 추적
        $slugChanged = $category->isDirty('slug');
        $activeStatusChanged = $category->isDirty('is_active');
        $parentChanged = $category->isDirty('parent_id');
        $nameChanged = $category->isDirty('name');

        Log::info("Category 수정됨 - Sitemap 캐시 무효화", [
            'category_id' => $category->id,
            'category_slug' => $category->slug,
            'category_name' => $category->name,
            'is_active' => $category->is_active,
            'parent_id' => $category->parent_id,
            'slug_changed' => $slugChanged,
            'active_status_changed' => $activeStatusChanged,
            'parent_changed' => $parentChanged,
            'name_changed' => $nameChanged,
            'action' => 'updated'
        ]);

        // 계층 구조 변경 시 하위 카테고리들의 캐시도 무효화
        if ($parentChanged) {
            $this->invalidateChildCategoriesCache($category);
        }
    }

    /**
     * 카테고리 삭제 시 처리
     *
     * 카테고리가 삭제되면 해당 카테고리와 관련된 모든 캐시를 제거하고
     * sitemap에서도 즉시 제거되도록 캐시를 무효화합니다.
     */
    public function deleted(Category $category): void
    {
        $this->sitemapObserver->handleCategoryEvent($category);
        $this->invalidateCategoryRelatedCaches($category, 'deleted');

        // 삭제된 카테고리의 개별 캐시도 제거
        Cache::forget("category.{$category->id}");
        Cache::forget("category.slug.{$category->slug}");

        Log::info("Category 삭제됨 - Sitemap 캐시 무효화", [
            'category_id' => $category->id,
            'category_slug' => $category->slug,
            'category_name' => $category->name,
            'action' => 'deleted'
        ]);
    }

    /**
     * 카테고리 복원 시 처리 (Soft Delete 사용 시)
     */
    public function restored(Category $category): void
    {
        $this->sitemapObserver->handleCategoryEvent($category);
        $this->invalidateCategoryRelatedCaches($category, 'restored');

        Log::info("Category 복원됨 - Sitemap 캐시 무효화", [
            'category_id' => $category->id,
            'category_slug' => $category->slug,
            'category_name' => $category->name,
            'action' => 'restored'
        ]);
    }

    /**
     * 카테고리 관련 캐시 무효화
     *
     * 카테고리 변경 시 관련된 모든 캐시를 제거합니다:
     * - 개별 카테고리 캐시
     * - 카테고리 목록 캐시
     * - 카테고리별 포스트 캐시
     * - 카테고리 계층 구조 캐시
     * - 네비게이션 메뉴 캐시
     * - RSS 피드 캐시
     */
    protected function invalidateCategoryRelatedCaches(Category $category, string $action): void
    {
        // 개별 카테고리 캐시
        Cache::forget("category.{$category->id}");
        Cache::forget("category.slug.{$category->slug}");

        // 카테고리 목록 캐시
        Cache::forget('categories.all');
        Cache::forget('categories.active');
        Cache::forget('categories.tree');
        Cache::forget('categories.with_posts_count');

        // 계층 구조 캐시
        Cache::forget('categories.hierarchy');
        Cache::forget('categories.navigation');
        Cache::forget('categories.breadcrumb');

        // 카테고리별 포스트 캐시
        Cache::forget("category.{$category->id}.posts");
        Cache::forget("category.posts.{$category->id}");
        Cache::forget("category.{$category->slug}.posts");

        // 상위 카테고리 캐시도 무효화 (계층 구조 영향)
        if ($category->parent_id) {
            Cache::forget("category.{$category->parent_id}.children");
            Cache::forget("category.{$category->parent_id}.posts");
        }

        // 하위 카테고리 캐시 무효화
        Cache::forget("category.{$category->id}.children");

        // 네비게이션 및 메뉴 캐시
        Cache::forget('navigation.categories');
        Cache::forget('menu.categories');
        Cache::forget('sidebar.categories');

        // RSS 피드 카테고리별 캐시
        Cache::forget("rss_feed.category.{$category->id}");
        Cache::forget("atom_feed.category.{$category->id}");

        // 검색 관련 캐시
        Cache::forget('search.categories');
        Cache::forget('search.autocomplete');

        // 통계 캐시
        Cache::forget('blog.statistics');
        Cache::forget('dashboard.statistics');
        Cache::forget('categories.statistics');
    }

    /**
     * 하위 카테고리들의 캐시 무효화
     *
     * 상위 카테고리의 계층 구조가 변경되면
     * 모든 하위 카테고리들의 캐시도 함께 무효화합니다.
     */
    protected function invalidateChildCategoriesCache(Category $category): void
    {
        // 하위 카테고리들 조회 (재귀적으로 모든 depth)
        $children = Category::where('parent_id', $category->id)->get();

        foreach ($children as $child) {
            Cache::forget("category.{$child->id}");
            Cache::forget("category.slug.{$child->slug}");
            Cache::forget("category.{$child->id}.posts");

            // 재귀적으로 하위 카테고리의 하위까지 처리
            $this->invalidateChildCategoriesCache($child);
        }

        Log::info("하위 카테고리 캐시 무효화 완료", [
            'parent_category_id' => $category->id,
            'children_count' => $children->count()
        ]);
    }
}