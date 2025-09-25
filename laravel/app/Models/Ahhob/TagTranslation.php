<?php

namespace App\Models\Ahhob;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * 태그 번역 모델
 */
class TagTranslation extends Model
{
    protected $fillable = [
        'tag_id',
        'locale',
        'name',
        'description',
    ];

    /**
     * 태그 관계
     */
    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class);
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
