<?php

/**
 * Web Routes
 * 웹 라우트 정의
 *
 * 블로그 공개 페이지, 검색, 정적 페이지 등의 라우트를 정의합니다.
 * UniversalRouteController를 통한 통합 URL 시스템을 지원합니다.
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Ahhob\BlogController;
use App\Http\Controllers\Ahhob\SearchController;
use App\Http\Controllers\Ahhob\PageController;
use App\Http\Controllers\Ahhob\UniversalRouteController;

// 블로그 공개 라우트
Route::get("/", [BlogController::class, "index"])->name("blog.home");
Route::get("/posts", [BlogController::class, "posts"])->name("blog.posts");
Route::get("/posts/{slug}", [BlogController::class, "show"])->name("blog.post");
Route::get("/categories", [BlogController::class, "categories"])->name("blog.categories");
// 카테고리는 /{slug} 통합 라우트에서 처리됨
Route::get("/tags/{slug}", [BlogController::class, "tag"])->name("blog.tag");
Route::get("/about", [BlogController::class, "about"])->name("blog.about");

// 정적 페이지 라우트 (관리 목적)
Route::get("/pages", [PageController::class, "index"])->name("page.index");
Route::get("/pages/api/search", [PageController::class, "search"])->name("page.search");
Route::get("/pages/api/featured", [PageController::class, "featured"])->name("page.featured");

// 검색 라우트 (SearchController 사용)
Route::get("/search", [SearchController::class, "index"])->name("blog.search");
Route::get("/search/autocomplete", [SearchController::class, "autocomplete"])->name("blog.search.autocomplete");
Route::get("/search/popular", [SearchController::class, "popularQueries"])->name("blog.search.popular");
Route::get("/search/suggestions", [SearchController::class, "suggestions"])->name("blog.search.suggestions");

// 조회수 증가 (AJAX)
Route::post("/posts/{id}/view", [BlogController::class, "incrementView"])->name("blog.posts.view");

// SEO 및 피드는 ahhob.php에서 처리됨 (RssController, SitemapController)

// TOC 테스트용 임시 라우트
Route::get("/test-toc", function() {
    return view("test-toc");
})->name("test.toc");

// Ahhob 블로그 전용 라우트 포함
require __DIR__."/ahhob.php";

// 통합 URL 라우트 - Categories와 Pages 모두 처리 (맨 마지막에 배치)
Route::get("/{slug}", [UniversalRouteController::class, "resolve"])
     ->name("universal.url")
     ->where('slug', '[a-z0-9\-]+');