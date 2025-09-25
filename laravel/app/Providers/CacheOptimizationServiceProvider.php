<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

/**
 * 캐시 최적화 서비스 프로바이더
 *
 * Redis 캐싱 최적화, 뷰 캐싱, 쿼리 결과 캐싱 등을 관리합니다.
 */
class CacheOptimizationServiceProvider extends ServiceProvider
{
    /**
     * 서비스 등록
     */
    public function register(): void
    {
        // 캐시 매크로 등록
        $this->registerCacheMacros();
    }

    /**
     * 서비스 부팅
     */
    public function boot(): void
    {
        // 뷰 캐싱 설정
        $this->setupViewCaching();

        // 쿼리 캐싱 설정
        $this->setupQueryCaching();

        // 성능 모니터링
        $this->setupPerformanceMonitoring();
    }

    /**
     * 캐시 매크로 등록
     */
    private function registerCacheMacros(): void
    {
        // 블로그 관련 캐시 키 생성 매크로
        Cache::macro('blogKey', function (string $key, ...$params) {
            $prefix = 'ahhob_blog_';
            $suffix = $params ? '_' . implode('_', $params) : '';
            return $prefix . $key . $suffix;
        });

        // 사용자별 캐시 키 생성 매크로
        Cache::macro('userKey', function (string $key, $userId = null) {
            $userId = $userId ?? auth()->id() ?? 'guest';
            return "user_{$userId}_{$key}";
        });

        // 조건부 캐시 매크로
        Cache::macro('rememberWhen', function (bool $condition, string $key, int $ttl, callable $callback) {
            if (!$condition) {
                return $callback();
            }
            return Cache::remember($key, $ttl, $callback);
        });
    }

    /**
     * 뷰 캐싱 설정
     */
    private function setupViewCaching(): void
    {
        // 공개 페이지 뷰 캐싱 (게스트 사용자만)
        View::composer(['blog.themes.default.*'], function ($view) {
            if (auth()->guest() && app()->environment('production')) {
                $cacheKey = 'view_' . md5($view->getName() . serialize($view->getData()));
                $ttl = 3600; // 1시간

                $cachedContent = Cache::get($cacheKey);
                if (!$cachedContent) {
                    $cachedContent = $view->render();
                    Cache::put($cacheKey, $cachedContent, $ttl);
                }
            }
        });
    }

    /**
     * 쿼리 캐싱 설정
     */
    private function setupQueryCaching(): void
    {
        // 자주 사용되는 쿼리 캐싱
        if (app()->environment('production')) {
            // 카테고리 목록 캐싱
            Cache::remember('categories_list', 86400, function () {
                return \App\Models\Ahhob\Category::withCount('publishedPosts')
                    ->having('published_posts_count', '>', 0)
                    ->orderBy('name')
                    ->get();
            });

            // 인기 태그 캐싱
            Cache::remember('popular_tags', 86400, function () {
                return \App\Models\Ahhob\Tag::withCount(['posts' => function ($query) {
                        $query->published();
                    }])
                    ->having('posts_count', '>', 0)
                    ->orderBy('posts_count', 'desc')
                    ->limit(20)
                    ->get();
            });
        }
    }

    /**
     * 성능 모니터링 설정
     */
    private function setupPerformanceMonitoring(): void
    {
        // 쿼리 실행 시간 모니터링
        if (app()->environment(['local', 'development'])) {
            DB::listen(function ($query) {
                if ($query->time > 100) { // 100ms 이상 걸리는 쿼리 로깅
                    logger()->warning('Slow query detected', [
                        'sql' => $query->sql,
                        'bindings' => $query->bindings,
                        'time' => $query->time . 'ms'
                    ]);
                }
            });
        }

        // 캐시 히트율 모니터링
        $this->monitorCacheHitRate();
    }

    /**
     * 캐시 히트율 모니터링
     */
    private function monitorCacheHitRate(): void
    {
        if (app()->environment(['local', 'development'])) {
            // Redis 통계 정보 수집
            app()->terminating(function () {
                try {
                    $redis = Cache::getRedis();
                    $info = $redis->info('stats');

                    if (isset($info['keyspace_hits']) && isset($info['keyspace_misses'])) {
                        $hits = $info['keyspace_hits'];
                        $misses = $info['keyspace_misses'];
                        $total = $hits + $misses;

                        if ($total > 0) {
                            $hitRate = ($hits / $total) * 100;
                            logger()->info("Cache hit rate: {$hitRate}%", [
                                'hits' => $hits,
                                'misses' => $misses,
                                'total' => $total
                            ]);
                        }
                    }
                } catch (\Exception $e) {
                    // Redis 연결 실패 시 무시
                }
            });
        }
    }
}