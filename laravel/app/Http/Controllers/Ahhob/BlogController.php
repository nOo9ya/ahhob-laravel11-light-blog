<?php

namespace App\Http\Controllers\Ahhob;

use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;
use App\Models\Ahhob\Theme;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Ahhob 블로그 공개 화면 컨트롤러
 */
class BlogController extends AhhobController
{
    public function index(Request $request): View
    {
        // 활성 테마 조회
        $activeTheme = Theme::getActiveTheme();
        if (!$activeTheme) {
            abort(500, "활성 테마를 찾을 수 없습니다.");
        }

        // 테마 설정 조회
        $themeSettings = $activeTheme->settings ?? [];

        // 블로그 데이터 조회 (테마 설정 기반)
        $postsPerPage = $activeTheme->getSetting("blog.posts_per_page", 12);
        
        // 최근 포스트 조회
        $recentPosts = Post::published()
            ->with(["author", "category", "tags"])
            ->recent(5)
            ->get();

        // 추천 포스트 조회
        $featuredPosts = Post::published()
            ->featured()
            ->with(["author", "category", "tags"])
            ->recent(3)
            ->get();

        // 카테고리 조회 (포스트 수 포함)
        $categories = Category::with(["publishedPosts" => function ($query) {
                $query->select("id", "category_id");
            }])
            ->get()
            ->map(function ($category) {
                $category->published_posts_count = $category->publishedPosts->count();
                return $category;
            });

        // SEO 데이터
        $seoData = [
            "title" => $activeTheme->getSetting("seo.meta_title_suffix", " - Ahhob Blog"),
            "description" => "Ahhob 블로그에서 최신 개발 기술과 정보를 확인하세요.",
            "og_title" => config("app.name") . $activeTheme->getSetting("seo.meta_title_suffix", ""),
            "og_description" => "Ahhob 블로그에서 최신 개발 기술과 정보를 확인하세요.",
        ];

        // 테마별 뷰 렌더링
        return view($activeTheme->getViewPath("home"), compact(
            "recentPosts", "featuredPosts", "categories", "themeSettings", "seoData"
        ));
    }

    public function posts(Request $request): View
    {
        return response("Posts page working!");
    }

    public function show(string $slug): View
    {
        return response("Post: " . $slug);
    }

    public function category(string $slug): View
    {
        return response("Category: " . $slug);
    }

    public function about(): View
    {
        return response("About page working!");
    }
}
