<?php

namespace App\Services\Ahhob;

use App\Models\Ahhob\Theme;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Http\UploadedFile;

/**
 * 고급 테마 관리 서비스
 *
 * 테마 설치, 삭제, 미리보기, 설정 관리, 라이브 전환 등을 처리합니다.
 */
class ThemeManagerService
{
    /**
     * 테마 디렉토리 경로
     */
    private const THEMES_PATH = 'resources/views/blog/themes';

    /**
     * 모든 테마 조회 (캐싱 포함)
     */
    public function getAllThemes(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('all_themes', 3600, function () {
            return Theme::orderBy('name')->get();
        });
    }

    /**
     * 활성 테마 조회 (캐싱 포함)
     */
    public function getActiveTheme(): ?Theme
    {
        return Cache::remember('active_theme', 3600, function () {
            return Theme::where('status', 'active')->first();
        });
    }

    /**
     * 테마 활성화
     */
    public function activateTheme(string $slug): array
    {
        try {
            // 현재 활성 테마 비활성화
            Theme::where('status', 'active')->update(['status' => 'inactive']);

            // 새 테마 활성화
            $theme = Theme::where('slug', $slug)->first();
            if (!$theme) {
                return ['success' => false, 'message' => '테마를 찾을 수 없습니다.'];
            }

            $theme->update(['status' => 'active']);

            // 테마 파일 검증
            $validation = $this->validateThemeFiles($slug);
            if (!$validation['valid']) {
                return [
                    'success' => false,
                    'message' => '테마 파일이 누락되었습니다: ' . implode(', ', $validation['missing'])
                ];
            }

            // 캐시 클리어
            $this->clearThemeCache();

            // 테마 설정 적용
            $this->applyThemeSettings($theme);

            return [
                'success' => true,
                'message' => "'{$theme->name}' 테마가 활성화되었습니다.",
                'theme' => $theme
            ];

        } catch (\Exception $e) {
            logger()->error('Theme activation failed', [
                'slug' => $slug,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => '테마 활성화 중 오류가 발생했습니다: ' . $e->getMessage()
            ];
        }
    }

    /**
     * 테마 미리보기 URL 생성
     */
    public function getPreviewUrl(string $slug): string
    {
        return route('blog.preview', ['theme' => $slug]);
    }

    /**
     * 테마 파일 검증
     */
    public function validateThemeFiles(string $slug): array
    {
        $requiredFiles = [
            'app.blade.php',
            'home.blade.php',
            'posts.blade.php',
            'post.blade.php',
        ];

        $optionalFiles = [
            'search.blade.php',
            'category.blade.php',
            'tag.blade.php',
            '404.blade.php',
        ];

        $themePath = resource_path(self::THEMES_PATH . '/' . $slug);
        $missing = [];
        $present = [];

        foreach ($requiredFiles as $file) {
            $filePath = $themePath . '/' . $file;
            if (File::exists($filePath)) {
                $present[] = $file;
            } else {
                $missing[] = $file;
            }
        }

        foreach ($optionalFiles as $file) {
            $filePath = $themePath . '/' . $file;
            if (File::exists($filePath)) {
                $present[] = $file;
            }
        }

        return [
            'valid' => empty($missing),
            'missing' => $missing,
            'present' => $present,
            'completion' => count($present) / (count($requiredFiles) + count($optionalFiles)) * 100
        ];
    }

    /**
     * 테마 설정 업데이트
     */
    public function updateThemeSettings(string $slug, array $settings): array
    {
        try {
            $theme = Theme::where('slug', $slug)->first();
            if (!$theme) {
                return ['success' => false, 'message' => '테마를 찾을 수 없습니다.'];
            }

            // 설정 병합 (기존 설정 유지)
            $currentSettings = $theme->settings ?? [];
            $mergedSettings = array_merge_recursive($currentSettings, $settings);

            $theme->update(['settings' => $mergedSettings]);

            // 활성 테마인 경우 즉시 적용
            if ($theme->status === 'active') {
                $this->applyThemeSettings($theme);
            }

            $this->clearThemeCache();

            return [
                'success' => true,
                'message' => '테마 설정이 업데이트되었습니다.',
                'settings' => $mergedSettings
            ];

        } catch (\Exception $e) {
            logger()->error('Theme settings update failed', [
                'slug' => $slug,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => '설정 업데이트 중 오류가 발생했습니다: ' . $e->getMessage()
            ];
        }
    }

    /**
     * 새 테마 설치
     */
    public function installTheme(UploadedFile $file): array
    {
        try {
            // ZIP 파일 압축 해제
            $extractPath = storage_path('app/temp/theme_install');
            File::makeDirectory($extractPath, 0755, true, true);

            $zip = new \ZipArchive;
            if ($zip->open($file->getRealPath()) === TRUE) {
                $zip->extractTo($extractPath);
                $zip->close();
            } else {
                return ['success' => false, 'message' => 'ZIP 파일을 열 수 없습니다.'];
            }

            // theme.json 설정 파일 읽기
            $configFile = $extractPath . '/theme.json';
            if (!File::exists($configFile)) {
                return ['success' => false, 'message' => 'theme.json 설정 파일이 없습니다.'];
            }

            $config = json_decode(File::get($configFile), true);
            if (!$config) {
                return ['success' => false, 'message' => 'theme.json 파일이 유효하지 않습니다.'];
            }

            // 필수 설정 검증
            $requiredFields = ['name', 'slug', 'version', 'author'];
            foreach ($requiredFields as $field) {
                if (!isset($config[$field])) {
                    return ['success' => false, 'message' => "필수 필드가 없습니다: {$field}"];
                }
            }

            // 테마 중복 확인
            if (Theme::where('slug', $config['slug'])->exists()) {
                return ['success' => false, 'message' => '이미 설치된 테마입니다.'];
            }

            // 테마 파일 복사
            $themeDestination = resource_path(self::THEMES_PATH . '/' . $config['slug']);
            File::copyDirectory($extractPath, $themeDestination);

            // 데이터베이스에 테마 등록
            $theme = Theme::create([
                'name' => $config['name'],
                'slug' => $config['slug'],
                'description' => $config['description'] ?? '',
                'version' => $config['version'],
                'author' => $config['author'],
                'status' => 'inactive',
                'settings' => $config['settings'] ?? [],
                'screenshot' => $config['screenshot'] ?? null,
            ]);

            // 임시 파일 정리
            File::deleteDirectory($extractPath);

            $this->clearThemeCache();

            return [
                'success' => true,
                'message' => "'{$theme->name}' 테마가 설치되었습니다.",
                'theme' => $theme
            ];

        } catch (\Exception $e) {
            logger()->error('Theme installation failed', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => '테마 설치 중 오류가 발생했습니다: ' . $e->getMessage()
            ];
        }
    }

    /**
     * 테마 삭제
     */
    public function deleteTheme(string $slug): array
    {
        try {
            $theme = Theme::where('slug', $slug)->first();
            if (!$theme) {
                return ['success' => false, 'message' => '테마를 찾을 수 없습니다.'];
            }

            // 활성 테마는 삭제 불가
            if ($theme->status === 'active') {
                return ['success' => false, 'message' => '활성 테마는 삭제할 수 없습니다.'];
            }

            // 기본 테마는 삭제 불가
            if ($slug === 'default') {
                return ['success' => false, 'message' => '기본 테마는 삭제할 수 없습니다.'];
            }

            // 테마 파일 삭제
            $themePath = resource_path(self::THEMES_PATH . '/' . $slug);
            if (File::exists($themePath)) {
                File::deleteDirectory($themePath);
            }

            // 데이터베이스에서 삭제
            $theme->delete();

            $this->clearThemeCache();

            return [
                'success' => true,
                'message' => "'{$theme->name}' 테마가 삭제되었습니다."
            ];

        } catch (\Exception $e) {
            logger()->error('Theme deletion failed', [
                'slug' => $slug,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => '테마 삭제 중 오류가 발생했습니다: ' . $e->getMessage()
            ];
        }
    }

    /**
     * 테마 백업
     */
    public function backupTheme(string $slug): array
    {
        try {
            $theme = Theme::where('slug', $slug)->first();
            if (!$theme) {
                return ['success' => false, 'message' => '테마를 찾을 수 없습니다.'];
            }

            $themePath = resource_path(self::THEMES_PATH . '/' . $slug);
            if (!File::exists($themePath)) {
                return ['success' => false, 'message' => '테마 파일을 찾을 수 없습니다.'];
            }

            // 백업 디렉토리 생성
            $backupDir = storage_path('app/theme_backups');
            File::makeDirectory($backupDir, 0755, true, true);

            // 백업 파일명 생성
            $backupFileName = $slug . '_' . date('Y-m-d_H-i-s') . '.zip';
            $backupPath = $backupDir . '/' . $backupFileName;

            // ZIP 파일 생성
            $zip = new \ZipArchive;
            if ($zip->open($backupPath, \ZipArchive::CREATE) === TRUE) {
                // 테마 파일들 추가
                $files = File::allFiles($themePath);
                foreach ($files as $file) {
                    $relativePath = str_replace($themePath . '/', '', $file->getPathname());
                    $zip->addFile($file->getPathname(), $relativePath);
                }

                // theme.json 설정 파일 추가
                $themeConfig = [
                    'name' => $theme->name,
                    'slug' => $theme->slug,
                    'description' => $theme->description,
                    'version' => $theme->version,
                    'author' => $theme->author,
                    'settings' => $theme->settings,
                    'exported_at' => now()->toISOString(),
                ];
                $zip->addFromString('theme.json', json_encode($themeConfig, JSON_PRETTY_PRINT));

                $zip->close();

                return [
                    'success' => true,
                    'message' => '테마가 백업되었습니다.',
                    'backup_file' => $backupFileName,
                    'backup_path' => $backupPath,
                    'download_url' => route('admin.themes.download-backup', ['file' => $backupFileName])
                ];

            } else {
                return ['success' => false, 'message' => 'ZIP 파일을 생성할 수 없습니다.'];
            }

        } catch (\Exception $e) {
            logger()->error('Theme backup failed', [
                'slug' => $slug,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => '테마 백업 중 오류가 발생했습니다: ' . $e->getMessage()
            ];
        }
    }

    /**
     * 테마 설정 적용
     */
    private function applyThemeSettings(Theme $theme): void
    {
        $settings = $theme->settings ?? [];

        // CSS 변수 설정
        if (isset($settings['colors'])) {
            $this->generateThemeCSS($theme, $settings['colors']);
        }

        // View 데이터 공유
        View::share('activeTheme', $theme);
        View::share('themeSettings', $settings);
    }

    /**
     * 테마 CSS 생성
     */
    private function generateThemeCSS(Theme $theme, array $colors): void
    {
        $css = ":root {\n";
        foreach ($colors as $name => $value) {
            $cssVar = '--theme-' . str_replace('_', '-', $name);
            $css .= "  {$cssVar}: {$value};\n";
        }
        $css .= "}\n";

        // CSS 파일 저장
        $cssPath = public_path("css/themes/{$theme->slug}.css");
        File::ensureDirectoryExists(dirname($cssPath));
        File::put($cssPath, $css);
    }

    /**
     * 테마 캐시 클리어
     */
    private function clearThemeCache(): void
    {
        Cache::forget('active_theme');
        Cache::forget('all_themes');

        // 뷰 캐시도 클리어
        if (app()->environment('production')) {
            Cache::tags(['views', 'themes'])->flush();
        }
    }

    /**
     * 테마 통계 정보
     */
    public function getThemeStats(): array
    {
        $themes = $this->getAllThemes();

        return [
            'total' => $themes->count(),
            'active' => $themes->where('status', 'active')->count(),
            'inactive' => $themes->where('status', 'inactive')->count(),
            'most_recent' => $themes->sortByDesc('created_at')->first()?->name,
            'disk_usage' => $this->calculateThemesDiskUsage(),
        ];
    }

    /**
     * 테마 디스크 사용량 계산
     */
    private function calculateThemesDiskUsage(): string
    {
        $themesPath = resource_path(self::THEMES_PATH);
        $size = 0;

        if (File::exists($themesPath)) {
            $files = File::allFiles($themesPath);
            foreach ($files as $file) {
                $size += $file->getSize();
            }
        }

        return $this->formatBytes($size);
    }

    /**
     * 바이트를 읽기 쉬운 형태로 변환
     */
    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $unitIndex = 0;

        while ($bytes >= 1024 && $unitIndex < count($units) - 1) {
            $bytes /= 1024;
            $unitIndex++;
        }

        return round($bytes, 2) . ' ' . $units[$unitIndex];
    }
}