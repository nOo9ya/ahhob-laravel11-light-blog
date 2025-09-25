<?php

namespace App\Models\Ahhob;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Ahhob 블로그 테마 모델 클래스
 *
 * 블로그 테마를 관리합니다.
 * 테마별 설정, 버전 관리, 활성화 상태를 지원합니다.
 *
 * @package App\Ahhob\Models\Theme
 */
class Theme extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'version',
        'status',
        'settings',
        'author',
        'screenshot',
        'preview_url',
    ];

    /**
     * Laravel 11 새로운 캐스팅 메서드 방식
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    /**
     * 활성 상태인 테마만 조회하는 스코프
     *
     * @param Builder $query
     * @return void
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('status', 'active');
    }

    /**
     * 비활성 상태인 테마만 조회하는 스코프
     *
     * @param Builder $query
     * @return void
     */
    public function scopeInactive(Builder $query): void
    {
        $query->where('status', 'inactive');
    }

    /**
     * 슬러그로 테마 조회하는 스코프
     *
     * @param Builder $query
     * @param string $slug
     * @return void
     */
    public function scopeBySlug(Builder $query, string $slug): void
    {
        $query->where('slug', $slug);
    }

    /**
     * 테마가 활성 상태인지 확인
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * 테마가 비활성 상태인지 확인
     *
     * @return bool
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    /**
     * 테마를 활성화
     *
     * @return bool
     */
    public function activate(): bool
    {
        // 다른 모든 테마를 비활성화
        static::where('id', '!=', $this->id)->update(['status' => 'inactive']);

        // 현재 테마를 활성화
        return $this->update(['status' => 'active']);
    }

    /**
     * 테마를 비활성화
     *
     * @return bool
     */
    public function deactivate(): bool
    {
        return $this->update(['status' => 'inactive']);
    }

    /**
     * 현재 활성화된 테마 조회
     *
     * @return Theme|null
     */
    public static function getActiveTheme(): ?Theme
    {
        return static::active()->first();
    }

    /**
     * 테마 설정값 조회
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function getSetting(string $key, $default = null)
    {
        return data_get($this->settings, $key, $default);
    }

    /**
     * 테마 설정값 저장
     *
     * @param string $key
     * @param mixed $value
     * @return bool
     */
    public function setSetting(string $key, $value): bool
    {
        $settings = $this->settings ?? [];
        data_set($settings, $key, $value);

        return $this->update(['settings' => $settings]);
    }

    /**
     * 테ما 디렉토리 경로 반환
     *
     * @return string
     */
    public function getThemePathAttribute(): string
    {
        return resource_path("views/blog/themes/{$this->slug}");
    }

    /**
     * 테마 뷰 경로 반환
     *
     * @param string $view
     * @return string
     */
    public function getViewPath(string $view = ''): string
    {
        $basePath = "blog.themes.{$this->slug}";

        return $view ? "{$basePath}.{$view}" : $basePath;
    }

    /**
     * 테마 레이아웃 뷰 경로 반환
     *
     * @return string
     */
    public function getLayoutViewAttribute(): string
    {
        return $this->getViewPath('layouts.app');
    }

    /**
     * 테마가 존재하는지 확인
     *
     * @return bool
     */
    public function exists(): bool
    {
        return is_dir($this->theme_path) &&
               view()->exists($this->getViewPath('layouts.app'));
    }

    /**
     * 테마 상태 한글 라벨 반환
     *
     * @return string
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => '활성',
            'inactive' => '비활성',
            default => '알 수 없음'
        };
    }

    /**
     * 테마 상태 CSS 클래스 반환
     *
     * @return string
     */
    public function getStatusClassAttribute(): string
    {
        return match($this->status) {
            'active' => 'bg-green-100 text-green-800',
            'inactive' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    /**
     * 테마 스크린샷 URL 반환
     *
     * @return string|null
     */
    public function getScreenshotUrlAttribute(): ?string
    {
        if ($this->screenshot) {
            return asset("storage/" . $this->screenshot);
        }

        // 기본 스크린샷 경로 확인
        $defaultScreenshot = "themes/{$this->slug}/screenshot.png";
        if (file_exists(storage_path("app/public/{$defaultScreenshot}"))) {
            return asset("storage/{$defaultScreenshot}");
        }

        return null;
    }

    /**
     * 테마 미리보기 URL 반환 (포맷된)
     *
     * @return string
     */
    public function getPreviewUrlFormatted(): string
    {
        return $this->preview_url ?: route("blog.preview", ["theme" => $this->slug]);
    }
}
