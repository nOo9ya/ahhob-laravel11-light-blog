<?php

namespace App\Models\Ahhob;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'content_html',
        'template',
        'status',
        'meta_title',
        'meta_description',
        'sort_order',
        'is_featured',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * 사용 가능한 템플릿 목록
     */
    public static function getAvailableTemplates(): array
    {
        return [
            'default' => '기본 페이지 (Default)',
            'about' => '소개 페이지 (About)',
            'contact' => '연락처 페이지 (Contact)',
            'privacy' => '개인정보처리방침 (Privacy Policy)',
            'terms' => '이용약관 (Terms of Service)',
        ];
    }

    /**
     * 사용 가능한 상태 목록
     */
    public static function getAvailableStatuses(): array
    {
        return [
            'draft' => '초안 (Draft)',
            'published' => '게시됨 (Published)',
            'archived' => '보관됨 (Archived)',
        ];
    }

    /**
     * 게시된 페이지만 조회
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }

    /**
     * 정렬 순서대로 조회
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('title');
    }

    /**
     * 특별 페이지만 조회
     */
    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /**
     * 템플릿별 조회
     */
    public function scopeByTemplate(Builder $query, string $template): void
    {
        $query->where('template', $template);
    }


    /**
     * 페이지가 게시되었는지 확인
     */
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /**
     * 페이지가 초안인지 확인
     */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * 페이지가 보관되었는지 확인
     */
    public function isArchived(): bool
    {
        return $this->status === 'archived';
    }

    /**
     * SEO 메타 제목 반환 (없으면 기본 제목 사용)
     */
    public function getMetaTitleAttribute(): ?string
    {
        return $this->attributes['meta_title'] ?: $this->title;
    }

    /**
     * 템플릿 표시명 반환
     */
    public function getTemplateDisplayNameAttribute(): string
    {
        $templates = self::getAvailableTemplates();
        return $templates[$this->template] ?? $this->template;
    }

    /**
     * 상태 표시명 반환
     */
    public function getStatusDisplayNameAttribute(): string
    {
        $statuses = self::getAvailableStatuses();
        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * 페이지 URL 생성 (모든 페이지는 /{slug} 형태)
     */
    public function getUrlAttribute(): string
    {
        return "/{$this->slug}";
    }

    /**
     * 콘텐츠 요약 생성 (메타 설명용)
     */
    public function getExcerptAttribute(): string
    {
        if ($this->meta_description) {
            return $this->meta_description;
        }

        // HTML 태그 제거 후 150자로 제한
        $text = strip_tags($this->content_html ?: $this->content);
        return str($text)->limit(150);
    }
}