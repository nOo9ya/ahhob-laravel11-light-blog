<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Builder;

/**
 * 캐시 가능한 쿼리 트레이트
 *
 * Eloquent 모델에서 쿼리 결과를 자동으로 캐싱할 수 있도록 지원합니다.
 */
trait CacheableQueries
{
    /**
     * 캐시된 쿼리 실행
     */
    public function scopeCached(Builder $query, string $key, int $ttl = 3600): Builder
    {
        $cacheKey = $this->generateCacheKey($key);

        return $query->when(
            Cache::has($cacheKey),
            function ($query) use ($cacheKey) {
                // 캐시된 결과가 있으면 그것을 반환
                return Cache::get($cacheKey);
            },
            function ($query) use ($cacheKey, $ttl) {
                // 캐시된 결과가 없으면 쿼리 실행 후 캐시
                $result = $query->get();
                Cache::put($cacheKey, $result, $ttl);
                return $result;
            }
        );
    }

    /**
     * 발행된 포스트만 조회 (캐싱 포함)
     */
    public function scopePublishedCached(Builder $query, int $ttl = 1800): Builder
    {
        $cacheKey = $this->generateCacheKey('published_posts');

        if (Cache::has($cacheKey)) {
            return $query->whereIn('id', Cache::get($cacheKey));
        }

        $publishedIds = $query->clone()
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->pluck('id')
            ->toArray();

        Cache::put($cacheKey, $publishedIds, $ttl);

        return $query->whereIn('id', $publishedIds);
    }

    /**
     * 인기 포스트 조회 (캐싱 포함)
     */
    public function scopePopularCached(Builder $query, int $limit = 10, int $ttl = 3600): Builder
    {
        $cacheKey = $this->generateCacheKey("popular_posts_{$limit}");

        if (Cache::has($cacheKey)) {
            $cachedIds = Cache::get($cacheKey);
            return $query->whereIn('id', $cachedIds)
                ->orderByRaw('FIELD(id, ' . implode(',', $cachedIds) . ')');
        }

        $popularIds = $query->clone()
            ->select('id')
            ->withCount(['comments' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->orderBy('views_count', 'desc')
            ->orderBy('comments_count', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->pluck('id')
            ->toArray();

        Cache::put($cacheKey, $popularIds, $ttl);

        return $query->whereIn('id', $popularIds)
            ->orderByRaw('FIELD(id, ' . implode(',', $popularIds) . ')');
    }

    /**
     * 관련 포스트 조회 (캐싱 포함)
     */
    public function getRelatedPostsCached(int $limit = 5, int $ttl = 7200): \Illuminate\Database\Eloquent\Collection
    {
        $cacheKey = $this->generateCacheKey("related_posts_{$this->id}_{$limit}");

        return Cache::remember($cacheKey, $ttl, function () use ($limit) {
            // 같은 카테고리의 다른 포스트
            $categoryRelated = static::where('category_id', $this->category_id)
                ->where('id', '!=', $this->id)
                ->where('status', 'published')
                ->where('published_at', '<=', now())
                ->inRandomOrder()
                ->limit($limit)
                ->get();

            if ($categoryRelated->count() >= $limit) {
                return $categoryRelated;
            }

            // 같은 태그를 가진 포스트
            $tagIds = $this->tags->pluck('id')->toArray();
            if (!empty($tagIds)) {
                $tagRelated = static::whereHas('tags', function ($query) use ($tagIds) {
                        $query->whereIn('tags.id', $tagIds);
                    })
                    ->where('id', '!=', $this->id)
                    ->where('status', 'published')
                    ->where('published_at', '<=', now())
                    ->whereNotIn('id', $categoryRelated->pluck('id')->toArray())
                    ->inRandomOrder()
                    ->limit($limit - $categoryRelated->count())
                    ->get();

                return $categoryRelated->merge($tagRelated);
            }

            return $categoryRelated;
        });
    }

    /**
     * 아카이브 데이터 조회 (캐싱 포함)
     */
    public function scopeArchiveCached(Builder $query, int $ttl = 86400): array
    {
        $cacheKey = $this->generateCacheKey('archive_data');

        return Cache::remember($cacheKey, $ttl, function () use ($query) {
            return $query->clone()
                ->selectRaw('YEAR(published_at) as year, MONTH(published_at) as month, COUNT(*) as count')
                ->where('status', 'published')
                ->where('published_at', '<=', now())
                ->groupBy('year', 'month')
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->get()
                ->map(function ($item) {
                    return [
                        'year' => $item->year,
                        'month' => $item->month,
                        'count' => $item->count,
                        'month_name' => date('F', mktime(0, 0, 0, $item->month, 1))
                    ];
                })
                ->toArray();
        });
    }

    /**
     * 통계 데이터 조회 (캐싱 포함)
     */
    public static function getStatsCached(int $ttl = 1800): array
    {
        $cacheKey = 'blog_stats_' . static::class;

        return Cache::remember($cacheKey, $ttl, function () {
            $model = new static();
            $tableName = $model->getTable();

            $stats = [
                'total_count' => static::count(),
                'published_count' => static::where('status', 'published')->count(),
                'recent_count' => static::where('created_at', '>=', now()->subDays(7))->count(),
            ];

            // 포스트 모델인 경우 추가 통계
            if (method_exists($model, 'views_count')) {
                $stats['total_views'] = static::sum('views_count');
                $stats['most_viewed'] = static::orderBy('views_count', 'desc')->first();
            }

            return $stats;
        });
    }

    /**
     * 캐시 키 생성
     */
    private function generateCacheKey(string $key): string
    {
        $table = $this->getTable();
        $prefix = config('cache.prefix', 'ahhob_blog_');
        return $prefix . $table . '_' . $key;
    }

    /**
     * 모델 캐시 무효화
     */
    public function invalidateCache(): void
    {
        $patterns = [
            $this->generateCacheKey('*'),
            'blog_stats_' . static::class,
            'archive_data',
            'popular_posts_*',
            'related_posts_*',
        ];

        foreach ($patterns as $pattern) {
            if (str_contains($pattern, '*')) {
                // 와일드카드 패턴인 경우 Redis 키 스캔 필요
                $this->clearCacheByPattern($pattern);
            } else {
                Cache::forget($pattern);
            }
        }
    }

    /**
     * 패턴으로 캐시 삭제
     */
    private function clearCacheByPattern(string $pattern): void
    {
        try {
            if (Cache::getStore() instanceof \Illuminate\Cache\RedisStore) {
                $redis = Cache::getRedis();
                $keys = $redis->keys($pattern);

                if (!empty($keys)) {
                    $redis->del($keys);
                }
            }
        } catch (\Exception $e) {
            // Redis 연결 실패 시 로그만 남기고 계속 진행
            logger()->warning('Cache pattern clear failed', [
                'pattern' => $pattern,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * 모델 이벤트에 캐시 무효화 연결
     */
    protected static function bootCacheableQueries(): void
    {
        static::saved(function ($model) {
            $model->invalidateCache();
        });

        static::deleted(function ($model) {
            $model->invalidateCache();
        });

        static::restored(function ($model) {
            $model->invalidateCache();
        });
    }
}