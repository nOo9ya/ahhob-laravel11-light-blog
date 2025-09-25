<?php

namespace App\Http\Controllers\Ahhob;

use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;
use App\Models\Ahhob\Theme;
use App\Services\Ahhob\SearchHighlightService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

/**
 * 검색 컨트롤러
 *
 * 블로그 포스트, 카테고리, 태그에 대한 통합 검색 기능을 제공합니다.
 *
 * @package App\Http\Controllers\Ahhob
 */
class SearchController extends AhhobController
{
    /**
     * 검색어 하이라이팅 서비스 가져오기
     */
    private function getHighlightService(): SearchHighlightService
    {
        return new SearchHighlightService();
    }
    /**
     * 검색 결과 페이지
     */
    public function index(Request $request): View
    {
        $query = $request->get('q', '');
        $type = $request->get('type', 'all'); // all, posts, categories, tags
        $perPage = 12;

        $results = [
            'posts' => collect(),
            'categories' => collect(),
            'tags' => collect(),
            'total' => 0
        ];

        if (!empty($query)) {
            // 포스트 검색
            if (in_array($type, ['all', 'posts'])) {
                $posts = Post::published()
                    ->where(function($q) use ($query) {
                        $q->where('title', 'like', '%' . $query . '%')
                          ->orWhere('excerpt', 'like', '%' . $query . '%')
                          ->orWhere('content', 'like', '%' . $query . '%')
                          ->orWhere('meta_description', 'like', '%' . $query . '%');
                    })
                    ->with(['category', 'tags'])
                    ->orderBy('created_at', 'desc');

                $postsData = $type === 'posts'
                    ? $posts->paginate($perPage)
                    : $posts->limit(5)->get();

                // 검색어 하이라이팅 적용
                if (!empty($query)) {
                    $highlightService = $this->getHighlightService();
                    foreach ($postsData as $post) {
                        $post->highlighted_title = $highlightService->highlightTitle($post->title, $query);
                        $post->highlighted_excerpt = $highlightService->generateSummary(
                            $post->excerpt ?: $post->content,
                            $query,
                            200
                        );
                    }
                }

                $results['posts'] = $postsData;
            }

            // 카테고리 검색
            if (in_array($type, ['all', 'categories'])) {
                $categories = Category::where(function($q) use ($query) {
                        $q->where('name', 'like', '%' . $query . '%')
                          ->orWhere('description', 'like', '%' . $query . '%');
                    })
                    ->withCount('posts')
                    ->orderBy('name');

                $categoriesData = $type === 'categories'
                    ? $categories->paginate($perPage)
                    : $categories->limit(5)->get();

                // 검색어 하이라이팅 적용
                if (!empty($query)) {
                    $highlightService = $this->getHighlightService();
                    foreach ($categoriesData as $category) {
                        $category->highlighted_name = $highlightService->highlightTitle($category->name, $query);
                        if ($category->description) {
                            $category->highlighted_description = $highlightService->generateSummary(
                                $category->description,
                                $query,
                                150
                            );
                        }
                    }
                }

                $results['categories'] = $categoriesData;
            }

            // 태그 검색
            if (in_array($type, ['all', 'tags'])) {
                $tags = Tag::where('name', 'like', '%' . $query . '%')
                    ->withCount('posts')
                    ->orderBy('name');

                $tagsData = $type === 'tags'
                    ? $tags->paginate($perPage)
                    : $tags->limit(5)->get();

                // 검색어 하이라이팅 적용
                if (!empty($query)) {
                    $highlightService = $this->getHighlightService();
                    foreach ($tagsData as $tag) {
                        $tag->highlighted_name = $highlightService->highlightTitle($tag->name, $query);
                    }
                }

                $results['tags'] = $tagsData;
            }

            // 전체 결과 수 계산
            if ($type === 'all') {
                $results['total'] = $results['posts']->count() +
                                  $results['categories']->count() +
                                  $results['tags']->count();
            } else {
                $results['total'] = $results[$type]->total() ?? $results[$type]->count();
            }
        }

        // 활성 테마 조회
        $activeTheme = Theme::getActiveTheme();
        if (!$activeTheme) {
            abort(500, "활성 테마를 찾을 수 없습니다.");
        }

        return view('blog.themes.' . $activeTheme->slug . '.search', [
            'query' => $query,
            'type' => $type,
            'results' => $results,
            'activeTheme' => $activeTheme
        ]);
    }

    /**
     * AJAX 자동완성 검색
     */
    public function autocomplete(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        $limit = min($request->get('limit', 10), 20);

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $suggestions = [];

        // 포스트 제목에서 검색
        $posts = Post::published()
            ->where('title', 'like', '%' . $query . '%')
            ->select('id', 'title', 'slug')
            ->limit($limit)
            ->get()
            ->map(function($post) {
                return [
                    'type' => 'post',
                    'id' => $post->id,
                    'title' => $post->title,
                    'url' => route('blog.post', $post->slug),
                    'icon' => '📝'
                ];
            });

        $suggestions = array_merge($suggestions, $posts->toArray());

        // 카테고리에서 검색
        if (count($suggestions) < $limit) {
            $categories = Category::where('name', 'like', '%' . $query . '%')
                ->select('id', 'name', 'slug')
                ->limit($limit - count($suggestions))
                ->get()
                ->map(function($category) {
                    return [
                        'type' => 'category',
                        'id' => $category->id,
                        'title' => $category->name,
                        'url' => route('blog.category', $category->slug),
                        'icon' => '📁'
                    ];
                });

            $suggestions = array_merge($suggestions, $categories->toArray());
        }

        // 태그에서 검색
        if (count($suggestions) < $limit) {
            $tags = Tag::where('name', 'like', '%' . $query . '%')
                ->select('id', 'name', 'slug')
                ->limit($limit - count($suggestions))
                ->get()
                ->map(function($tag) {
                    return [
                        'type' => 'tag',
                        'id' => $tag->id,
                        'title' => $tag->name,
                        'url' => route('blog.tag', $tag->slug),
                        'icon' => '🏷️'
                    ];
                });

            $suggestions = array_merge($suggestions, $tags->toArray());
        }

        return response()->json($suggestions);
    }

    /**
     * 인기 검색어 조회
     */
    public function popularQueries(): JsonResponse
    {
        // 실제 구현에서는 검색 로그 테이블을 만들어서 관리
        // 임시로 하드코딩된 인기 검색어 반환
        $popularQueries = [
            'Laravel',
            'PHP',
            'JavaScript',
            'Vue.js',
            'React',
            'Docker',
            'MySQL',
            'Tailwind CSS'
        ];

        return response()->json($popularQueries);
    }

    /**
     * 검색 제안 (Search Suggestions)
     */
    public function suggestions(Request $request): JsonResponse
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        // 비슷한 검색어 제안 (단순 구현)
        $suggestions = [];

        // 포스트 제목에서 관련 키워드 추출
        $posts = Post::published()
            ->where('title', 'like', '%' . $query . '%')
            ->pluck('title')
            ->map(function($title) use ($query) {
                // 검색어가 포함된 단어들 추출
                $words = str_word_count(strtolower($title), 1);
                return array_filter($words, function($word) use ($query) {
                    return strlen($word) > 3 && stripos($word, $query) !== false;
                });
            })
            ->flatten()
            ->unique()
            ->take(10)
            ->values();

        return response()->json($posts);
    }
}