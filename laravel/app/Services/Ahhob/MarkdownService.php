<?php

namespace App\Services\Ahhob;

use Erusev\Parsedown\Parsedown;
use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * 마크다운 텍스트를 HTML로 변환하는 서비스
 *
 * - 의존성 주입을 통한 설정과 캐싱 관리
 * - 성능 최적화를 위한 캐싱 전략
 * - 확장 가능한 구조
 *
 * @package App\Services\Ahhob
 */
class MarkdownService
{
    protected Parsedown $parsedown;
    protected ConfigRepository $config;
    protected array $markdownConfig;
    protected bool $cacheEnabled;
    protected int $cacheTtl;

    /**
     * 의존성 주입을 통한 서비스 초기화
     */
    public function __construct(ConfigRepository $config, Parsedown $parsedown)
    {
        $this->config = $config;
        $this->parsedown = $parsedown;
        $this->markdownConfig = $config->get('ahhob.markdown', []);
        $this->cacheEnabled = $config->get('ahhob.cache.ttl.posts', 0) > 0;
        $this->cacheTtl = $config->get('ahhob.cache.ttl.posts', 3600);

        $this->configureParsedown();
    }

    /**
     * Parsedown 설정 구성
     */
    protected function configureParsedown(): void
    {
        $this->parsedown->setBreaksEnabled(
            $this->markdownConfig['breaks_enabled'] ?? true
        );

        $this->parsedown->setMarkupEscaped(
            $this->markdownConfig['markup_escaped'] ?? true
        );

        $this->parsedown->setUrlsLinked(
            $this->markdownConfig['url_links_enabled'] ?? true
        );

        if (isset($this->markdownConfig['safe_mode'])) {
            $this->parsedown->setSafeMode($this->markdownConfig['safe_mode']);
        }
    }

    /**
     * 마크다운을 HTML로 변환
     *
     * @param string $markdown 마크다운 텍스트
     * @param bool $useCache 캐싱 사용 여부
     * @return string 변환된 HTML
     */
    public function convertToHtml(string $markdown, bool $useCache = true): string
    {
        if (empty($markdown)) {
            return '';
        }

        $cacheKey = $this->generateCacheKey($markdown);

        if ($useCache && $this->cacheEnabled) {
            return Cache::remember($cacheKey, $this->cacheTtl, function () use ($markdown) {
                return $this->processMarkdown($markdown);
            });
        }

        return $this->processMarkdown($markdown);
    }

    /**
     * 실제 마크다운 처리
     *
     * @param string $markdown
     * @return string
     */
    protected function processMarkdown(string $markdown): string
    {
        // 전처리
        $markdown = $this->preprocessMarkdown($markdown);

        // 마크다운 변환
        $html = $this->parsedown->text($markdown);

        // 후처리
        $html = $this->postprocessHtml($html);

        return $html;
    }

    /**
     * 마크다운 전처리
     *
     * @param string $markdown
     * @return string
     */
    protected function preprocessMarkdown(string $markdown): string
    {
        // 한글 마크다운 특수 처리
        if ($this->config->get('ahhob.posts.slug.language') === 'ko') {
            // 한글과 영문 사이 자동 공백 추가 (선택적)
            // $markdown = preg_replace('/([가-힣])([a-zA-Z])/', '$1 $2', $markdown);
            // $markdown = preg_replace('/([a-zA-Z])([가-힣])/', '$1 $2', $markdown);
        }

        // 커스텀 단축코드 처리 (예: [toc], [gallery] 등)
        $markdown = $this->processShortcodes($markdown);

        return $markdown;
    }

    /**
     * HTML 후처리
     *
     * @param string $html
     * @return string
     */
    protected function postprocessHtml(string $html): string
    {
        // 이미지 lazy loading 추가
        if ($this->markdownConfig['images']['lazy_loading'] ?? false) {
            $html = $this->addImageLazyLoading($html);
        }

        // 자동 alt 텍스트 추가
        if ($this->markdownConfig['images']['auto_alt'] ?? false) {
            $html = $this->addAutoAltText($html);
        }

        // 외부 링크에 target="_blank" 추가
        $html = $this->addExternalLinkAttributes($html);

        // 코드 하이라이팅 클래스 추가
        if ($this->markdownConfig['syntax_highlighting']['enabled'] ?? false) {
            $html = $this->addSyntaxHighlightingClasses($html);
        }

        // 보안 처리
        $html = $this->sanitizeHtml($html);

        return $html;
    }

    /**
     * 커스텀 단축코드 처리
     *
     * @param string $markdown
     * @return string
     */
    protected function processShortcodes(string $markdown): string
    {
        // [toc] - 목차 자동 생성
        $markdown = preg_replace_callback(
            '/\[toc\]/i',
            fn() => $this->generateTableOfContents($markdown),
            $markdown
        );

        // [gallery:id] - 갤러리 표시
        $markdown = preg_replace_callback(
            '/\[gallery:(\d+)\]/i',
            fn($matches) => $this->generateGallery((int)$matches[1]),
            $markdown
        );

        return $markdown;
    }

    /**
     * 이미지에 lazy loading 속성 추가
     *
     * @param string $html
     * @return string
     */
    protected function addImageLazyLoading(string $html): string
    {
        return preg_replace(
            '/<img(?![^>]*loading=)([^>]*?)src="([^"]*?)"([^>]*?)>/i',
            '<img$1src="$2" loading="lazy"$3>',
            $html
        );
    }

    /**
     * 이미지에 자동 alt 텍스트 추가
     *
     * @param string $html
     * @return string
     */
    protected function addAutoAltText(string $html): string
    {
        return preg_replace_callback(
            '/<img(?![^>]*alt=)([^>]*?)src="([^"]*?)"([^>]*?)>/i',
            function ($matches) {
                $filename = basename($matches[2]);
                $altText = Str::of($filename)
                    ->beforeLast('.')
                    ->replace(['-', '_'], ' ')
                    ->title();

                return '<img' . $matches[1] . 'src="' . $matches[2] . '" alt="' . $altText . '"' . $matches[3] . '>';
            },
            $html
        );
    }

    /**
     * 외부 링크 속성 추가
     *
     * @param string $html
     * @return string
     */
    protected function addExternalLinkAttributes(string $html): string
    {
        $baseUrl = $this->config->get('app.url');

        return preg_replace_callback(
            '/<a\s+(?![^>]*rel=)href="(https?:\/\/[^"]+)"([^>]*)>/i',
            function ($matches) use ($baseUrl) {
                $url = $matches[1];
                $attributes = $matches[2];

                // 내부 링크인지 확인
                if (Str::startsWith($url, $baseUrl)) {
                    return $matches[0];
                }

                // 외부 링크에 속성 추가
                return '<a href="' . $url . '" target="_blank" rel="noopener noreferrer"' . $attributes . '>';
            },
            $html
        );
    }

    /**
     * 코드 하이라이팅 클래스 추가
     *
     * @param string $html
     * @return string
     */
    protected function addSyntaxHighlightingClasses(string $html): string
    {
        $theme = $this->markdownConfig['syntax_highlighting']['theme'] ?? 'github';

        return preg_replace(
            '/<pre><code(?:\s+class="language-([^"]*)")?>/i',
            '<pre><code class="hljs language-$1 ' . $theme . '">',
            $html
        );
    }

    /**
     * HTML 보안 처리
     *
     * @param string $html
     * @return string
     */
    protected function sanitizeHtml(string $html): string
    {
        // 위험한 스크립트 태그 제거
        $html = preg_replace('/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/mi', '', $html);

        // 위험한 이벤트 핸들러 제거
        $html = preg_replace('/\s*on\w+\s*=\s*["\'][^"\']*["\']/i', '', $html);

        return $html;
    }

    /**
     * 목차 생성
     *
     * @param string $markdown
     * @return string
     */
    protected function generateTableOfContents(string $markdown): string
    {
        preg_match_all('/^#{1,6}\s+(.+)/m', $markdown, $matches);

        if (empty($matches[1])) {
            return '';
        }

        $toc = '<div class="table-of-contents"><h3>목차</h3><ul>';

        foreach ($matches[1] as $heading) {
            $anchor = Str::slug($heading);
            $toc .= '<li><a href="#' . $anchor . '">' . $heading . '</a></li>';
        }

        $toc .= '</ul></div>';

        return $toc;
    }

    /**
     * 갤러리 생성
     *
     * @param int $galleryId
     * @return string
     */
    protected function generateGallery(int $galleryId): string
    {
        // 실제 구현은 갤러리 모델과 연동
        return '<div class="gallery" data-gallery-id="' . $galleryId . '">갤러리 로딩 중...</div>';
    }

    /**
     * 마크다운 캐시 키 생성
     *
     * @param string $markdown
     * @return string
     */
    protected function generateCacheKey(string $markdown): string
    {
        $prefix = $this->config->get('ahhob.cache.prefix', 'ahhob');
        $hash = md5($markdown . serialize($this->markdownConfig));

        return "{$prefix}.markdown.{$hash}";
    }

    /**
     * 마크다운 미리보기 생성
     *
     * @param string $markdown
     * @param int $length
     * @return string
     */
    public function generateExcerpt(string $markdown, int $length = 160): string
    {
        // HTML로 변환 후 태그 제거
        $html = $this->convertToHtml($markdown, false);
        $text = strip_tags($html);

        // 길이 제한
        if (mb_strlen($text) <= $length) {
            return $text;
        }

        $excerpt = mb_substr($text, 0, $length);

        // 단어 중간에서 자르지 않도록 조정
        $lastSpace = mb_strrpos($excerpt, ' ');
        if ($lastSpace !== false) {
            $excerpt = mb_substr($excerpt, 0, $lastSpace);
        }

        return $excerpt . '...';
    }

    /**
     * 마크다운 통계 정보 생성
     *
     * @param string $markdown
     * @return array
     */
    public function getStatistics(string $markdown): array
    {
        $html = $this->convertToHtml($markdown, false);
        $text = strip_tags($html);

        return [
            'character_count' => mb_strlen($markdown),
            'word_count' => str_word_count($text),
            'reading_time' => ceil(str_word_count($text) / 200), // 분 단위
            'paragraph_count' => substr_count($markdown, "\n\n") + 1,
            'heading_count' => preg_match_all('/^#{1,6}\s+/m', $markdown),
            'image_count' => preg_match_all('/!\[.*?\]\(.*?\)/', $markdown),
            'link_count' => preg_match_all('/\[.*?\]\(.*?\)/', $markdown),
        ];
    }

    /**
     * 캐시 무효화
     *
     * @param string $markdown
     * @return bool
     */
    public function invalidateCache(string $markdown): bool
    {
        if (!$this->cacheEnabled) {
            return true;
        }

        $cacheKey = $this->generateCacheKey($markdown);
        return Cache::forget($cacheKey);
    }

    /**
     * 모든 마크다운 캐시 무효화
     *
     * @return bool
     */
    public function clearAllCache(): bool
    {
        if (!$this->cacheEnabled) {
            return true;
        }

        $prefix = $this->config->get('ahhob.cache.prefix', 'ahhob');
        $tags = $this->config->get('ahhob.cache.tags.posts', 'ahhob.posts');

        // 태그 기반 캐시 무효화 (Redis 지원 시)
        if (method_exists(Cache::getStore(), 'tags')) {
            Cache::tags($tags)->flush();
            return true;
        }

        // Fallback: prefix 기반 무효화
        return Cache::flush(); // 주의: 모든 캐시를 삭제함
    }
}