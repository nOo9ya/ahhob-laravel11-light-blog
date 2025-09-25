<?php

namespace App\Http\Controllers\Ahhob;

use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Theme;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/**
 * RSS 피드 컨트롤러
 *
 * RSS 2.0 및 Atom 피드를 생성하여 검색엔진 최적화와 구독자 지원을 제공합니다.
 *
 * @package App\Http\Controllers\Ahhob
 */
class RssController extends AhhobController
{
    /**
     * RSS 2.0 피드 생성
     */
    public function rss(): Response
    {
        $posts = Cache::remember('rss_feed', 3600, function () {
            return Post::published()
                ->with(['author', 'category', 'tags'])
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get();
        });

        $activeTheme = Theme::getActiveTheme();
        $siteTitle = $activeTheme?->getSetting('seo.site_title', config('app.name'));
        $siteDescription = $activeTheme?->getSetting('seo.site_description', 'Laravel 블로그');
        $siteUrl = config('app.url');

        $xml = $this->generateRssXml($posts, $siteTitle, $siteDescription, $siteUrl);

        return response($xml, 200)
            ->header('Content-Type', 'application/rss+xml; charset=utf-8');
    }

    /**
     * Atom 피드 생성
     */
    public function atom(): Response
    {
        $posts = Cache::remember('atom_feed', 3600, function () {
            return Post::published()
                ->with(['author', 'category', 'tags'])
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get();
        });

        $activeTheme = Theme::getActiveTheme();
        $siteTitle = $activeTheme?->getSetting('seo.site_title', config('app.name'));
        $siteDescription = $activeTheme?->getSetting('seo.site_description', 'Laravel 블로그');
        $siteUrl = config('app.url');

        $xml = $this->generateAtomXml($posts, $siteTitle, $siteDescription, $siteUrl);

        return response($xml, 200)
            ->header('Content-Type', 'application/atom+xml; charset=utf-8');
    }

    /**
     * 카테고리별 RSS 피드
     */
    public function categoryRss(string $slug): Response
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $posts = Cache::remember("category_rss_{$slug}", 3600, function () use ($category) {
            return Post::published()
                ->where('category_id', $category->id)
                ->with(['author', 'category', 'tags'])
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get();
        });

        $activeTheme = Theme::getActiveTheme();
        $siteTitle = $activeTheme?->getSetting('seo.site_title', config('app.name')) . ' - ' . $category->name;
        $siteDescription = $category->description ?: "'{$category->name}' 카테고리의 최신 포스트";
        $siteUrl = config('app.url');

        $xml = $this->generateRssXml($posts, $siteTitle, $siteDescription, $siteUrl);

        return response($xml, 200)
            ->header('Content-Type', 'application/rss+xml; charset=utf-8');
    }

    /**
     * RSS 2.0 XML 생성
     */
    private function generateRssXml($posts, $siteTitle, $siteDescription, $siteUrl): string
    {
        $lastBuildDate = $posts->isNotEmpty()
            ? $posts->first()->updated_at->toRfc2822String()
            : now()->toRfc2822String();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<rss version="2.0" xmlns:content="http://purl.org/rss/1.0/modules/content/" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n";
        $xml .= '<channel>' . "\n";
        $xml .= '<title><![CDATA[' . $siteTitle . ']]></title>' . "\n";
        $xml .= '<description><![CDATA[' . $siteDescription . ']]></description>' . "\n";
        $xml .= '<link>' . $siteUrl . '</link>' . "\n";
        $xml .= '<atom:link href="' . $siteUrl . '/rss" rel="self" type="application/rss+xml"/>' . "\n";
        $xml .= '<language>ko-KR</language>' . "\n";
        $xml .= '<lastBuildDate>' . $lastBuildDate . '</lastBuildDate>' . "\n";
        $xml .= '<generator>Laravel Ahhob Blog System</generator>' . "\n";

        foreach ($posts as $post) {
            $postUrl = $siteUrl . '/posts/' . $post->slug;
            $pubDate = $post->created_at->toRfc2822String();

            $xml .= '<item>' . "\n";
            $xml .= '<title><![CDATA[' . $post->title . ']]></title>' . "\n";
            $xml .= '<description><![CDATA[' . ($post->excerpt ?: strip_tags(substr($post->content, 0, 200)) . '...') . ']]></description>' . "\n";
            $xml .= '<content:encoded><![CDATA[' . $this->processContent($post->content) . ']]></content:encoded>' . "\n";
            $xml .= '<link>' . $postUrl . '</link>' . "\n";
            $xml .= '<guid isPermaLink="true">' . $postUrl . '</guid>' . "\n";
            $xml .= '<pubDate>' . $pubDate . '</pubDate>' . "\n";
            $xml .= '<author><![CDATA[' . $post->author->name . ']]></author>' . "\n";

            if ($post->category) {
                $xml .= '<category><![CDATA[' . $post->category->name . ']]></category>' . "\n";
            }

            foreach ($post->tags as $tag) {
                $xml .= '<category><![CDATA[' . $tag->name . ']]></category>' . "\n";
            }

            $xml .= '</item>' . "\n";
        }

        $xml .= '</channel>' . "\n";
        $xml .= '</rss>';

        return $xml;
    }

    /**
     * Atom XML 생성
     */
    private function generateAtomXml($posts, $siteTitle, $siteDescription, $siteUrl): string
    {
        $lastUpdated = $posts->isNotEmpty()
            ? $posts->first()->updated_at->toAtomString()
            : now()->toAtomString();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<feed xmlns="http://www.w3.org/2005/Atom">' . "\n";
        $xml .= '<title type="text">' . htmlspecialchars($siteTitle) . '</title>' . "\n";
        $xml .= '<subtitle type="text">' . htmlspecialchars($siteDescription) . '</subtitle>' . "\n";
        $xml .= '<link href="' . $siteUrl . '" rel="alternate" type="text/html"/>' . "\n";
        $xml .= '<link href="' . $siteUrl . '/atom" rel="self" type="application/atom+xml"/>' . "\n";
        $xml .= '<id>' . $siteUrl . '/</id>' . "\n";
        $xml .= '<updated>' . $lastUpdated . '</updated>' . "\n";
        $xml .= '<generator uri="https://laravel.com" version="11.0">Laravel Ahhob Blog</generator>' . "\n";

        foreach ($posts as $post) {
            $postUrl = $siteUrl . '/posts/' . $post->slug;
            $updated = $post->updated_at->toAtomString();
            $published = $post->created_at->toAtomString();

            $xml .= '<entry>' . "\n";
            $xml .= '<title type="text">' . htmlspecialchars($post->title) . '</title>' . "\n";
            $xml .= '<link href="' . $postUrl . '" rel="alternate" type="text/html"/>' . "\n";
            $xml .= '<id>' . $postUrl . '</id>' . "\n";
            $xml .= '<updated>' . $updated . '</updated>' . "\n";
            $xml .= '<published>' . $published . '</published>' . "\n";
            $xml .= '<author><name>' . htmlspecialchars($post->author->name) . '</name></author>' . "\n";
            $xml .= '<summary type="text">' . htmlspecialchars($post->excerpt ?: strip_tags(substr($post->content, 0, 200)) . '...') . '</summary>' . "\n";
            $xml .= '<content type="html"><![CDATA[' . $this->processContent($post->content) . ']]></content>' . "\n";

            if ($post->category) {
                $xml .= '<category term="' . htmlspecialchars($post->category->slug) . '" label="' . htmlspecialchars($post->category->name) . '"/>' . "\n";
            }

            foreach ($post->tags as $tag) {
                $xml .= '<category term="' . htmlspecialchars($tag->slug) . '" label="' . htmlspecialchars($tag->name) . '"/>' . "\n";
            }

            $xml .= '</entry>' . "\n";
        }

        $xml .= '</feed>';

        return $xml;
    }

    /**
     * 마크다운 콘텐츠를 HTML로 변환
     */
    private function processContent(string $content): string
    {
        // 마크다운을 HTML로 변환 (간단한 버전)
        $html = $content;

        // 코드 블록
        $html = preg_replace('/```(\w+)?\n(.*?)\n```/s', '<pre><code>$2</code></pre>', $html);

        // 인라인 코드
        $html = preg_replace('/`([^`]+)`/', '<code>$1</code>', $html);

        // 제목
        $html = preg_replace('/^### (.+)$/m', '<h3>$1</h3>', $html);
        $html = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $html);
        $html = preg_replace('/^# (.+)$/m', '<h1>$1</h1>', $html);

        // 굵은 글씨
        $html = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $html);

        // 기울임
        $html = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $html);

        // 링크
        $html = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/', '<a href="$2">$1</a>', $html);

        // 목록
        $html = preg_replace('/^- (.+)$/m', '<li>$1</li>', $html);
        $html = preg_replace('/(<li>.*<\/li>\s*)+/s', '<ul>$0</ul>', $html);

        // 줄바꿈
        $html = preg_replace('/\n\n/', '</p><p>', $html);
        $html = preg_replace('/\n/', '<br>', $html);

        // 문단으로 감싸기
        if (!str_starts_with($html, '<')) {
            $html = '<p>' . $html . '</p>';
        }

        return $html;
    }
}