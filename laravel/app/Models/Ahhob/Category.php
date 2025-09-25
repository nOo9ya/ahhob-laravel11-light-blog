<?php

namespace App\Models\Ahhob;

use App\Models\Ahhob\Post;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

/**
 * Ahhob 블로그 카테고리 모델 클래스
 *
 * 블로그 게시글의 카테고리 분류를 관리합니다.
 * 최대 2단계 계층 구조를 지원하며, 정렬과 활성화 상태 관리가 가능합니다.
 *
 * @package App\Ahhob\Models\Blog
 */
class Category extends Model
{
    use HasFactory;

    /**
     * 대량 할당 가능한 속성들
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'sort_order',
        'is_active',
    ];

    /**
     * 속성 자동 캐스팅 설정
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * 카테고리에 속한 포스트들
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /**
     * 발행된 포스트들만
     */
    public function publishedPosts(): HasMany
    {
        return $this->hasMany(Post::class)->published();
    }

    /**
     * 상위 카테고리
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * 하위 카테고리들
     */
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order');
    }

    /**
     * 카테고리 번역 관계
     */
    public function translations(): HasMany
    {
        return $this->hasMany(CategoryTranslation::class);
    }

    /**
     * 특정 언어 번역 가져오기
     */
    public function translation(string $locale = null): ?CategoryTranslation
    {
        $locale = $locale ?: app()->getLocale();
        return $this->translations()->where('locale', $locale)->first();
    }

    /**
     * 현재 언어 번역 가져오기
     */
    public function currentTranslation(): ?CategoryTranslation
    {
        return $this->translation();
    }

    /**
     * 번역된 이름 가져오기
     */
    public function getTranslatedName(string $locale = null): string
    {
        $translation = $this->translation($locale);
        return $translation ? $translation->name : $this->name;
    }

    /**
     * 번역된 설명 가져오기
     */
    public function getTranslatedDescription(string $locale = null): ?string
    {
        $translation = $this->translation($locale);
        return $translation ? $translation->description : $this->description;
    }

    /**
     * 특정 언어 번역 존재 여부
     */
    public function hasTranslation(string $locale): bool
    {
        return $this->translations()->where('locale', $locale)->exists();
    }

    /**
     * 번역 완성도 계산
     */
    public function getTranslationCompleteness(): array
    {
        $supportedLocales = ['ko', 'en'];
        $completeness = [];
        
        foreach ($supportedLocales as $locale) {
            $completeness[$locale] = $this->hasTranslation($locale);
        }
        
        return $completeness;
    }

    /**
     * 스코프: 활성 카테고리만
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * 스코프: 최상위 카테고리만 (부모가 없는)
     */
    public function scopeParent(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    /**
     * 스코프: 정렬 순서
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * 스코프: 포스트 수와 함께 조회
     */
    public function scopeWithPostsCount(Builder $query): Builder
    {
        return $query->withCount(['posts', 'publishedPosts']);
    }

    /**
     * 스코프: 현재 언어로 번역된 카테고리만 조회
     */
    public function scopeTranslated(Builder $query, string $locale = null): Builder
    {
        $locale = $locale ?: app()->getLocale();
        return $query->whereHas('translations', function ($q) use ($locale) {
            $q->where('locale', $locale);
        });
    }

    /**
     * 카테고리 경로 문자열 생성 (예: "부모 카테고리 > 자식 카테고리")
     */
    public function getPathAttribute(): string
    {
        $path = [];
        $category = $this;
        
        while ($category) {
            array_unshift($path, $category->getTranslatedName());
            $category = $category->parent;
        }
        
        return implode(' > ', $path);
    }

    /**
     * 카테고리 URL 생성 (간단한 /{slug} 형태)
     */
    public function getUrlAttribute(): string
    {
        return "/{$this->slug}";
    }

    /**
     * URL 슬러그 자동 생성
     */
    public function generateSlug(): void
    {
        if (empty($this->slug)) {
            $this->slug = \Str::slug($this->name);
        }
    }

    /**
     * 하위 카테고리 포함 모든 포스트 개수
     */
    public function getTotalPostsCount(): int
    {
        $count = $this->publishedPosts()->count();
        
        foreach ($this->children as $child) {
            $count += $child->getTotalPostsCount();
        }
        
        return $count;
    }

    /**
     * 카테고리가 루트 카테고리인지 확인
     */
    public function isRoot(): bool
    {
        return is_null($this->parent_id);
    }

    /**
     * 카테고리에 자식이 있는지 확인
     */
    public function hasChildren(): bool
    {
        return $this->children()->count() > 0;
    }

    /**
     * 모델 이벤트
     */
    protected static function boot()
    {
        parent::boot();

        // 생성/수정 시 슬러그 자동 생성
        static::saving(function ($category) {
            $category->generateSlug();
        });
    }
}
