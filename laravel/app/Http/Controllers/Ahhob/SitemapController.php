<?php

namespace App\Http\Controllers\Ahhob;

use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/**
 * Sitemap 컨트롤러
 *
 * 검색엔진 최적화를 위한 XML Sitemap을 생성합니다.
 * Google, Bing 등 주요 검색엔진이 사이트 구조를 효율적으로 크롤링할 수 있도록 지원합니다.
 *
 * @package App\Http\Controllers\Ahhob
 */
class SitemapController extends AhhobController
{
    /**
     * Sitemap Index 생성
     */
    public function index(): Response
    {
        $xml = Cache::remember('sitemap_index', 86400, function () {
            $siteUrl = config('app.url');
            $lastmod = now()->toAtomString();

            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

            // 메인 사이트맵
            $xml .= '<sitemap>' . "\n";
            $xml .= '<loc>' . $siteUrl . '/sitemap/pages.xml</loc>' . "\n";
            $xml .= '<lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '</sitemap>' . "\n";

            // 포스트 사이트맵
            $xml .= '<sitemap>' . "\n";
            $xml .= '<loc>' . $siteUrl . '/sitemap/posts.xml</loc>' . "\n";
            $xml .= '<lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '</sitemap>' . "\n";

            // 카테고리 사이트맵
            $xml .= '<sitemap>' . "\n";
            $xml .= '<loc>' . $siteUrl . '/sitemap/categories.xml</loc>' . "\n";
            $xml .= '<lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '</sitemap>' . "\n";

            // 태그 사이트맵
            $xml .= '<sitemap>' . "\n";
            $xml .= '<loc>' . $siteUrl . '/sitemap/tags.xml</loc>' . "\n";
            $xml .= '<lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '</sitemap>' . "\n";

            $xml .= '</sitemapindex>';

            return $xml;
        });

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    /**
     * 정적 페이지 사이트맵
     */
    public function pages(): Response
    {
        $xml = Cache::remember('sitemap_pages', 86400, function () {
            $siteUrl = config('app.url');
            $lastmod = now()->toW3cString();

            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

            // 홈페이지
            $xml .= '<url>' . "\n";
            $xml .= '<loc>' . $siteUrl . '</loc>' . "\n";
            $xml .= '<lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '<changefreq>daily</changefreq>' . "\n";
            $xml .= '<priority>1.0</priority>' . "\n";
            $xml .= '</url>' . "\n";

            // 포스트 목록 페이지
            $xml .= '<url>' . "\n";
            $xml .= '<loc>' . $siteUrl . '/posts</loc>' . "\n";
            $xml .= '<lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '<changefreq>daily</changefreq>' . "\n";
            $xml .= '<priority>0.8</priority>' . "\n";
            $xml .= '</url>' . "\n";

            // 검색 페이지
            $xml .= '<url>' . "\n";
            $xml .= '<loc>' . $siteUrl . '/search</loc>' . "\n";
            $xml .= '<lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '<changefreq>weekly</changefreq>' . "\n";
            $xml .= '<priority>0.7</priority>' . "\n";
            $xml .= '</url>' . "\n";

            // About 페이지
            $xml .= '<url>' . "\n";
            $xml .= '<loc>' . $siteUrl . '/about</loc>' . "\n";
            $xml .= '<lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '<changefreq>monthly</changefreq>' . "\n";
            $xml .= '<priority>0.6</priority>' . "\n";
            $xml .= '</url>' . "\n";

            $xml .= '</urlset>';

            return $xml;
        });

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    /**
     * 포스트 사이트맵
     */
    public function posts(): Response
    {
        $xml = Cache::remember('sitemap_posts', 3600, function () {
            $siteUrl = config('app.url');

            $posts = Post::published()
                ->orderBy('updated_at', 'desc')
                ->get(['slug', 'created_at', 'updated_at']);

            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

            foreach ($posts as $post) {
                $xml .= '<url>' . "\n";
                $xml .= '<loc>' . $siteUrl . '/posts/' . $post->slug . '</loc>' . "\n";
                $xml .= '<lastmod>' . $post->updated_at->toW3cString() . '</lastmod>' . "\n";
                $xml .= '<changefreq>weekly</changefreq>' . "\n";
                $xml .= '<priority>0.9</priority>' . "\n";
                $xml .= '</url>' . "\n";
            }

            $xml .= '</urlset>';

            return $xml;
        });

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    /**
     * 카테고리 사이트맵
     */
    public function categories(): Response
    {
        $xml = Cache::remember('sitemap_categories', 86400, function () {
            $siteUrl = config('app.url');

            $categories = Category::withCount('publishedPosts')
                ->having('published_posts_count', '>', 0)
                ->orderBy('name')
                ->get(['slug', 'updated_at']);

            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

            foreach ($categories as $category) {
                $xml .= '<url>' . "\n";
                $xml .= '<loc>' . $siteUrl . '/' . $category->slug . '</loc>' . "\n";
                $xml .= '<lastmod>' . $category->updated_at->toW3cString() . '</lastmod>' . "\n";
                $xml .= '<changefreq>weekly</changefreq>' . "\n";
                $xml .= '<priority>0.8</priority>' . "\n";
                $xml .= '</url>' . "\n";
            }

            $xml .= '</urlset>';

            return $xml;
        });

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    /**
     * 태그 사이트맵
     */
    public function tags(): Response
    {
        $xml = Cache::remember('sitemap_tags', 86400, function () {
            $siteUrl = config('app.url');

            $tags = Tag::withCount(['posts' => function ($query) {
                    $query->published();
                }])
                ->having('posts_count', '>', 0)
                ->orderBy('name')
                ->get(['slug', 'updated_at']);

            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

            foreach ($tags as $tag) {
                $xml .= '<url>' . "\n";
                $xml .= '<loc>' . $siteUrl . '/tags/' . $tag->slug . '</loc>' . "\n";
                $xml .= '<lastmod>' . $tag->updated_at->toW3cString() . '</lastmod>' . "\n";
                $xml .= '<changefreq>weekly</changefreq>' . "\n";
                $xml .= '<priority>0.7</priority>' . "\n";
                $xml .= '</url>' . "\n";
            }

            $xml .= '</urlset>';

            return $xml;
        });

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    /**
     * Robots.txt 생성
     */
    public function robots(): Response
    {
        $content = Cache::remember('robots_txt', 86400, function () {
            $siteUrl = config('app.url');
            $content = "# Robots.txt for " . $siteUrl . "\n\n";

            // 일반 크롤러 허용
            $content .= "User-agent: *\n";
            $content .= "Allow: /\n";
            $content .= "Disallow: /admin/\n";
            $content .= "Disallow: /api/\n";
            $content .= "Disallow: /_debugbar/\n";
            $content .= "Disallow: /telescope/\n\n";

            // Sitemap 위치
            $content .= "Sitemap: " . $siteUrl . "/sitemap.xml\n";
            $content .= "Sitemap: " . $siteUrl . "/rss\n";
            $content .= "Sitemap: " . $siteUrl . "/atom\n\n";

            // 크롤 딜레이 설정
            $content .= "Crawl-delay: 1\n\n";

            // 주요 검색엔진별 설정
            $content .= "User-agent: Googlebot\n";
            $content .= "Allow: /\n";
            $content .= "Disallow: /admin/\n\n";

            $content .= "User-agent: Bingbot\n";
            $content .= "Allow: /\n";
            $content .= "Disallow: /admin/\n\n";

            return $content;
        });

        return response($content, 200)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }
}