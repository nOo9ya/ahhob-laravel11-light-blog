<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\Ahhob\AnalyticsService;

/**
 * 분석 추적 미들웨어
 * 
 * 사용자의 페이지 방문을 자동으로 추적하고 분석 데이터를 수집합니다.
 */
class AnalyticsTracking
{
    protected AnalyticsService $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // 200 응답이고 HTML 페이지인 경우에만 추적
        if ($response->getStatusCode() === 200 && 
            $this->shouldTrack($request, $response)) {
            
            try {
                $this->analyticsService->trackPageView($request, $response);
            } catch (\Exception $e) {
                // 분석 추적 실패가 사용자 경험을 방해하지 않도록 조용히 처리
                report($e);
            }
        }

        return $response;
    }

    /**
     * 추적해야 하는 요청인지 확인
     */
    protected function shouldTrack(Request $request, Response $response): bool
    {
        // API 요청은 추적하지 않음
        if ($request->expectsJson()) {
            return false;
        }

        // 관리자 페이지는 추적하지 않음
        if ($request->is('admin/*')) {
            return false;
        }

        // 시스템 경로는 추적하지 않음
        if ($request->is('_debugbar/*') || 
            $request->is('telescope/*') ||
            $request->is('horizon/*')) {
            return false;
        }

        // Bot이나 크롤러는 추적하지 않음
        $userAgent = $request->header('User-Agent', '');
        if ($this->isBot($userAgent)) {
            return false;
        }

        // HTML 응답만 추적
        $contentType = $response->headers->get('Content-Type', '');
        return str_contains($contentType, 'text/html');
    }

    /**
     * 봇/크롤러 여부 확인
     */
    protected function isBot(string $userAgent): bool
    {
        $botPatterns = [
            'googlebot',
            'bingbot',
            'slurp',
            'duckduckbot',
            'baiduspider',
            'yandexbot',
            'facebookexternalhit',
            'twitterbot',
            'rogerbot',
            'linkedinbot',
            'embedly',
            'quora link preview',
            'showyoubot',
            'outbrain',
            'pinterest',
            'developers.google.com/+/web/snippet'
        ];

        $userAgent = strtolower($userAgent);
        
        foreach ($botPatterns as $pattern) {
            if (str_contains($userAgent, $pattern)) {
                return true;
            }
        }

        return false;
    }
}
