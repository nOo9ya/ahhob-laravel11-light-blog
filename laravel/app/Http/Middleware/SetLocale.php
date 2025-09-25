<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

/**
 * 다국어 설정 미들웨어
 * 
 * URL prefix, 세션, 브라우저 언어 설정을 기반으로 
 * 애플리케이션의 언어를 자동 설정합니다.
 */
class SetLocale
{
    /**
     * 지원하는 언어 목록
     */
    protected array $supportedLocales = ['ko', 'en'];

    /**
     * 기본 언어
     */
    protected string $defaultLocale = 'ko';

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->determineLocale($request);
        
        // 언어 설정 적용
        App::setLocale($locale);
        
        // 세션에 언어 저장
        Session::put('locale', $locale);
        
        // 요청에 언어 정보 추가
        $request->attributes->set('locale', $locale);

        return $next($request);
    }

    /**
     * 요청으로부터 언어 결정
     */
    protected function determineLocale(Request $request): string
    {
        // 1. URL 세그먼트에서 언어 확인 (/ko/, /en/)
        $segments = $request->segments();
        if (!empty($segments) && in_array($segments[0], $this->supportedLocales)) {
            return $segments[0];
        }

        // 2. 세션에서 언어 확인
        if (Session::has('locale')) {
            $sessionLocale = Session::get('locale');
            if (in_array($sessionLocale, $this->supportedLocales)) {
                return $sessionLocale;
            }
        }

        // 3. 요청 헤더에서 언어 확인 (Accept-Language)
        $preferredLanguage = $request->getPreferredLanguage($this->supportedLocales);
        if ($preferredLanguage) {
            return $preferredLanguage;
        }

        // 4. 기본 언어 반환
        return $this->defaultLocale;
    }

    /**
     * 지원하는 언어 목록 반환
     */
    public function getSupportedLocales(): array
    {
        return $this->supportedLocales;
    }

    /**
     * 언어 변경 URL 생성
     */
    public static function getLanguageUrls(Request $request): array
    {
        $urls = [];
        $supportedLocales = ['ko', 'en'];
        
        foreach ($supportedLocales as $locale) {
            $segments = $request->segments();
            
            // 현재 URL에서 언어 세그먼트 제거
            if (!empty($segments) && in_array($segments[0], $supportedLocales)) {
                array_shift($segments);
            }
            
            // 새로운 언어로 URL 구성
            $urls[$locale] = url('/' . $locale . '/' . implode('/', $segments));
        }
        
        return $urls;
    }
}
