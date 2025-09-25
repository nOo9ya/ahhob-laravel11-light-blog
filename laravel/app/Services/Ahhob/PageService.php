<?php

namespace App\Services\Ahhob;

use App\Models\Ahhob\Page;
use Illuminate\Support\Str;
use Parsedown;

class PageService
{
    protected Parsedown $parsedown;

    public function __construct()
    {
        $this->parsedown = new Parsedown();
        $this->parsedown->setSafeMode(true); // 보안을 위한 안전 모드
    }

    /**
     * 새 페이지 생성
     */
    public function createPage(array $data): Page
    {
        // 슬러그 자동 생성 (제공되지 않은 경우)
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title']);
        } else {
            // 제공된 슬러그도 유니크한지 확인
            $data['slug'] = $this->ensureUniqueSlug($data['slug']);
        }

        // 마크다운을 HTML로 변환
        $data['content_html'] = $this->convertMarkdownToHtml($data['content']);

        // SEO 메타 데이터 자동 생성 (제공되지 않은 경우)
        if (empty($data['meta_title'])) {
            $data['meta_title'] = $data['title'];
        }

        if (empty($data['meta_description'])) {
            $data['meta_description'] = $this->generateMetaDescription($data['content']);
        }

        return Page::create($data);
    }

    /**
     * 페이지 업데이트
     */
    public function updatePage(Page $page, array $data): Page
    {
        // 슬러그 변경 시 유니크 확인
        if (isset($data['slug']) && $data['slug'] !== $page->slug) {
            $data['slug'] = $this->ensureUniqueSlug($data['slug'], $page->id);
        }

        // 콘텐츠 변경 시 HTML 재생성
        if (isset($data['content']) && $data['content'] !== $page->content) {
            $data['content_html'] = $this->convertMarkdownToHtml($data['content']);
        }

        // SEO 메타 데이터 자동 생성 (비어있는 경우)
        if (isset($data['title']) && empty($data['meta_title'])) {
            $data['meta_title'] = $data['title'];
        }

        if (isset($data['content']) && empty($data['meta_description'])) {
            $data['meta_description'] = $this->generateMetaDescription($data['content']);
        }

        $page->update($data);
        return $page->fresh();
    }

    /**
     * 페이지 상태 변경
     */
    public function changePageStatus(Page $page, string $status): Page
    {
        $validStatuses = ['draft', 'published', 'archived'];

        if (!in_array($status, $validStatuses)) {
            throw new \InvalidArgumentException("유효하지 않은 상태입니다: {$status}");
        }

        $page->update(['status' => $status]);
        return $page->fresh();
    }

    /**
     * 페이지 정렬 순서 업데이트
     */
    public function updatePageOrder(array $pageIds): void
    {
        foreach ($pageIds as $index => $pageId) {
            Page::where('id', $pageId)->update(['sort_order' => $index + 1]);
        }
    }

    /**
     * 고유한 슬러그 생성
     */
    public function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $baseSlug = Str::slug($title);
        return $this->ensureUniqueSlug($baseSlug, $excludeId);
    }

    /**
     * 슬러그가 고유한지 확인하고 필요시 번호 추가
     */
    protected function ensureUniqueSlug(string $slug, ?int $excludeId = null): string
    {
        $originalSlug = $slug;
        $counter = 1;

        while ($this->slugExists($slug, $excludeId)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * 슬러그 존재 여부 확인
     */
    protected function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $query = Page::where('slug', $slug);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * 마크다운을 HTML로 변환
     */
    public function convertMarkdownToHtml(string $markdown): string
    {
        // 기본 마크다운 변환
        $html = $this->parsedown->text($markdown);

        // 추가 처리 (코드 하이라이팅, 링크 처리 등)
        $html = $this->processConvertedHtml($html);

        return $html;
    }

    /**
     * 변환된 HTML 후처리
     */
    protected function processConvertedHtml(string $html): string
    {
        // 외부 링크에 target="_blank" 추가
        $html = preg_replace(
            '/<a((?![^>]*\btarget\b)[^>]*?)href="https?:\/\/(?!' . preg_quote(request()->getHost()) . ')([^"]*)"([^>]*?)>/i',
            '<a$1href="$2"$3 target="_blank" rel="noopener noreferrer">',
            $html
        );

        // 이미지에 lazy loading 추가
        $html = preg_replace(
            '/<img([^>]*?)>/i',
            '<img$1 loading="lazy">',
            $html
        );

        return $html;
    }

    /**
     * 콘텐츠에서 메타 설명 자동 생성
     */
    protected function generateMetaDescription(string $content): string
    {
        // 마크다운 문법 제거
        $text = preg_replace('/[#\*\-\[\]]+/', '', $content);
        $text = strip_tags($text);
        $text = preg_replace('/\s+/', ' ', $text);
        $text = trim($text);

        // 150자로 제한
        return Str::limit($text, 150);
    }

    /**
     * 게시된 페이지 목록 조회
     */
    public function getPublishedPages(int $perPage = 15)
    {
        return Page::published()
            ->ordered()
            ->paginate($perPage);
    }

    /**
     * 슬러그로 게시된 페이지 조회
     */
    public function findPublishedPageBySlug(string $slug): ?Page
    {
        return Page::published()
            ->where('slug', $slug)
            ->first();
    }

    /**
     * 특별 페이지 조회
     */
    public function getFeaturedPages()
    {
        return Page::published()
            ->featured()
            ->ordered()
            ->get();
    }

    /**
     * 템플릿별 페이지 조회
     */
    public function getPagesByTemplate(string $template, bool $publishedOnly = true)
    {
        $query = Page::byTemplate($template)->ordered();

        if ($publishedOnly) {
            $query->published();
        }

        return $query->get();
    }

    /**
     * 페이지 검색
     */
    public function searchPages(string $keyword, bool $publishedOnly = true)
    {
        $query = Page::where(function ($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
              ->orWhere('content', 'like', "%{$keyword}%")
              ->orWhere('meta_description', 'like', "%{$keyword}%");
        });

        if ($publishedOnly) {
            $query->published();
        }

        return $query->ordered()->get();
    }

    /**
     * 페이지 통계 조회
     */
    public function getPageStats(): array
    {
        return [
            'total' => Page::count(),
            'published' => Page::where('status', 'published')->count(),
            'draft' => Page::where('status', 'draft')->count(),
            'archived' => Page::where('status', 'archived')->count(),
            'featured' => Page::where('is_featured', true)->count(),
        ];
    }
}