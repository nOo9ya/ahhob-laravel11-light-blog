<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Http\Controllers\Ahhob\AhhobController;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;
use Illuminate\Http\Request;
use App\Http\Requests\Ahhob\StorePostRequest;
use App\Http\Requests\Ahhob\UpdatePostRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use App\Services\Ahhob\PostService;

/**
 * 관리자 포스트 관리 컨트롤러
 *
 * 블로그 포스트의 생성, 수정, 삭제, 조회 기능을 담당합니다.
 * 포스트 상태 변경, 벌크 작업, 미리보기 등의 기능을 제공합니다.
 *
 * @package App\Http\Controllers\Ahhob\Admin
 */
class PostController extends AhhobController
{
    protected PostService $postService;

    /**
     * 포스트 서비스 초기화
     */
    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    /**
     * 포스트 목록을 표시합니다.
     */
    public function index(Request $request): View
    {
        // 검색 및 필터 조건 추출
        $filters = $this->extractFilters($request);

        // PostService를 통한 관리자 포스트 목록 조회
        $posts = $this->postService->getAdminPostList($filters);
        $categories = Category::active()->ordered()->get();

        return view("admin.posts.index", compact("posts", "categories"));
    }

    /**
     * 새 포스트 작성 폼을 표시합니다.
     */
    public function create(): View
    {
        $categories = Category::active()->ordered()->get();
        $tags = Tag::alphabetical()->get();

        return view("admin.posts.create", compact("categories", "tags"));
    }

    /**
     * 새 포스트를 저장합니다.
     */
    public function store(StorePostRequest $request): RedirectResponse
    {
        try {
            // 검증된 폼 데이터 추출
            $data = $request->validated();
            $featuredImage = $request->hasFile('featured_image') ? $request->file('featured_image') : null;

            // PostService를 통한 새 포스트 생성
            $post = $this->postService->createPost($data, $featuredImage);

            return redirect()->route("admin.posts.index")
                ->with("success", "포스트가 성공적으로 생성되었습니다.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with("error", "포스트 생성 중 오류가 발생했습니다: " . $e->getMessage());
        }
    }

    /**
     * 포스트 상세 정보를 표시합니다.
     */
    public function show(Post $post): View
    {
        // PostService를 통한 관리자용 포스트 상세 조회 (조회수 증가 안함)
        $detailedPost = $this->postService->viewPost($post->id, false);

        return view("admin.posts.show", compact("detailedPost"));
    }

    /**
     * 포스트 수정 폼을 표시합니다.
     */
    public function edit(Post $post): View
    {
        $categories = Category::active()->ordered()->get();
        $tags = Tag::alphabetical()->get();
        $selectedTags = $post->tags->pluck("id")->toArray();

        return view("admin.posts.edit", compact("post", "categories", "tags", "selectedTags"));
    }

    /**
     * 포스트를 업데이트합니다.
     */
    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        try {
            // 검증된 폼 데이터 추출
            $data = $request->validated();
            $featuredImage = $request->hasFile('featured_image') ? $request->file('featured_image') : null;

            // PostService를 통한 포스트 데이터 업데이트
            $updatedPost = $this->postService->updatePost($post, $data, $featuredImage);

            return redirect()->route("admin.posts.index")
                ->with("success", "포스트가 성공적으로 업데이트되었습니다.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with("error", "포스트 업데이트 중 오류가 발생했습니다: " . $e->getMessage());
        }
    }

    /**
     * 포스트를 삭제합니다.
     */
    public function destroy(Post $post): RedirectResponse
    {
        try {
            // PostService를 통한 포스트 삭제 처리
            $this->postService->deletePost($post);

            return redirect()->route("admin.posts.index")
                ->with("success", "포스트가 성공적으로 삭제되었습니다.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with("error", "포스트 삭제 중 오류가 발생했습니다: " . $e->getMessage());
        }
    }

    /**
     * 포스트 상태 변경 (AJAX)
     */
    public function changeStatus(Request $request, Post $post): JsonResponse
    {
        try {
            $request->validate([
                'status' => 'required|in:draft,published,scheduled,private'
            ]);

            $updatedPost = $this->postService->changeStatus($post, $request->status);

            return response()->json([
                'success' => true,
                'message' => '포스트 상태가 변경되었습니다.',
                'status' => $updatedPost->status,
                'published_at' => $updatedPost->published_at?->format('Y-m-d H:i:s'),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '상태 변경 중 오류가 발생했습니다: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * 포스트 복사 (AJAX)
     */
    public function duplicate(Post $post): JsonResponse
    {
        try {
            $duplicatedPost = $this->postService->duplicatePost($post);

            return response()->json([
                'success' => true,
                'message' => '포스트가 복사되었습니다.',
                'post' => [
                    'id' => $duplicatedPost->id,
                    'title' => $duplicatedPost->title,
                    'edit_url' => route('admin.posts.edit', $duplicatedPost),
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '포스트 복사 중 오류가 발생했습니다: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * 벌크 액션 처리
     */
    public function bulkAction(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'action' => 'required|in:delete,publish,draft,private',
                'post_ids' => 'required|array|min:1',
                'post_ids.*' => 'integer|exists:posts,id',
            ]);

            $postIds = $request->post_ids;
            $action = $request->action;
            $count = 0;

            if ($action === 'delete') {
                $count = $this->postService->bulkDelete($postIds);
                $message = "{$count}개의 포스트가 삭제되었습니다.";
            } else {
                $count = $this->postService->bulkChangeStatus($postIds, $action);
                $message = "{$count}개의 포스트 상태가 변경되었습니다.";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'count' => $count,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '벌크 액션 처리 중 오류가 발생했습니다: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * 마크다운 미리보기 (AJAX)
     */
    public function markdownPreview(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'content' => 'required|string',
            ]);

            $preview = $this->postService->getMarkdownPreview($request->content);

            return response()->json([
                'success' => true,
                'html' => $preview['html'],
                'excerpt' => $preview['excerpt'],
                'statistics' => $preview['statistics'],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '미리보기 생성 중 오류가 발생했습니다: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * 슬러그 미리보기 (AJAX)
     */
    public function slugPreview(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
            ]);

            $preview = $this->postService->getSlugPreview($request->title);

            return response()->json([
                'success' => true,
                'base_slug' => $preview['base_slug'],
                'is_available' => $preview['is_available'],
                'suggested_slug' => $preview['suggested_slug'],
                'is_valid' => $preview['is_valid'],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '슬러그 미리보기 생성 중 오류가 발생했습니다: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * 포스트 통계 (AJAX)
     */
    public function statistics(): JsonResponse
    {
        try {
            $statistics = $this->postService->getStatistics();

            return response()->json([
                'success' => true,
                'statistics' => $statistics,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '통계 조회 중 오류가 발생했습니다: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * 검색 및 필터 조건 추출
     *
     * @param Request $request 요청 데이터
     * @return array 필터 조건 배열
     */
    protected function extractFilters(Request $request): array
    {
        return [
            'search' => $request->get('search'),
            'category_id' => $request->get('category_id'),
            'status' => $request->get('status'),
            'author_id' => $request->get('author_id'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
        ];
    }
}
