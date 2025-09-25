<?php

namespace App\Models\Ahhob;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class BlogSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'category',
        'description',
        'is_active',
    ];

    protected $casts = [
        'value' => 'array',
        'is_active' => 'boolean',
    ];

    protected static $settings_cache = [];

    public static function get(string $key, $default = null)
    {
        if (isset(static::$settings_cache[$key])) {
            return static::$settings_cache[$key];
        }

        try {
            $setting = Cache::remember("blog_setting_{$key}", 3600, function () use ($key) {
                return static::where('key', $key)
                    ->where('is_active', true)
                    ->first();
            });
        } catch (\Exception $e) {
            // Redis 연결 실패 시 직접 DB 조회
            $setting = static::where('key', $key)
                ->where('is_active', true)
                ->first();
        }

        $value = $setting ? $setting->value : $default;
        static::$settings_cache[$key] = $value;

        return $value;
    }

    public static function set(string $key, $value, string $category = 'general', string $description = null): void
    {
        static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'category' => $category,
                'description' => $description,
                'is_active' => true,
            ]
        );

        try {
            Cache::forget("blog_setting_{$key}");
        } catch (\Exception $e) {
            // Redis 연결 실패 시 무시
        }
        unset(static::$settings_cache[$key]);
    }

    public static function getCommentSettings(): array
    {
        return static::get('comment_settings', [
            'enabled' => true,
            'allow_anonymous' => true,
            'require_approval' => true,
            'max_depth' => 2,
            'auto_approve_registered' => true,
            'spam_filter_level' => 'medium',
            'notification_email' => true,
            'show_email' => false,
            'show_website' => true,
            'allow_html' => false,
            'max_comment_length' => 1000,
        ]);
    }

    public static function setCommentSettings(array $settings): void
    {
        static::set('comment_settings', $settings, 'comments', '댓글 시스템 설정');
    }

    public static function getBlogInfo(): array
    {
        return static::get('blog_info', [
            'title' => config('app.name', 'Laravel Blog'),
            'description' => 'A lightweight Laravel blog',
            'keywords' => 'blog, laravel, php',
            'author' => 'Admin',
            'timezone' => 'Asia/Seoul',
            'posts_per_page' => 10,
            'date_format' => 'Y-m-d',
            'time_format' => 'H:i',
        ]);
    }

    public static function setBlogInfo(array $info): void
    {
        static::set('blog_info', $info, 'general', '블로그 기본 정보');
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
