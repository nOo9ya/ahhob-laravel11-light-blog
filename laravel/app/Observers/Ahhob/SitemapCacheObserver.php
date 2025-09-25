<?php

namespace App\Observers\Ahhob;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Sitemap 캐시 무효화 Observer
 *
 * Post, Category, Tag 모델의 생성/수정/삭제 시
 * 관련 sitemap 캐시를 자동으로 무효화하여 SEO 최적화를 제공합니다.
 *
 * 무효화되는 캐시:
 * - sitemap_index: 메인 사이트맵 인덱스
 * - sitemap_posts: 블로그 포스트 사이트맵
 * - sitemap_categories: 카테고리 사이트맵
 * - sitemap_tags: 태그 사이트맵
 * - sitemap_pages: 정적 페이지 사이트맵
 * - robots_txt: robots.txt 캐시
 *
 * @package App\Observers\Ahhob
 */
class SitemapCacheObserver
{
    /**
     * 모든 sitemap 관련 캐시 무효화
     *
     * 모델 변경 시 연관된 모든 sitemap 캐시를 제거하여
     * 검색엔진이 최신 사이트 구조를 즉시 인식할 수 있도록 합니다.
     */
    protected function invalidateSitemapCaches(string $triggerModel = null): void
    {
        $cacheKeys = [
            'sitemap_index',      // 메인 사이트맵 인덱스
            'sitemap_posts',      // 포스트 사이트맵
            'sitemap_categories', // 카테고리 사이트맵
            'sitemap_tags',       // 태그 사이트맵
            'sitemap_pages',      // 정적 페이지 사이트맵
            'robots_txt',         // robots.txt 파일
        ];

        foreach ($cacheKeys as $key) {
            if (Cache::forget($key)) {
                Log::info("Sitemap 캐시 무효화 성공: {$key}", [
                    'trigger_model' => $triggerModel,
                    'cache_key' => $key,
                    'timestamp' => now()->toISOString()
                ]);
            }
        }

        // RSS 피드 캐시도 함께 무효화 (sitemap과 연관성 있음)
        $rssCacheKeys = [
            'rss_feed',
            'atom_feed',
            'category_feeds'
        ];

        foreach ($rssCacheKeys as $key) {
            Cache::forget($key);
        }

        Log::info("Sitemap 캐시 자동 무효화 완료", [
            'trigger_model' => $triggerModel,
            'invalidated_caches' => array_merge($cacheKeys, $rssCacheKeys),
            'timestamp' => now()->toISOString()
        ]);
    }

    /**
     * Post 모델 관련 이벤트 핸들러
     */
    public function handlePostEvent($model): void
    {
        $this->invalidateSitemapCaches('Post');
    }

    /**
     * Category 모델 관련 이벤트 핸들러
     */
    public function handleCategoryEvent($model): void
    {
        $this->invalidateSitemapCaches('Category');
    }

    /**
     * Tag 모델 관련 이벤트 핸들러
     */
    public function handleTagEvent($model): void
    {
        $this->invalidateSitemapCaches('Tag');
    }

    /**
     * 강제 sitemap 캐시 재생성
     *
     * 관리자가 수동으로 sitemap 캐시를 갱신하고 싶을 때 사용
     */
    public static function forceSitemapRefresh(): void
    {
        $observer = new self();
        $observer->invalidateSitemapCaches('Manual');

        Log::info("Sitemap 캐시 수동 갱신 완료", [
            'action' => 'manual_refresh',
            'timestamp' => now()->toISOString()
        ]);
    }

    /**
     * Sitemap 캐시 상태 확인
     */
    public static function getSitemapCacheStatus(): array
    {
        $cacheKeys = [
            'sitemap_index',
            'sitemap_posts',
            'sitemap_categories',
            'sitemap_tags',
            'sitemap_pages',
            'robots_txt'
        ];

        $status = [];
        foreach ($cacheKeys as $key) {
            $status[$key] = [
                'exists' => Cache::has($key),
                'size' => Cache::has($key) ? strlen(Cache::get($key)) : 0,
                'last_updated' => Cache::has($key) ? 'cached' : 'not_cached'
            ];
        }

        return $status;
    }
}