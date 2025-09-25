<?php

namespace App\Models\Ahhob;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * 카테고리 번역 모델
 */
class CategoryTranslation extends Model
{
    protected $fillable = [
        'category_id',
        'locale',
        'name',
        'description',
    ];

    /**
     * 카테고리 관계
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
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
