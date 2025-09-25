<?php

namespace App\Services\Ahhob;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

/**
 * 다국어 관리 서비스
 * 
 * 언어 설정, 변경, URL 생성 등
 * 다국어 관련 비즈니스 로직을 담당합니다.
 */
class LocaleService
{
    /**
     * 지원하는 언어 목록
     */
    protected array $supportedLocales = [
        'ko' => [
            'name' => '한국어',
            'native' => '한국어',
            'flag' => '🇰🇷',
            'direction' => 'ltr'
        ],
        'en' => [
            'name' => 'English',
            'native' => 'English',
            'flag' => '🇺🇸',
            'direction' => 'ltr'
        ]
    ];

    /**
     * 기본 언어
     */
    protected string $defaultLocale = 'ko';

    /**
     * 현재 언어 반환
     */
    public function getCurrentLocale(): string
    {
        return App::getLocale();
    }

    /**
     * 지원하는 언어 목록 반환
     */
    public function getSupportedLocales(): array
    {
        return $this->supportedLocales;
    }

    /**
     * 언어 정보 반환
     */
    public function getLocaleInfo(string $locale = null): array
    {
        $locale = $locale ?: $this->getCurrentLocale();
        return $this->supportedLocales[$locale] ?? $this->supportedLocales[$this->defaultLocale];
    }

    /**
     * 언어 변경
     */
    public function setLocale(string $locale): bool
    {
        if (!array_key_exists($locale, $this->supportedLocales)) {
            return false;
        }

        App::setLocale($locale);
        Session::put('locale', $locale);
        
        return true;
    }

    /**
     * 언어별 URL 생성
     */
    public function getLocalizedUrls(Request $request): array
    {
        $urls = [];
        $currentPath = $this->removeLocaleFromPath($request->path());
        
        foreach (array_keys($this->supportedLocales) as $locale) {
            $urls[$locale] = $this->buildLocalizedUrl($locale, $currentPath);
        }
        
        return $urls;
    }

    /**
     * 특정 언어로 URL 생성
     */
    public function buildLocalizedUrl(string $locale, string $path = ''): string
    {
        $path = ltrim($path, '/');
        return url("/{$locale}/" . $path);
    }

    /**
     * URL에서 언어 prefix 제거
     */
    public function removeLocaleFromPath(string $path): string
    {
        $segments = explode('/', trim($path, '/'));
        
        if (!empty($segments) && array_key_exists($segments[0], $this->supportedLocales)) {
            array_shift($segments);
        }
        
        return implode('/', $segments);
    }

    /**
     * 관리자 패널용 언어 전환 데이터
     */
    public function getAdminLanguageData(): array
    {
        $current = $this->getCurrentLocale();
        $locales = [];
        
        foreach ($this->supportedLocales as $code => $info) {
            $locales[] = [
                'code' => $code,
                'name' => $info['name'],
                'native' => $info['native'],
                'flag' => $info['flag'],
                'current' => $code === $current
            ];
        }
        
        return $locales;
    }

    /**
     * 언어에 따른 날짜 포맷
     */
    public function getDateFormat(string $locale = null): string
    {
        $locale = $locale ?: $this->getCurrentLocale();
        
        return match($locale) {
            'ko' => 'Y년 m월 d일',
            'en' => 'F j, Y',
            default => 'Y-m-d'
        };
    }

    /**
     * 언어에 따른 시간 포맷
     */
    public function getTimeFormat(string $locale = null): string
    {
        $locale = $locale ?: $this->getCurrentLocale();
        
        return match($locale) {
            'ko' => 'H:i',
            'en' => 'g:i A',
            default => 'H:i'
        };
    }

    /**
     * 언어 지원 여부 확인
     */
    public function isSupported(string $locale): bool
    {
        return array_key_exists($locale, $this->supportedLocales);
    }

    /**
     * 현재 URL을 다른 언어로 변환
     */
    public function getLocalizedUrl(string $url, string $targetLocale): string
    {
        $parsedUrl = parse_url($url);
        $path = $parsedUrl['path'] ?? '';

        // 현재 언어 prefix 제거
        $cleanPath = $this->removeLocaleFromPath($path);

        // 새로운 언어 prefix로 URL 생성
        $newPath = '/' . $targetLocale . ($cleanPath ? '/' . $cleanPath : '');

        // 쿼리 스트링과 프래그먼트 보존
        $query = isset($parsedUrl['query']) ? '?' . $parsedUrl['query'] : '';
        $fragment = isset($parsedUrl['fragment']) ? '#' . $parsedUrl['fragment'] : '';

        return url($newPath . $query . $fragment);
    }

    /**
     * 브라우저 언어 감지
     */
    public function detectBrowserLocale(Request $request): string
    {
        $acceptLanguage = $request->header('Accept-Language', '');
        $browserLanguages = $this->parseAcceptLanguage($acceptLanguage);

        foreach ($browserLanguages as $language) {
            // 정확한 매치 확인 (ko, en)
            if ($this->isSupported($language)) {
                return $language;
            }

            // 언어 코드만 확인 (ko-KR -> ko)
            $languageCode = substr($language, 0, 2);
            if ($this->isSupported($languageCode)) {
                return $languageCode;
            }
        }

        return $this->defaultLocale;
    }

    /**
     * Accept-Language 헤더 파싱
     */
    protected function parseAcceptLanguage(string $acceptLanguage): array
    {
        $languages = [];
        $items = explode(',', $acceptLanguage);

        foreach ($items as $item) {
            $parts = explode(';', trim($item));
            $language = trim($parts[0]);
            $quality = 1.0;

            if (isset($parts[1]) && strpos($parts[1], 'q=') === 0) {
                $quality = floatval(substr($parts[1], 2));
            }

            $languages[] = ['language' => $language, 'quality' => $quality];
        }

        // 품질 점수에 따라 정렬
        usort($languages, function($a, $b) {
            return $b['quality'] <=> $a['quality'];
        });

        return array_column($languages, 'language');
    }
}
