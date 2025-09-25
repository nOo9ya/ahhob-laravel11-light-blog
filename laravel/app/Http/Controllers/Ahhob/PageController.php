<?php

namespace App\Http\Controllers\Ahhob;

use App\Services\Ahhob\PageService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends AhhobController
{
    protected PageService $pageService;

    public function __construct(PageService $pageService)
    {
        parent::__construct();
        $this->pageService = $pageService;
    }

    // NOTE: 페이지 표시는 UniversalRouteController에서 담당함 (/{slug} 통합 라우트)

    // NOTE: 위의 메서드들은 UniversalRouteController로 이관됨

    /**
     * 페이지 목록 (네비게이션용)
     */
    public function index(Request $request): View
    {
        $pages = $this->pageService->getPublishedPages(20);

        // 활성 테마 조회
        $activeTheme = Theme::getActiveTheme();
        if (!$activeTheme) {
            abort(500, '활성 테마를 찾을 수 없습니다.');
        }

        $viewPath = "blog.themes.{$activeTheme->name}.pages.index";
        if (!view()->exists($viewPath)) {
            $viewPath = "blog.themes.default.pages.index";
        }

        return view($viewPath, compact('pages', 'activeTheme'));
    }

    /**
     * 특별 페이지 목록 (사이드바나 푸터용)
     */
    public function featured(): \Illuminate\Http\JsonResponse
    {
        $featuredPages = $this->pageService->getFeaturedPages();

        return response()->json([
            'pages' => $featuredPages->map(function ($page) {
                return [
                    'title' => $page->title,
                    'url' => $page->url,
                    'template' => $page->template,
                ];
            }),
        ]);
    }

    /**
     * 페이지 검색 (AJAX)
     */
    public function search(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'q' => 'required|string|min:2|max:255',
        ]);

        $keyword = $request->get('q');
        $pages = $this->pageService->searchPages($keyword, true);

        return response()->json([
            'pages' => $pages->map(function ($page) {
                return [
                    'title' => $page->title,
                    'url' => $page->url,
                    'excerpt' => $page->excerpt,
                    'template' => $page->template,
                ];
            }),
            'total' => $pages->count(),
        ]);
    }
}