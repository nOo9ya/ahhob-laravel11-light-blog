<?php

namespace App\Models\Ahhob;

use App\Models\Ahhob\Post;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

/**
 * Ahhob 블로그 태그 모델 클래스
 *
 * 블로그 게시글의 태그 시스템을 관리합니다.
 * 포스트와 다대다 관계를 가지며, 색상 코드를 지원하여 시각적 구분이 가능합니다.
 * 다국어 지원을 통해 언어별 태그 번역을 제공합니다.
 *
 * @package App\Ahhob\Models\Blog
 */
class Tag extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * 대량 할당 가능한 속성들
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'color',
    ];

    /**
     * Laravel 11 새로운 캐스팅 메서드 방식
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            //
        ];
    }

    /**
     * 태그와 포스트들의 관계 (다대다)
     */
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class)->withTimestamps();
    }

    /**
     * 태그 번역 관계
     */
    public function translations(): HasMany
    {
        return $this->hasMany(TagTranslation::class);
    }

    /**
     * 특정 언어 번역 가져오기
     */
    public function translation(string $locale = null): ?TagTranslation
    {
        $locale = $locale ?: app()->getLocale();
        return $this->translations()->where('locale', $locale)->first();
    }

    /**
     * 현재 언어 번역 가져오기
     */
    public function currentTranslation(): ?TagTranslation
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
     * 인기 태그 조회 스코프 (포스트 수 기준)
     */
    public function scopePopular(Builder $query, int $limit = 10): Builder
    {
        return $query->withCount('posts')
                      ->orderBy('posts_count', 'desc')
                      ->limit($limit);
    }

    /**
     * 이름순 정렬 스코프
     */
    public function scopeAlphabetical(Builder $query): Builder
    {
        return $query->orderBy('name');
    }

    /**
     * 발행된 포스트가 있는 태그만 조회하는 스코프
     */
    public function scopeWithPublishedPosts(Builder $query): Builder
    {
        return $query->whereHas('posts', function ($postQuery) {
            $postQuery->published();
        });
    }

    /**
     * 현재 언어로 번역된 태그만 조회
     */
    public function scopeTranslated(Builder $query, string $locale = null): Builder
    {
        $locale = $locale ?: app()->getLocale();
        return $query->whereHas('translations', function ($q) use ($locale) {
            $q->where('locale', $locale);
        });
    }

    /**
     * 태그 색상 반환 (기본값 포함)
     */
    public function getColorAttribute(): string
    {
        return $this->attributes['color'] ?: '#6366f1';
    }

    /**
     * 발행된 포스트 수 반환
     */
    public function getPublishedPostsCountAttribute(): int
    {
        return $this->posts()->published()->count();
    }

    /**
     * 태그 URL 반환
     */
    public function getUrlAttribute(): string
    {
        return route('ahhob.posts.by-tag', $this->slug);
    }

    /**
     * 태그를 배지 형태로 HTML 반환
     */
    public function toBadge(): string
    {
        $color = $this->color;
        $name = $this->getTranslatedName();
        return "<span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium\" style=\"background-color: {$color}20; color: {$color};\">
                    {$name}
                </span>";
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
     * 모델 이벤트
     */
    protected static function boot()
    {
        parent::boot();

        // 생성/수정 시 슬러그 자동 생성
        static::saving(function ($tag) {
            $tag->generateSlug();
        });
    }
}
