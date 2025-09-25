<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Http\Controllers\Ahhob\AhhobController;
use App\Http\Requests\Ahhob\StorePageRequest;
use App\Http\Requests\Ahhob\UpdatePageRequest;
use App\Models\Ahhob\Page;
use App\Services\Ahhob\PageService;
use App\Services\Ahhob\SecurityLogService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PageController extends AhhobController
{
    protected PageService $pageService;
    protected SecurityLogService $securityLogService;

    public function __construct(PageService $pageService, SecurityLogService $securityLogService)
    {
        parent::__construct();
        $this->pageService = $pageService;
        $this->securityLogService = $securityLogService;
    }

    /**
     * 페이지 목록 표시
     */
    public function index(Request $request): View
    {
        // 검색 및 필터링 파라미터
        $search = $request->get('search');
        $status = $request->get('status');
        $template = $request->get('template');
        $perPage = $request->get('per_page', 15);

        // 페이지 조회 쿼리 빌드
        $query = Page::query();

        // 검색 조건 적용
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        // 상태 필터
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        // 템플릿 필터
        if ($template && $template !== 'all') {
            $query->where('template', $template);
        }

        // 정렬 (정렬 순서 + 생성일 역순)
        $pages = $query->orderBy('sort_order')
                      ->orderByDesc('created_at')
                      ->paginate($perPage)
                      ->withQueryString();

        // 통계 정보
        $stats = $this->pageService->getPageStats();

        return view('admin.pages.index', compact('pages', 'stats', 'search', 'status', 'template'));
    }

    /**
     * 페이지 생성 폼 표시
     */
    public function create(): View
    {
        $availableTemplates = Page::getAvailableTemplates();
        $availableStatuses = Page::getAvailableStatuses();

        return view('admin.pages.create', compact('availableTemplates', 'availableStatuses'));
    }

    /**
     * 새 페이지 저장
     */
    public function store(StorePageRequest $request): RedirectResponse
    {
        try {
            // 페이지 생성
            $page = $this->pageService->createPage($request->validated());

            // 보안 로그 기록
            $this->securityLogService->logActivity(
                'page_created',
                'Page created: ' . $page->title,
                auth()->id(),
                request()->ip(),
                ['page_id' => $page->id, 'title' => $page->title]
            );

            return redirect()
                ->route('admin.pages.show', $page)
                ->with('success', '페이지가 성공적으로 생성되었습니다.');

        } catch (\Exception $e) {
            // 오류 로그 기록
            \Log::error('페이지 생성 실패: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'request_data' => $request->validated(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', '페이지 생성 중 오류가 발생했습니다: ' . $e->getMessage());
        }
    }

    /**
     * 페이지 상세 보기
     */
    public function show(Page $page): View
    {
        return view('admin.pages.show', compact('page'));
    }

    /**
     * 페이지 수정 폼 표시
     */
    public function edit(Page $page): View
    {
        $availableTemplates = Page::getAvailableTemplates();
        $availableStatuses = Page::getAvailableStatuses();

        return view('admin.pages.edit', compact('page', 'availableTemplates', 'availableStatuses'));
    }

    /**
     * 페이지 업데이트
     */
    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        try {
            // 변경 전 데이터 저장
            $originalData = $page->toArray();

            // 페이지 업데이트
            $updatedPage = $this->pageService->updatePage($page, $request->validated());

            // 보안 로그 기록
            $this->securityLogService->logActivity(
                'page_updated',
                'Page updated: ' . $updatedPage->title,
                auth()->id(),
                request()->ip(),
                [
                    'page_id' => $updatedPage->id,
                    'title' => $updatedPage->title,
                    'changes' => $this->getChangedFields($originalData, $updatedPage->toArray())
                ]
            );

            return redirect()
                ->route('admin.pages.show', $updatedPage)
                ->with('success', '페이지가 성공적으로 업데이트되었습니다.');

        } catch (\Exception $e) {
            // 오류 로그 기록
            \Log::error('페이지 업데이트 실패: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'page_id' => $page->id,
                'request_data' => $request->validated(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', '페이지 업데이트 중 오류가 발생했습니다: ' . $e->getMessage());
        }
    }

    /**
     * 페이지 삭제
     */
    public function destroy(Page $page): RedirectResponse
    {
        try {
            $pageTitle = $page->title;
            $pageId = $page->id;

            // 페이지 삭제
            $page->delete();

            // 보안 로그 기록
            $this->securityLogService->logActivity(
                'page_deleted',
                'Page deleted: ' . $pageTitle,
                auth()->id(),
                request()->ip(),
                ['page_id' => $pageId, 'title' => $pageTitle]
            );

            return redirect()
                ->route('admin.pages.index')
                ->with('success', '페이지가 성공적으로 삭제되었습니다.');

        } catch (\Exception $e) {
            // 오류 로그 기록
            \Log::error('페이지 삭제 실패: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'page_id' => $page->id,
            ]);

            return redirect()
                ->back()
                ->with('error', '페이지 삭제 중 오류가 발생했습니다: ' . $e->getMessage());
        }
    }

    /**
     * 페이지 상태 변경 (AJAX)
     */
    public function toggleStatus(Request $request, Page $page): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:draft,published,archived'
        ]);

        try {
            $oldStatus = $page->status;
            $newStatus = $request->status;

            // 상태 변경
            $updatedPage = $this->pageService->changePageStatus($page, $newStatus);

            // 보안 로그 기록
            $this->securityLogService->logActivity(
                'page_status_changed',
                'Page status changed: ' . $updatedPage->title . ' (' . $oldStatus . ' → ' . $newStatus . ')',
                auth()->id(),
                request()->ip(),
                [
                    'page_id' => $updatedPage->id,
                    'title' => $updatedPage->title,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus
                ]
            );

            return response()->json([
                'success' => true,
                'message' => '페이지 상태가 변경되었습니다.',
                'status' => $updatedPage->status,
                'status_display' => $updatedPage->status_display_name,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '상태 변경 중 오류가 발생했습니다: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 페이지 정렬 순서 업데이트 (AJAX)
     */
    public function updateOrder(Request $request): JsonResponse
    {
        $request->validate([
            'page_ids' => 'required|array',
            'page_ids.*' => 'required|integer|exists:pages,id'
        ]);

        try {
            // 정렬 순서 업데이트
            $this->pageService->updatePageOrder($request->page_ids);

            // 보안 로그 기록
            $this->securityLogService->logActivity(
                'pages_order_updated',
                'Pages order updated',
                auth()->id(),
                request()->ip(),
                ['page_ids' => $request->page_ids]
            );

            return response()->json([
                'success' => true,
                'message' => '페이지 순서가 업데이트되었습니다.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '순서 업데이트 중 오류가 발생했습니다: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 페이지 미리보기 (AJAX)
     */
    public function preview(Page $page): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'preview_url' => $page->url,
                'content_html' => $page->content_html,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '미리보기 생성 중 오류가 발생했습니다: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 벌크 액션 처리 (AJAX)
     */
    public function bulkAction(Request $request): JsonResponse
    {
        $request->validate([
            'action' => 'required|in:delete,publish,draft,archive',
            'page_ids' => 'required|array',
            'page_ids.*' => 'required|integer|exists:pages,id'
        ]);

        try {
            $pageIds = $request->page_ids;
            $action = $request->action;
            $processedCount = 0;

            foreach ($pageIds as $pageId) {
                $page = Page::find($pageId);
                if (!$page) continue;

                switch ($action) {
                    case 'delete':
                        $page->delete();
                        break;
                    case 'publish':
                    case 'draft':
                    case 'archive':
                        $status = $action === 'archive' ? 'archived' : $action . 'ed';
                        $this->pageService->changePageStatus($page, $status);
                        break;
                }

                $processedCount++;
            }

            // 보안 로그 기록
            $this->securityLogService->logActivity(
                'pages_bulk_action',
                'Bulk action performed: ' . $action . ' on ' . $processedCount . ' pages',
                auth()->id(),
                request()->ip(),
                ['action' => $action, 'page_ids' => $pageIds, 'processed_count' => $processedCount]
            );

            return response()->json([
                'success' => true,
                'message' => "{$processedCount}개의 페이지에 대해 '{$action}' 작업이 완료되었습니다.",
                'processed_count' => $processedCount,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '벌크 작업 중 오류가 발생했습니다: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 변경된 필드 감지 (보안 로그용)
     */
    private function getChangedFields(array $original, array $updated): array
    {
        $changes = [];
        $trackableFields = ['title', 'slug', 'content', 'template', 'status', 'meta_title', 'meta_description', 'sort_order', 'is_featured'];

        foreach ($trackableFields as $field) {
            if (isset($original[$field]) && isset($updated[$field]) && $original[$field] !== $updated[$field]) {
                $changes[$field] = [
                    'from' => $original[$field],
                    'to' => $updated[$field]
                ];
            }
        }

        return $changes;
    }
}