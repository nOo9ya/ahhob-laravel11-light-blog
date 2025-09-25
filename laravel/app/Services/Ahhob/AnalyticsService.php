<?php

namespace App\Services\Ahhob;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Ahhob\Analytics\PageView;
use App\Models\Ahhob\Analytics\UserSession;
use App\Models\Ahhob\Analytics\ActiveVisitor;
use App\Models\Ahhob\Analytics\ContentAnalytics;
use Jenssegers\Agent\Agent;
use Carbon\Carbon;

/**
 * 분석 서비스
 * 
 * 사용자 행동 추적, 통계 수집, 성과 분석 등
 * 모든 분석 관련 비즈니스 로직을 담당합니다.
 */
class AnalyticsService
{
    protected Agent $agent;

    public function __construct()
    {
        $this->agent = new Agent();
    }

    /**
     * 페이지 뷰 추적
     */
    public function trackPageView(Request $request, Response $response): void
    {
        $sessionId = $request->session()->getId();
        $pageData = $this->extractPageData($request);
        $userAgent = $request->header('User-Agent', '');
        
        $this->agent->setUserAgent($userAgent);

        // 페이지 뷰 기록
        $pageView = PageView::create([
            'session_id' => $sessionId,
            'user_id' => auth()->id(),
            'url' => $request->fullUrl(),
            'page_type' => $pageData['type'],
            'content_id' => $pageData['content_id'],
            'content_type' => $pageData['content_type'],
            'referrer' => $request->header('Referer'),
            'user_agent' => $userAgent,
            'ip_address' => $request->ip(),
            'country' => $this->getCountryFromIp($request->ip()),
            'device_type' => $this->getDeviceType(),
            'browser' => $this->agent->browser(),
            'platform' => $this->agent->platform(),
            'locale' => app()->getLocale(),
            'viewed_at' => now(),
        ]);

        // 사용자 세션 업데이트
        $this->updateUserSession($sessionId, $request, $pageView);

        // 실시간 방문자 업데이트
        $this->updateActiveVisitor($sessionId, $request, $pageData);

        // 비동기로 세션 분석 업데이트
        $this->dispatchAnalyticsJobs($pageView);
    }

    /**
     * 페이지 데이터 추출
     */
    protected function extractPageData(Request $request): array
    {
        $route = $request->route();
        $routeName = $route ? $route->getName() : null;
        $parameters = $route ? $route->parameters() : [];

        // 라우트 이름을 기반으로 페이지 타입 결정
        if (str_contains($routeName, 'posts.show') || str_contains($routeName, 'blog.post')) {
            return [
                'type' => 'post',
                'content_id' => $parameters['post']->id ?? null,
                'content_type' => 'App\Models\Ahhob\Post',
            ];
        }

        if (str_contains($routeName, 'category')) {
            return [
                'type' => 'category',
                'content_id' => $parameters['category']->id ?? null,
                'content_type' => 'App\Models\Ahhob\Category',
            ];
        }

        if (str_contains($routeName, 'tag')) {
            return [
                'type' => 'tag',
                'content_id' => $parameters['tag']->id ?? null,
                'content_type' => 'App\Models\Ahhob\Tag',
            ];
        }

        if (str_contains($routeName, 'search')) {
            return [
                'type' => 'search',
                'content_id' => null,
                'content_type' => null,
            ];
        }

        if ($request->is('/') || str_contains($routeName, 'blog.index')) {
            return [
                'type' => 'home',
                'content_id' => null,
                'content_type' => null,
            ];
        }

        return [
            'type' => 'page',
            'content_id' => null,
            'content_type' => null,
        ];
    }

    /**
     * 사용자 세션 업데이트
     */
    protected function updateUserSession(string $sessionId, Request $request, PageView $pageView): void
    {
        $session = UserSession::where('session_id', $sessionId)->first();

        if (!$session) {
            // 새 세션 생성
            UserSession::create([
                'session_id' => $sessionId,
                'user_id' => auth()->id(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
                'country' => $pageView->country,
                'device_type' => $pageView->device_type,
                'browser' => $pageView->browser,
                'platform' => $pageView->platform,
                'locale' => $pageView->locale,
                'started_at' => $pageView->viewed_at,
                'last_activity_at' => $pageView->viewed_at,
                'page_views_count' => 1,
                'duration_seconds' => 0,
                'is_bounce' => true,
                'entry_page' => $pageView->url,
                'exit_page' => $pageView->url,
            ]);
        } else {
            // 기존 세션 업데이트
            $session->updateActivity($pageView->url);
        }
    }

    /**
     * 실시간 방문자 업데이트
     */
    protected function updateActiveVisitor(string $sessionId, Request $request, array $pageData): void
    {
        ActiveVisitor::updateActivity($sessionId, [
            'user_id' => auth()->id(),
            'current_page' => $request->fullUrl(),
            'page_type' => $pageData['type'],
            'content_id' => $pageData['content_id'],
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
            'country' => $this->getCountryFromIp($request->ip()),
            'device_type' => $this->getDeviceType(),
        ]);
    }

    /**
     * 디바이스 타입 결정
     */
    protected function getDeviceType(): string
    {
        if ($this->agent->isMobile()) {
            return 'mobile';
        }

        if ($this->agent->isTablet()) {
            return 'tablet';
        }

        return 'desktop';
    }

    /**
     * IP에서 국가 코드 추출 (간단한 구현)
     */
    protected function getCountryFromIp(string $ip): ?string
    {
        // 실제 구현에서는 GeoIP 라이브러리나 API를 사용
        // 여기서는 간단한 예시로 처리
        if ($ip === '127.0.0.1' || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.')) {
            return 'KR'; // 로컬 개발환경
        }

        // 실제로는 MaxMind GeoIP2나 ip-api.com 등을 사용
        return null;
    }

    /**
     * 분석 작업 디스패치 (큐 처리)
     */
    protected function dispatchAnalyticsJobs(PageView $pageView): void
    {
        // 실제 구현에서는 Queue Job으로 처리
        // 예: UpdateContentAnalyticsJob, CleanupActiveVisitorsJob 등
        
        // 지금은 동기적으로 처리
        $this->updateDailyContentAnalytics($pageView);
    }

    /**
     * 일별 콘텐츠 분석 업데이트
     */
    protected function updateDailyContentAnalytics(PageView $pageView): void
    {
        if (!$pageView->content_type || !$pageView->content_id) {
            return;
        }

        $date = $pageView->viewed_at->toDateString();
        
        ContentAnalytics::updateOrCreate([
            'content_type' => $pageView->content_type,
            'content_id' => $pageView->content_id,
            'date' => $date,
            'locale' => $pageView->locale,
        ], [
            'views' => \DB::raw('views + 1'),
        ]);
    }

    /**
     * 실시간 방문자 정리 (스케줄러에서 호출)
     */
    public function cleanupActiveVisitors(): int
    {
        return ActiveVisitor::cleanupInactiveVisitors();
    }

    /**
     * 세션 통계 계산 (일별 배치 작업)
     */
    public function calculateDailyStats(Carbon $date): void
    {
        $sessions = UserSession::whereDate('started_at', $date)->get();
        
        foreach ($sessions as $session) {
            // 바운스율, 세션 지속시간 등 계산
            $pageViewsCount = PageView::where('session_id', $session->session_id)->count();
            $session->update([
                'page_views_count' => $pageViewsCount,
                'is_bounce' => $pageViewsCount === 1,
            ]);
        }
    }

    /**
     * 검색 추적
     */
    public function trackSearch(string $query, int $resultsCount, bool $hasClick = false): void
    {
        $locale = app()->getLocale();
        
        \App\Models\Ahhob\Analytics\SearchAnalytics::recordSearch(
            $query, 
            $locale, 
            $resultsCount, 
            $hasClick
        );
    }
}
