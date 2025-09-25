<?php

namespace App\Models\Ahhob;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * 포스트 번역 모델
 * 
 * 포스트의 다국어 번역 데이터를 관리합니다.
 */
class PostTranslation extends Model
{
    protected $fillable = [
        'post_id',
        'locale',
        'title',
        'content',
        'excerpt',
        'meta_title',
        'meta_description',
        'og_title',
        'og_description',
        'twitter_title',
        'twitter_description',
    ];

    /**
     * 포스트 관계
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * 로케일별 스코프
     */
    public function scopeLocale($query, string $locale)
    {
        return $query->where('locale', $locale);
    }

    /**
     * 현재 언어 스코프
     */
    public function scopeCurrentLocale($query)
    {
        return $query->where('locale', app()->getLocale());
    }
}
