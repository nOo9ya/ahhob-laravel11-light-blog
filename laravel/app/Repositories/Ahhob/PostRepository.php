<?php

namespace App\Repositories\Ahhob;

use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Support\Facades\Cache;

/**
 * 포스트 데이터 액세스 저장소
 *
 * Repository 패턴으로 데이터 액세스 로직을 분리하고,
 * Eager Loading과 캐싱 전략으로 성능을 최적화합니다.
 * 의존성 주입을 통한 설정 관리와 쿼리 스코프 활용으로 재사용성을 높입니다.
 *
 * @package App\Repositories\Ahhob
 */
class PostRepository
{
    protected ConfigRepository $config;
    protected array $defaultEagerLoad;
    protected int $defaultPerPage;
    protected int $adminPerPage;
    protected bool $cacheEnabled;
    protected array $cacheTtl;
    protected string $cachePrefix;

    /**
     * 의존성 주입을 통한 설정 초기화
     */
    public function __construct(ConfigRepository $config)
    {
        $this->config = $config;
        $this->defaultEagerLoad = $config->get('ahhob.performance.eager_load.posts', ['category', 'tags', 'author']);
        $this->defaultPerPage = $config->get('ahhob.posts.per_page', 15);
        $this->adminPerPage = $config->get('ahhob.posts.admin_per_page', 15);
        $this->cacheEnabled = $config->get('ahhob.cache.auto_invalidation', true);
        $this->cacheTtl = $config->get('ahhob.cache.ttl', []);
        $this->cachePrefix = $config->get('ahhob.cache.prefix', 'ahhob');
    }

    /**
     * 기본 쿼리 빌더 (Eager Loading 적용)
     */
    protected function query(): Builder
    {
        return Post::with($this->defaultEagerLoad);
    }

    /**
     * ID로 포스트 조회
     */
    public function findById(int $id, array $relations = []): ?Post
    {
        $eagerLoad = empty($relations) ? $this->defaultEagerLoad : $relations;

        if ($this->cacheEnabled) {
            $cacheKey = "{$this->cachePrefix}.posts.{$id}";
            $cacheTtl = $this->cacheTtl['posts'] ?? 3600;

            return Cache::remember($cacheKey, $cacheTtl, function () use ($id, $eagerLoad) {
                return Post::with($eagerLoad)->find($id);
            });
        }

        return Post::with($eagerLoad)->find($id);
    }

    /**
     * 슬러그로 포스트 조회
     */
    public function findBySlug(string $slug, array $relations = []): ?Post
    {
        $eagerLoad = empty($relations) ? $this->defaultEagerLoad : $relations;

        if ($this->cacheEnabled) {
            $cacheKey = "{$this->cachePrefix}.posts.slug.{$slug}";
            $cacheTtl = $this->cacheTtl['posts'] ?? 3600;

            return Cache::remember($cacheKey, $cacheTtl, function () use ($slug, $eagerLoad) {
                return Post::with($eagerLoad)->where('slug', $slug)->first();
            });
        }

        return Post::with($eagerLoad)->where('slug', $slug)->first();
    }

    /**
     * 모든 포스트 조회 (페이지네이션)
     */
    public function getAllPaginated(array $filters = [], int $perPage = null): LengthAwarePaginator
    {
        $perPage = $perPage ?? $this->defaultPerPage;
        $query = $this->query();

        $query = $this->applyFilters($query, $filters);

        return $query->latest('created_at')->paginate($perPage);
    }

    /**
     * 관리자용 포스트 목록 조회
     */
    public function getAdminPaginated(array $filters = [], int $perPage = null): LengthAwarePaginator
    {
        $perPage = $perPage ?? $this->adminPerPage;
        $query = $this->query();

        $query = $this->applyAdminFilters($query, $filters);

        return $query->latest('created_at')->paginate($perPage);
    }

    /**
     * 발행된 포스트만 조회
     */
    public function getPublishedPaginated(array $filters = [], int $perPage = null): LengthAwarePaginator
    {
        $perPage = $perPage ?? $this->defaultPerPage;
        $query = $this->query()->published();

        $query = $this->applyFilters($query, $filters);

        return $query->latest('published_at')->paginate($perPage);
    }

    /**
     * 카테고리별 포스트 조회
     */
    public function getByCategoryPaginated(int $categoryId, int $perPage = null): LengthAwarePaginator
    {
        $perPage = $perPage ?? $this->defaultPerPage;

        return $this->query()
            ->published()
            ->where('category_id', $categoryId)
            ->latest('published_at')
            ->paginate($perPage);
    }

    /**
     * 태그별 포스트 조회
     */
    public function getByTagPaginated(int $tagId, int $perPage = null): LengthAwarePaginator
    {
        $perPage = $perPage ?? $this->defaultPerPage;

        return $this->query()
            ->published()
            ->whereHas('tags', function ($query) use ($tagId) {
                $query->where('tag_id', $tagId);
            })
            ->latest('published_at')
            ->paginate($perPage);
    }

    /**
     * 인기 포스트 조회
     */
    public function getPopular(int $limit = null): Collection
    {
        $limit = $limit ?? $this->config->get('ahhob.posts.popular_posts_limit', 5);

        if ($this->cacheEnabled) {
            $cacheKey = "{$this->cachePrefix}.posts.popular.{$limit}";
            $cacheTtl = $this->cacheTtl['popular_posts'] ?? 1800;

            return Cache::remember($cacheKey, $cacheTtl, function () use ($limit) {
                return $this->query()
                    ->published()
                    ->orderBy('views_count', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->limit($limit)
                    ->get();
            });
        }

        return $this->query()
            ->published()
            ->orderBy('views_count', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * 관련 포스트 조회
     */
    public function getRelated(Post $post, int $limit = null): Collection
    {
        $limit = $limit ?? $this->config->get('ahhob.posts.related_posts_limit', 3);

        if ($this->cacheEnabled) {
            $cacheKey = "{$this->cachePrefix}.posts.related.{$post->id}.{$limit}";
            $cacheTtl = $this->cacheTtl['related_posts'] ?? 3600;

            return Cache::remember($cacheKey, $cacheTtl, function () use ($post, $limit) {
                return $this->getRelatedQuery($post, $limit)->get();
            });
        }

        return $this->getRelatedQuery($post, $limit)->get();
    }

    /**
     * 관련 포스트 쿼리 빌더
     */
    protected function getRelatedQuery(Post $post, int $limit): Builder
    {
        return $this->query()
            ->published()
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->latest('published_at')
            ->limit($limit);
    }

    /**
     * 최근 포스트 조회
     */
    public function getRecent(int $limit = 10): Collection
    {
        return $this->query()
            ->published()
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }

    /**
     * 검색
     */
    public function search(string $term, array $filters = [], int $perPage = null): LengthAwarePaginator
    {
        $perPage = $perPage ?? $this->config->get('ahhob.search.per_page', 10);
        $weights = $this->config->get('ahhob.search.weights', []);

        $query = $this->query()->published();

        // 가중치를 고려한 검색
        $query->where(function ($q) use ($term, $weights) {
            $titleWeight = $weights['title'] ?? 3;
            $contentWeight = $weights['content'] ?? 2;
            $excerptWeight = $weights['excerpt'] ?? 1;

            $q->where('title', 'like', "%{$term}%")
              ->orWhere('content', 'like', "%{$term}%")
              ->orWhere('excerpt', 'like', "%{$term}%");
        });

        // 태그 검색
        if ($weights['tags'] ?? 0) {
            $query->orWhereHas('tags', function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%");
            });
        }

        $query = $this->applyFilters($query, $filters);

        return $query->orderByRaw('
            CASE
                WHEN title LIKE ? THEN ' . ($weights['title'] ?? 3) . '
                WHEN content LIKE ? THEN ' . ($weights['content'] ?? 2) . '
                WHEN excerpt LIKE ? THEN ' . ($weights['excerpt'] ?? 1) . '
                ELSE 0
            END DESC, created_at DESC
        ', ["%{$term}%", "%{$term}%", "%{$term}%"])
        ->paginate($perPage);
    }

    /**
     * 포스트 생성
     */
    public function create(array $data): Post
    {
        $post = Post::create($data);

        // 태그 동기화
        if (isset($data['tags'])) {
            $post->tags()->sync($data['tags']);
        }

        // 캐시 무효화
        $this->invalidateCache(['posts']);

        return $post->load($this->defaultEagerLoad);
    }

    /**
     * 포스트 업데이트
     */
    public function update(Post $post, array $data): Post
    {
        $post->update($data);

        // 태그 동기화
        if (isset($data['tags'])) {
            $post->tags()->sync($data['tags']);
        } elseif (array_key_exists('tags', $data)) {
            $post->tags()->detach();
        }

        // 캐시 무효화
        $this->invalidateCache(['posts'], $post->id);

        return $post->refresh()->load($this->defaultEagerLoad);
    }

    /**
     * 포스트 삭제
     */
    public function delete(Post $post): bool
    {
        $postId = $post->id;
        $result = $post->delete();

        if ($result) {
            // 캐시 무효화
            $this->invalidateCache(['posts'], $postId);
        }

        return $result;
    }

    /**
     * 조회수 증가
     */
    public function incrementViews(Post $post): void
    {
        $post->increment('views_count');

        // 인기 포스트 캐시 무효화
        if ($this->cacheEnabled) {
            $this->invalidateCache(['popular_posts']);
        }
    }

    /**
     * 필터 적용
     */
    protected function applyFilters(Builder $query, array $filters): Builder
    {
        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['search'])) {
            $searchTerm = $filters['search'];
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('content', 'like', "%{$searchTerm}%");
            });
        }

        if (isset($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query;
    }

    /**
     * 관리자 필터 적용
     */
    protected function applyAdminFilters(Builder $query, array $filters): Builder
    {
        $query = $this->applyFilters($query, $filters);

        if (isset($filters['author_id'])) {
            $query->where('author_id', $filters['author_id']);
        }

        return $query;
    }

    /**
     * 캐시 무효화
     */
    protected function invalidateCache(array $types, int $postId = null): void
    {
        if (!$this->cacheEnabled) {
            return;
        }

        foreach ($types as $type) {
            switch ($type) {
                case 'posts':
                    if ($postId) {
                        Cache::forget("{$this->cachePrefix}.posts.{$postId}");
                    }
                    break;

                case 'popular_posts':
                    $limit = $this->config->get('ahhob.posts.popular_posts_limit', 5);
                    Cache::forget("{$this->cachePrefix}.posts.popular.{$limit}");
                    break;

                case 'related_posts':
                    if ($postId) {
                        $limit = $this->config->get('ahhob.posts.related_posts_limit', 3);
                        Cache::forget("{$this->cachePrefix}.posts.related.{$postId}.{$limit}");
                    }
                    break;
            }
        }
    }

    /**
     * 통계 정보 조회
     */
    public function getStatistics(): array
    {
        if ($this->cacheEnabled) {
            $cacheKey = "{$this->cachePrefix}.posts.statistics";
            $cacheTtl = $this->cacheTtl['posts'] ?? 3600;

            return Cache::remember($cacheKey, $cacheTtl, function () {
                return $this->calculateStatistics();
            });
        }

        return $this->calculateStatistics();
    }

    /**
     * 실제 통계 계산
     */
    protected function calculateStatistics(): array
    {
        return [
            'total_posts' => Post::count(),
            'published_posts' => Post::published()->count(),
            'draft_posts' => Post::where('status', 'draft')->count(),
            'total_views' => Post::sum('views_count'),
            'most_viewed_post' => Post::orderBy('views_count', 'desc')->first(['id', 'title', 'views_count']),
            'recent_posts' => Post::latest()->limit(5)->get(['id', 'title', 'created_at']),
        ];
    }
}