<?php

namespace App\Models\Ahhob;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use App\Models\User;

/**
 * 블로그 포스트 모델
 *
 * 블로그의 개별 글을 나타내는 모델로, SEO 최적화, 다국어 지원,
 * 미디어 파일 처리, 카테고리 및 태그 분류 기능을 제공합니다.
 *
 * @package App\Models\Ahhob
 */
class Post extends Model
{
    use HasFactory;

    /**
     * 대량 할당 가능한 속성들
     * 포스트 기본 정보, SEO 메타데이터, 소셜 미디어 카드 데이터
     */
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'status',
        'published_at',
        'view_count',
        'is_featured',
        'meta_keywords',
        'meta_description',
        'og_title',
        'og_description',
        'og_image',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'category_id',
        'user_id',
    ];

    /**
     * 속성 자동 캐스팅 설정
     */
    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
    ];

    /**
     * 날짜로 처리할 속성들
     */
    protected $dates = [
        'published_at',
        'deleted_at',
    ];

    /**
     * 포스트 상태 상수
     */
    const STATUS_DRAFT = 'draft';
    const STATUS_PUBLISHED = 'published';

    /**
     * 모델 관계 매소드들
     */
    public function author(): BelongsTo
    {
        // 포스트 작성자 관계 (다:1)
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        // 포스트 카테고리 관계 (다:1)
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        // 포스트 태그 관계 (다:다)
        return $this->belongsToMany(Tag::class, 'post_tag');
    }

    /**
     * 포스트에 첨부된 미디어 파일들
     */
    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'post_media')
                    ->withPivot(['sort_order', 'usage_type', 'description'])
                    ->orderBy('post_media.sort_order');
    }

    /**
     * 포스트의 이미지들만
     */
    public function images(): BelongsToMany
    {
        return $this->media()->where('type', 'image');
    }

    /**
     * 포스트의 문서 파일들만
     */
    public function documents(): BelongsToMany
    {
        return $this->media()->where('type', 'document');
    }

    /**
     * 포스트의 대표 이미지
     */
    public function featuredImage(): BelongsToMany
    {
        return $this->media()->wherePivot('usage_type', 'featured')->limit(1);
    }

    /**
     * 포스트의 첨부파일들
     */
    public function attachments(): BelongsToMany
    {
        return $this->media()->wherePivot('usage_type', 'attachment');
    }

    /**
     * 포스트 번역 관계
     */
    public function translations(): HasMany
    {
        return $this->hasMany(PostTranslation::class);
    }

    /**
     * 특정 언어 번역 가져오기
     */
    public function translation(string $locale = null): ?PostTranslation
    {
        $locale = $locale ?: app()->getLocale();
        return $this->translations()->where('locale', $locale)->first();
    }

    /**
     * 현재 언어 번역 가져오기
     */
    public function currentTranslation(): ?PostTranslation
    {
        return $this->translation();
    }

    /**
     * 번역된 제목 가져오기
     */
    public function getTranslatedTitle(string $locale = null): string
    {
        $translation = $this->translation($locale);
        return $translation ? $translation->title : $this->title;
    }

    /**
     * 번역된 내용 가져오기
     */
    public function getTranslatedContent(string $locale = null): string
    {
        $translation = $this->translation($locale);
        return $translation ? $translation->content : $this->content;
    }

    /**
     * 번역된 요약 가져오기
     */
    public function getTranslatedExcerpt(string $locale = null): string
    {
        $translation = $this->translation($locale);
        return $translation ? ($translation->excerpt ?: $this->generateExcerpt($translation->content)) : $this->excerpt;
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
     * 쿼리 스코프 메서드들
     */
    public function scopePublished(Builder $query): Builder
    {
        // 발행된 포스트만 조회 (발행일이 현재 시간 이전)
        return $query->where('status', self::STATUS_PUBLISHED)
                    ->where('published_at', '<=', now());
    }

    public function scopeDraft(Builder $query): Builder
    {
        // 초안 상태 포스트만 조회
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        // 추천 포스트만 조회
        return $query->where('is_featured', true);
    }

    public function scopeRecent(Builder $query, int $limit = 5): Builder
    {
        // 최근 포스트 조회 (발행일 기준)
        return $query->latest('published_at')->limit($limit);
    }

    public function scopePopular(Builder $query, int $limit = 5): Builder
    {
        // 인기 포스트 조회 (조회수 기준)
        return $query->orderBy('view_count', 'desc')->limit($limit);
    }

    public function scopeByCategory(Builder $query, int $categoryId): Builder
    {
        // 특정 카테고리의 포스트만 조회
        return $query->where('category_id', $categoryId);
    }

    public function scopeByTag(Builder $query, Tag $tag): Builder
    {
        // 특정 태그가 있는 포스트만 조회
        return $query->whereHas('tags', function ($q) use ($tag) {
            $q->where('tags.id', $tag->id);
        });
    }

    public function scopeSearch(Builder $query, string $searchTerm): Builder
    {
        // 제목, 내용, 요약, 번역에서 키워드 검색
        return $query->where(function ($q) use ($searchTerm) {
            $q->where('title', 'like', "%{$searchTerm}%")
              ->orWhere('content', 'like', "%{$searchTerm}%")
              ->orWhere('excerpt', 'like', "%{$searchTerm}%")
              ->orWhereHas('translations', function ($tq) use ($searchTerm) {
                  $tq->where('title', 'like', "%{$searchTerm}%")
                     ->orWhere('content', 'like', "%{$searchTerm}%")
                     ->orWhere('excerpt', 'like', "%{$searchTerm}%");
              });
        });
    }

    /**
     * 현재 언어로 번역된 포스트만 조회
     */
    public function scopeTranslated(Builder $query, string $locale = null): Builder
    {
        $locale = $locale ?: app()->getLocale();
        return $query->whereHas('translations', function ($q) use ($locale) {
            $q->where('locale', $locale);
        });
    }

    /**
     * Accessor 및 Mutator 메서드들
     */
    public function getExcerptAttribute($value): string
    {
        // 요약이 없으면 내용에서 자동 생성
        return $value ?: $this->generateExcerpt();
    }

    public function getReadingTimeAttribute(): int
    {
        // 평균 읽기 속도(분당 200단어)로 읽는 시간 계산
        $wordCount = str_word_count(strip_tags($this->content));
        return ceil($wordCount / 200);
    }

    /**
     * 유틸리티 메서드들
     */
    public function incrementViewCount(): void
    {
        // 조회수 1 증가
        $this->increment('view_count');
    }

    public function getOgImageUrl(): ?string
    {
        // Open Graph 이미지 URL 반환 (우선순위: og_image > featured_image)
        if ($this->og_image) {
            return asset('storage/' . $this->og_image);
        }

        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }

        return null;
    }

    public function getTwitterImageUrl(): ?string
    {
        // 트위터 카드 이미지 URL 반환 (우선순위: twitter_image > og_image)
        if ($this->twitter_image) {
            return asset('storage/' . $this->twitter_image);
        }

        return $this->getOgImageUrl();
    }

    public function getFeaturedImageUrl(): ?string
    {
        // 대표 이미지 URL 반환
        return $this->featured_image ? asset('storage/' . $this->featured_image) : null;
    }

    protected function generateExcerpt(string $content = null): string
    {
        // 내용에서 요약 자동 생성 (50단어로 제한)
        $content = $content ?: $this->content;
        $content = strip_tags($content);
        return str_word_count($content) > 50
            ? implode(' ', array_slice(str_word_count($content, 1), 0, 50)) . '...'
            : $content;
    }

    public function isPublished(): bool
    {
        // 포스트가 발행 상태이고 발행일이 현재 시간 이전인지 확인
        return $this->status === self::STATUS_PUBLISHED &&
               $this->published_at &&
               $this->published_at <= now();
    }

    public function isDraft(): bool
    {
        // 포스트가 초안 상태인지 확인
        return $this->status === self::STATUS_DRAFT;
    }
}
