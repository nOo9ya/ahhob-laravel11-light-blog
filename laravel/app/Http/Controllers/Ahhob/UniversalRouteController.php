<?php

namespace App\Http\Controllers\Ahhob;

use App\Models\Ahhob\Page;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Theme;
use Illuminate\View\View;
use Illuminate\Http\Response;

class UniversalRouteController extends AhhobController
{
    /**
     * 통합 슬러그 해석 - Page 또는 Category로 라우팅
     */
    public function resolve(string $slug): View|Response
    {
        // 먼저 게시된 페이지에서 검색
        $page = Page::where('slug', $slug)
                   ->published()
                   ->first();

        if ($page) {
            return $this->renderPage($page);
        }

        // 페이지가 없으면 카테고리에서 검색
        $category = Category::where('slug', $slug)->first();

        if ($category) {
            return $this->renderCategory($category);
        }

        // 둘 다 없으면 404
        abort(404, '요청하신 페이지를 찾을 수 없습니다.');
    }

    /**
     * 페이지 렌더링
     */
    protected function renderPage(Page $page): View
    {
        // 활성 테마 조회
        $activeTheme = Theme::getActiveTheme();
        if (!$activeTheme) {
            abort(500, '활성 테마를 찾을 수 없습니다.');
        }

        // 템플릿별 뷰 경로 결정
        $templateView = $this->getPageTemplateViewPath($activeTheme, $page->template);

        // SEO 메타데이터 설정
        $seoData = $this->preparePageSeoData($page);

        // 뷰 데이터 준비
        $viewData = [
            'page' => $page,
            'seoData' => $seoData,
            'activeTheme' => $activeTheme,
        ];

        // 템플릿별 추가 데이터 로드
        $additionalData = $this->getAdditionalTemplateData($page->template);
        $viewData = array_merge($viewData, $additionalData);

        return view($templateView, $viewData);
    }

    /**
     * 카테고리 렌더링 (블로그 포스트 목록)
     */
    protected function renderCategory(Category $category): View
    {
        // 활성 테마 조회
        $activeTheme = Theme::getActiveTheme();
        if (!$activeTheme) {
            abort(500, '활성 테마를 찾을 수 없습니다.');
        }

        // 카테고리별 포스트 조회 (페이지네이션)
        $posts = $category->posts()
                         ->published()
                         ->with(['author', 'tags'])
                         ->latest('published_at')
                         ->paginate(12);

        // SEO 메타데이터 설정
        $seoData = $this->prepareCategorySeoData($category);

        // 카테고리 뷰 경로
        $viewPath = "blog.themes.{$activeTheme->name}.category";
        if (!view()->exists($viewPath)) {
            $viewPath = "blog.themes.default.category";
        }

        return view($viewPath, [
            'category' => $category,
            'posts' => $posts,
            'seoData' => $seoData,
            'activeTheme' => $activeTheme,
        ]);
    }

    /**
     * 페이지 템플릿 뷰 경로 반환
     */
    protected function getPageTemplateViewPath($activeTheme, string $template): string
    {
        $themePath = "blog.themes.{$activeTheme->name}.pages";

        // 템플릿별 전용 뷰가 있는지 확인
        $templateSpecificView = "{$themePath}.{$template}";
        if (view()->exists($templateSpecificView)) {
            return $templateSpecificView;
        }

        // 기본 페이지 뷰 사용
        $defaultView = "{$themePath}.default";
        if (view()->exists($defaultView)) {
            return $defaultView;
        }

        // 최후의 대안 (기본 테마의 기본 페이지)
        return "blog.themes.default.pages.default";
    }

    /**
     * 페이지 SEO 메타데이터 준비
     */
    protected function preparePageSeoData(Page $page): array
    {
        return [
            'title' => $page->meta_title ?: $page->title,
            'description' => $page->excerpt,
            'url' => request()->url(),
            'type' => 'article',
            'image' => $this->getPageImage($page),
            'published_time' => $page->created_at?->toISOString(),
            'modified_time' => $page->updated_at?->toISOString(),
            'author' => config('app.name'),
        ];
    }

    /**
     * 카테고리 SEO 메타데이터 준비
     */
    protected function prepareCategorySeoData(Category $category): array
    {
        return [
            'title' => $category->meta_title ?: $category->name,
            'description' => $category->description ?: "{$category->name} 카테고리의 포스트 목록",
            'url' => request()->url(),
            'type' => 'website',
            'image' => null,
            'published_time' => null,
            'modified_time' => null,
            'author' => config('app.name'),
        ];
    }

    /**
     * 페이지 대표 이미지 조회
     */
    protected function getPageImage(Page $page): ?string
    {
        // 콘텐츠에서 첫 번째 이미지 추출
        if ($page->content_html && preg_match('/<img[^>]+src="([^"]+)"/', $page->content_html, $matches)) {
            return $matches[1];
        }

        // 기본 이미지 반환
        return asset('images/default-page.jpg');
    }

    /**
     * 템플릿별 추가 데이터 로드
     */
    protected function getAdditionalTemplateData(string $template): array
    {
        switch ($template) {
            case 'contact':
                return $this->getContactPageData();

            case 'about':
                return $this->getAboutPageData();

            case 'privacy':
            case 'terms':
                return $this->getLegalPageData();

            default:
                return [];
        }
    }

    /**
     * 연락처 페이지 추가 데이터
     */
    protected function getContactPageData(): array
    {
        return [
            'contact_info' => [
                'email' => config('mail.from.address'),
                'phone' => config('app.contact_phone', ''),
                'address' => config('app.contact_address', ''),
                'business_hours' => config('app.business_hours', ''),
            ],
            'social_links' => [
                'facebook' => config('app.social.facebook', ''),
                'twitter' => config('app.social.twitter', ''),
                'instagram' => config('app.social.instagram', ''),
                'linkedin' => config('app.social.linkedin', ''),
            ],
        ];
    }

    /**
     * 소개 페이지 추가 데이터
     */
    protected function getAboutPageData(): array
    {
        return [
            'team_members' => $this->getTeamMembers(),
            'company_stats' => $this->getCompanyStats(),
        ];
    }

    /**
     * 법적 페이지 추가 데이터
     */
    protected function getLegalPageData(): array
    {
        return [
            'last_updated' => now()->format('Y년 m월 d일'),
            'company_name' => config('app.company_name', config('app.name')),
            'contact_email' => config('mail.from.address'),
        ];
    }

    /**
     * 팀 멤버 정보 (설정 파일에서 로드)
     */
    protected function getTeamMembers(): array
    {
        return config('app.team_members', []);
    }

    /**
     * 회사 통계 정보
     */
    protected function getCompanyStats(): array
    {
        return [
            'established_year' => config('app.established_year', date('Y')),
            'total_posts' => \App\Models\Ahhob\Post::published()->count(),
            'total_pages' => Page::published()->count(),
            'total_categories' => Category::count(),
        ];
    }
}