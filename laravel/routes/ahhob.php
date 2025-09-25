<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Ahhob\Admin\DashboardController;
use App\Http\Controllers\Ahhob\Admin\ThemeController;
use App\Http\Controllers\Ahhob\Admin\PostController;
use App\Http\Controllers\Ahhob\Admin\CategoryController;
use App\Http\Controllers\Ahhob\Admin\TagController;
use App\Http\Controllers\Ahhob\Admin\ProfileController;
use App\Http\Controllers\Ahhob\Auth\AuthController;
use App\Http\Controllers\Ahhob\Auth\SocialAuthController;
use App\Http\Controllers\Ahhob\Auth\TwoFactorController;
use App\Http\Controllers\Ahhob\Auth\TwoFactorChallengeController;
use App\Http\Controllers\Ahhob\Admin\MediaController;
use App\Http\Controllers\Ahhob\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Ahhob\Admin\AnalyticsController;
use App\Http\Controllers\Ahhob\Admin\PageController as AdminPageController;
use App\Http\Controllers\Ahhob\RssController;
use App\Http\Controllers\Ahhob\SitemapController;
use App\Http\Controllers\Ahhob\CommentController;
use App\Http\Controllers\Ahhob\PageController;

/*
|--------------------------------------------------------------------------
| Ahhob Blog Routes
| Ahhob 블로그 라우트
|--------------------------------------------------------------------------
|
| Here are the routes dedicated to the Ahhob blog system.
| 이 파일은 Ahhob 블로그의 전용 라우트를 정의합니다.
| Includes admin interface and public blog routes.
| 관리자 인터페이스와 공개 블로그 라우트가 포함됩니다.
|
*/

// 관리자 인증 라우트 (로그인/로그아웃)
Route::prefix("admin")->name("admin.")->middleware(["web"])->group(function () {
    Route::get("/login", [AuthController::class, "showLoginForm"])->name("login");
    Route::post("/login", [AuthController::class, "login"]);
    Route::post("/logout", [AuthController::class, "logout"])->name("logout");

    // 소셜 로그인 라우트
    Route::get("/auth/{provider}", [SocialAuthController::class, "redirectToProvider"])->name("social.redirect");
    Route::get("/auth/{provider}/callback", [SocialAuthController::class, "handleProviderCallback"])->name("social.callback");

    // 2FA 인증 라우트 (로그인 과정 중)
    Route::get("/two-factor-challenge", [TwoFactorChallengeController::class, "show"])->name("two-factor.challenge");
    Route::post("/two-factor-challenge", [TwoFactorChallengeController::class, "store"]);

    // 이메일 변경 인증 라우트 (인증 없이 접근 가능)
    Route::get("/profile/verify-email/{token}", function($token) {
        return view('admin.profile.verify-email', compact('token'));
    })->name("profile.verify-email");
});

// 관리자 라우트 그룹 (인증 필요)
Route::prefix("admin")->name("admin.")->middleware(["web", "auth"])->group(function () {

    // 대시보드 라우트
    Route::get("/", [DashboardController::class, "index"])->name("dashboard");

    // 프로필 관리 라우트 (ProfileController로 업데이트)
    Route::prefix("profile")->name("profile.")->group(function () {
        Route::get("/", [ProfileController::class, "index"])->name("index");
        Route::put("/", [ProfileController::class, "update"])->name("update");
        Route::post("/change-password", [ProfileController::class, "changePassword"])->name("change-password");
        Route::post("/verify-email", [ProfileController::class, "verifyEmailChange"])->name("verify-email");
        Route::delete("/trusted-devices/{device}", [ProfileController::class, "removeTrustedDevice"])->name("remove-trusted-device");
    });

    // 소셜 계정 연동 해제
    Route::post("/social/unlink", [SocialAuthController::class, "unlinkProvider"])->name("social.unlink");
    
    // 테마 관리 라우트
    Route::prefix("themes")->name("themes.")->group(function () {
        Route::get("/", [ThemeController::class, "index"])->name("index");
        Route::get("/upload", [ThemeController::class, "upload"])->name("upload");
        Route::post("/install", [ThemeController::class, "install"])->name("install");
        Route::get("/download-backup/{file}", [ThemeController::class, "downloadBackup"])->name("download-backup");
        Route::get("/{slug}", [ThemeController::class, "show"])->name("show");
        Route::patch("/{slug}/activate", [ThemeController::class, "activate"])->name("activate");
        Route::get("/{slug}/settings", [ThemeController::class, "settings"])->name("settings");
        Route::put("/{slug}/settings", [ThemeController::class, "updateSettings"])->name("updateSettings");
        Route::get("/{slug}/preview", [ThemeController::class, "preview"])->name("preview");
        Route::get("/{slug}/validate", [ThemeController::class, "validate"])->name("validate");
        Route::post("/{slug}/backup", [ThemeController::class, "backup"])->name("backup");
        Route::post("/{slug}/reset", [ThemeController::class, "resetSettings"])->name("reset");
        Route::delete("/{slug}", [ThemeController::class, "destroy"])->name("destroy");
    });

    // 포스트 관리 라우트
    Route::resource("posts", PostController::class);

    // 카테고리 관리 라우트 
    Route::resource("categories", CategoryController::class);

    // 태그 관리 라우트
    Route::resource("tags", TagController::class);

    // 정적 페이지 관리 라우트
    Route::prefix("pages")->name("pages.")->group(function () {
        Route::get("/", [AdminPageController::class, "index"])->name("index");
        Route::get("/create", [AdminPageController::class, "create"])->name("create");
        Route::post("/", [AdminPageController::class, "store"])->name("store");
        Route::get("/{page}", [AdminPageController::class, "show"])->name("show");
        Route::get("/{page}/edit", [AdminPageController::class, "edit"])->name("edit");
        Route::put("/{page}", [AdminPageController::class, "update"])->name("update");
        Route::delete("/{page}", [AdminPageController::class, "destroy"])->name("destroy");

        // AJAX 라우트
        Route::post("/{page}/toggle-status", [AdminPageController::class, "toggleStatus"])->name("toggle-status");
        Route::post("/update-order", [AdminPageController::class, "updateOrder"])->name("update-order");
        Route::post("/bulk-action", [AdminPageController::class, "bulkAction"])->name("bulk-action");
        Route::get("/{page}/preview", [AdminPageController::class, "preview"])->name("preview");
    });

    // 미디어 관리 라우트
    Route::prefix("media")->name("media.")->group(function () {
        Route::get("/", [MediaController::class, "index"])->name("index");
        Route::post("/upload", [MediaController::class, "upload"])->name("upload");
        Route::post("/upload-multiple", [MediaController::class, "uploadMultiple"])->name("upload.multiple");
        Route::get("/{media}", [MediaController::class, "show"])->name("show");
        Route::put("/{media}", [MediaController::class, "update"])->name("update");
        Route::delete("/{media}", [MediaController::class, "destroy"])->name("destroy");
    });

    // 댓글 관리 라우트
    Route::prefix("comments")->name("comments.")->group(function () {
        Route::get("/", [AdminCommentController::class, "index"])->name("index");
        Route::get("/{comment}", [AdminCommentController::class, "show"])->name("show");
        Route::patch("/{comment}/approve", [AdminCommentController::class, "approve"])->name("approve");
        Route::patch("/{comment}/pending", [AdminCommentController::class, "pending"])->name("pending");
        Route::patch("/{comment}/spam", [AdminCommentController::class, "spam"])->name("spam");
        Route::patch("/{comment}/trash", [AdminCommentController::class, "trash"])->name("trash");
        Route::put("/{comment}", [AdminCommentController::class, "update"])->name("update");
        Route::delete("/{comment}", [AdminCommentController::class, "destroy"])->name("destroy");
        Route::post("/bulk-action", [AdminCommentController::class, "bulkAction"])->name("bulk-action");
        Route::get("/api/stats", [AdminCommentController::class, "stats"])->name("stats");
    });

    // 분석 관리 라우트
    Route::prefix("analytics")->name("analytics.")->group(function () {
        Route::get("/", [AnalyticsController::class, "dashboard"])->name("dashboard");
        Route::get("/realtime-dashboard", [AnalyticsController::class, "realtimeDashboard"])->name("realtime.dashboard");
        Route::get("/posts/{post}", [AnalyticsController::class, "postAnalytics"])->name("post");
        Route::get("/categories/{category}", [AnalyticsController::class, "categoryAnalytics"])->name("category");
        Route::get("/realtime", [AnalyticsController::class, "realTimeStats"])->name("realtime");
        Route::get("/realtime-advanced", [AnalyticsController::class, "advancedRealTimeStats"])->name("realtime.advanced");
        Route::get("/traffic-sources", [AnalyticsController::class, "trafficSources"])->name("traffic-sources");
        Route::get("/devices", [AnalyticsController::class, "deviceAnalytics"])->name("devices");
        Route::get("/time-series", [AnalyticsController::class, "timeSeriesData"])->name("time-series");
    });

    // SEO 관리 라우트
    Route::prefix("seo")->name("seo.")->group(function () {
        Route::get("/", [\App\Http\Controllers\Ahhob\Admin\SeoController::class, "dashboard"])->name("dashboard");
        Route::get("/posts", [\App\Http\Controllers\Ahhob\Admin\SeoController::class, "postsList"])->name("posts.list");
        Route::get("/posts/{postId}/analyze", [\App\Http\Controllers\Ahhob\Admin\SeoController::class, "analyzePost"])->name("posts.analyze");
        Route::get("/posts/{postId}/performance-trends", [\App\Http\Controllers\Ahhob\Admin\SeoController::class, "performanceTrends"])->name("posts.performance-trends");
        Route::get("/posts/{postId}/grade", [\App\Http\Controllers\Ahhob\Admin\SeoController::class, "performanceGrade"])->name("posts.grade");

        // SEO 추천 시스템 라우트
        Route::get("/posts/{postId}/recommendations", [\App\Http\Controllers\Ahhob\Admin\SeoController::class, "recommendationsView"])->name("posts.recommendations");
        Route::get("/posts/{postId}/recommendations/api", [\App\Http\Controllers\Ahhob\Admin\SeoController::class, "getRecommendations"])->name("posts.recommendations.api");
        Route::get("/posts/{postId}/action-plan", [\App\Http\Controllers\Ahhob\Admin\SeoController::class, "actionPlan"])->name("posts.action-plan");
        Route::post("/bulk-recommendations", [\App\Http\Controllers\Ahhob\Admin\SeoController::class, "bulkRecommendations"])->name("bulk-recommendations");

        Route::post("/bulk-analyze", [\App\Http\Controllers\Ahhob\Admin\SeoController::class, "bulkAnalyze"])->name("bulk-analyze");
        Route::post("/advanced-bulk-analyze", [\App\Http\Controllers\Ahhob\Admin\SeoController::class, "advancedBulkAnalyze"])->name("advanced-bulk-analyze");
        Route::post("/generate-sitemap", [\App\Http\Controllers\Ahhob\Admin\SeoController::class, "generateSitemap"])->name("generate-sitemap");
        Route::delete("/clear-cache", [\App\Http\Controllers\Ahhob\Admin\SeoController::class, "clearCache"])->name("clear-cache");
    });
});

// RSS 및 Sitemap 라우트 (공개)
Route::middleware(['web'])->group(function () {
    // RSS 피드 라우트
    Route::get('/rss', [RssController::class, 'rss'])->name('rss');
    Route::get('/atom', [RssController::class, 'atom'])->name('atom');
    Route::get('/categories/{slug}/rss', [RssController::class, 'categoryRss'])->name('category.rss');

    // XML Sitemap 라우트
    Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.index');
    Route::get('/sitemap/pages.xml', [SitemapController::class, 'pages'])->name('sitemap.pages');
    Route::get('/sitemap/posts.xml', [SitemapController::class, 'posts'])->name('sitemap.posts');
    Route::get('/sitemap/categories.xml', [SitemapController::class, 'categories'])->name('sitemap.categories');
    Route::get('/sitemap/tags.xml', [SitemapController::class, 'tags'])->name('sitemap.tags');

    // Robots.txt
    Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

    // 공개 댓글 API
    Route::prefix('api/comments')->name('api.comments.')->group(function () {
        Route::get('/posts/{post}', [CommentController::class, 'getComments'])->name('get');
        Route::post('/posts/{post}', [CommentController::class, 'store'])->name('store');
    });
});

// 언어 관리 라우트 (관리자 전용)
Route::middleware(['web', 'auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/language', [App\Http\Controllers\Ahhob\Admin\LanguageController::class, 'change'])->name('language.change');
    Route::get('/language/current', [App\Http\Controllers\Ahhob\Admin\LanguageController::class, 'current'])->name('language.current');
    Route::get('/language/supported', [App\Http\Controllers\Ahhob\Admin\LanguageController::class, 'supported'])->name('language.supported');

    // 댓글 설정 관리 라우트
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/comments', [App\Http\Controllers\Ahhob\Admin\CommentSettingController::class, 'index'])->name('comments');
        Route::post('/comments', [App\Http\Controllers\Ahhob\Admin\CommentSettingController::class, 'update'])->name('comments.update');
        Route::get('/comments/api', [App\Http\Controllers\Ahhob\Admin\CommentSettingController::class, 'getSettings'])->name('comments.api');
        Route::post('/comments/reset', [App\Http\Controllers\Ahhob\Admin\CommentSettingController::class, 'reset'])->name('comments.reset');
        Route::post('/comments/test', [App\Http\Controllers\Ahhob\Admin\CommentSettingController::class, 'testSettings'])->name('comments.test');
    });
});

// 2FA (Two-Factor Authentication) 라우트
Route::prefix("admin")->name("admin.")->middleware(["web", "auth"])->group(function () {
    // 2FA 관리 라우트
    Route::prefix("two-factor")->name("two-factor.")->group(function () {
        Route::get("/", [\App\Http\Controllers\Ahhob\Auth\TwoFactorController::class, "show"])->name("show");
        Route::post("/enable", [\App\Http\Controllers\Ahhob\Auth\TwoFactorController::class, "enable"])->name("enable");
        Route::post("/confirm", [\App\Http\Controllers\Ahhob\Auth\TwoFactorController::class, "confirm"])->name("confirm");
        Route::post("/disable", [\App\Http\Controllers\Ahhob\Auth\TwoFactorController::class, "disable"])->name("disable");
        Route::post("/recovery-codes/regenerate", [\App\Http\Controllers\Ahhob\Auth\TwoFactorController::class, "regenerateRecoveryCodes"])->name("recovery-codes.regenerate");
    });

    // 신뢰 기기 관리 라우트
    Route::prefix("trusted-devices")->name("trusted-devices.")->group(function () {
        Route::get("/", [\App\Http\Controllers\Ahhob\Admin\TrustedDeviceController::class, "index"])->name("index");
        Route::delete("/{device}", [\App\Http\Controllers\Ahhob\Admin\TrustedDeviceController::class, "destroy"])->name("destroy");
        Route::post("/clear-all", [\App\Http\Controllers\Ahhob\Admin\TrustedDeviceController::class, "clearAll"])->name("clear-all");
    });
});

// 2FA 챌린지 라우트 (인증 전)
Route::prefix("admin")->name("admin.")->middleware(["web"])->group(function () {
    Route::get("/two-factor-challenge", [\App\Http\Controllers\Ahhob\Auth\TwoFactorChallengeController::class, "show"])->name("two-factor.challenge");
    Route::post("/two-factor-challenge", [\App\Http\Controllers\Ahhob\Auth\TwoFactorChallengeController::class, "store"])->name("two-factor.challenge.store");
});

// 보안 로그 모니터링 라우트 (관리자 전용)
Route::middleware(['web', 'auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::prefix('security')->name('security.')->group(function () {
        // 보안 로그 메인 페이지
        Route::get('/logs', [App\Http\Controllers\Ahhob\Admin\SecurityLogController::class, 'index'])->name('logs.index');
        
        // 보안 로그 상세 조회
        Route::get('/logs/{securityLog}', [App\Http\Controllers\Ahhob\Admin\SecurityLogController::class, 'show'])->name('logs.show');
        
        // 실시간 보안 통계 API
        Route::get('/api/stats', [App\Http\Controllers\Ahhob\Admin\SecurityLogController::class, 'getStats'])->name('api.stats');
        
        // 실시간 로그 스트림 API
        Route::get('/api/recent-logs', [App\Http\Controllers\Ahhob\Admin\SecurityLogController::class, 'getRecentLogs'])->name('api.recent-logs');
        
        // IP 주소별 분석 API
        Route::get('/api/analyze-ip', [App\Http\Controllers\Ahhob\Admin\SecurityLogController::class, 'analyzeByIp'])->name('api.analyze-ip');
        
        // 이벤트 타임라인 API
        Route::get('/api/timeline', [App\Http\Controllers\Ahhob\Admin\SecurityLogController::class, 'getTimeline'])->name('api.timeline');
        
        // IP 차단 API (향후 구현)
        Route::post('/api/block-ip', [App\Http\Controllers\Ahhob\Admin\SecurityLogController::class, 'blockIp'])->name('api.block-ip');
    });
});
