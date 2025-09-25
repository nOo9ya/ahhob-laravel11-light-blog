<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Http\Controllers\Ahhob\AhhobController;
use App\Models\Ahhob\Theme;
use App\Services\Ahhob\ThemeManagerService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;

/**
 * Ahhob 관리자 테마 컨트롤러
 *
 * 고급 테마 관리 기능을 제공합니다.
 * ThemeManagerService를 사용하여 테마 설치, 백업, 설정 관리 등을 처리합니다.
 */
class ThemeController extends AhhobController
{
    protected ThemeManagerService $themeManager;

    public function __construct(ThemeManagerService $themeManager)
    {
        parent::__construct();
        $this->themeManager = $themeManager;
    }

    /**
     * 테마 목록 표시 (관리자)
     */
    public function index(): View
    {
        $themes = $this->themeManager->getAllThemes();
        $activeTheme = $this->themeManager->getActiveTheme();
        $stats = $this->themeManager->getThemeStats();

        return view('admin.themes.index', compact('themes', 'activeTheme', 'stats'));
    }

    /**
     * 테마 상세 정보 표시
     */
    public function show(string $slug): View
    {
        $theme = Theme::where('slug', $slug)->firstOrFail();
        $validation = $this->themeManager->validateThemeFiles($slug);
        
        return view('admin.themes.show', compact('theme', 'validation'));
    }

    /**
     * 테마 활성화
     */
    public function activate(string $slug): RedirectResponse
    {
        $result = $this->themeManager->activateTheme($slug);
        
        if ($result['success']) {
            return back()->with('success', $result['message']);
        }
        
        return back()->with('error', $result['message']);
    }

    /**
     * 테마 설정 페이지 표시
     */
    public function settings(string $slug): View
    {
        $theme = Theme::where('slug', $slug)->firstOrFail();
        return view('admin.themes.settings', compact('theme'));
    }

    /**
     * 테마 설정 업데이트
     */
    public function updateSettings(Request $request, string $slug): RedirectResponse
    {
        $settings = $request->input('settings', []);
        $result = $this->themeManager->updateThemeSettings($slug, $settings);
        
        if ($result['success']) {
            return back()->with('success', $result['message']);
        }
        
        return back()->with('error', $result['message']);
    }

    /**
     * 테마 미리보기 URL 생성
     */
    public function preview(string $slug): JsonResponse
    {
        $theme = Theme::where('slug', $slug)->first();
        
        if (!$theme) {
            return response()->json([
                'success' => false,
                'message' => '테마를 찾을 수 없습니다.'
            ], 404);
        }

        $validation = $this->themeManager->validateThemeFiles($slug);
        
        if (!$validation['valid']) {
            return response()->json([
                'success' => false,
                'message' => '테마 파일이 누락되었습니다: ' . implode(', ', $validation['missing'])
            ], 400);
        }

        return response()->json([
            'success' => true,
            'preview_url' => $this->themeManager->getPreviewUrl($slug),
            'theme' => [
                'name' => $theme->name,
                'description' => $theme->description,
                'version' => $theme->version,
                'author' => $theme->author,
                'screenshot' => $theme->screenshot,
                'completion' => $validation['completion'],
            ]
        ]);
    }

    /**
     * 테마 업로드 및 설치
     */
    public function upload(): View
    {
        return view('admin.themes.upload');
    }

    /**
     * 테마 설치 처리
     */
    public function install(Request $request): RedirectResponse
    {
        $request->validate([
            'theme_file' => 'required|file|mimes:zip|max:10240', // 10MB 최대
        ]);

        $result = $this->themeManager->installTheme($request->file('theme_file'));
        
        if ($result['success']) {
            return redirect()->route('admin.themes.index')->with('success', $result['message']);
        }
        
        return back()->with('error', $result['message']);
    }

    /**
     * 테마 삭제
     */
    public function destroy(string $slug): RedirectResponse
    {
        $result = $this->themeManager->deleteTheme($slug);
        
        if ($result['success']) {
            return back()->with('success', $result['message']);
        }
        
        return back()->with('error', $result['message']);
    }

    /**
     * 테마 백업
     */
    public function backup(string $slug): RedirectResponse
    {
        $result = $this->themeManager->backupTheme($slug);
        
        if ($result['success']) {
            return back()->with('success', $result['message']);
        }
        
        return back()->with('error', $result['message']);
    }

    /**
     * 백업 파일 다운로드
     */
    public function downloadBackup(string $file)
    {
        $backupPath = storage_path('app/theme_backups/' . $file);
        
        if (!file_exists($backupPath)) {
            abort(404, '백업 파일을 찾을 수 없습니다.');
        }
        
        return response()->download($backupPath);
    }

    /**
     * 테마 파일 검증
     */
    public function validate(string $slug): JsonResponse
    {
        $validation = $this->themeManager->validateThemeFiles($slug);
        
        return response()->json([
            'success' => true,
            'validation' => $validation
        ]);
    }

    /**
     * 테마 설정 초기화
     */
    public function resetSettings(string $slug): RedirectResponse
    {
        $theme = Theme::where('slug', $slug)->firstOrFail();
        
        // 기본 설정으로 초기화
        $defaultSettings = $this->getDefaultSettings();
        $result = $this->themeManager->updateThemeSettings($slug, $defaultSettings);
        
        if ($result['success']) {
            return back()->with('success', '테마 설정이 기본값으로 초기화되었습니다.');
        }
        
        return back()->with('error', $result['message']);
    }

    /**
     * 기본 테마 설정 반환
     */
    private function getDefaultSettings(): array
    {
        return [
            'colors' => [
                'primary' => '#3B82F6',
                'secondary' => '#6B7280',
                'accent' => '#10B981',
                'background' => '#FFFFFF',
                'text' => '#111827',
            ],
            'typography' => [
                'font_family' => 'Inter, sans-serif',
                'heading_font' => 'Inter, sans-serif',
                'font_size_base' => '16px',
                'line_height' => '1.6',
            ],
            'layout' => [
                'container_width' => '1200px',
                'sidebar_width' => '300px',
                'header_sticky' => true,
                'footer_sticky' => false,
            ],
            'blog' => [
                'posts_per_page' => 12,
                'show_excerpt' => true,
                'show_reading_time' => true,
                'show_author' => true,
                'show_tags' => true,
                'show_share_buttons' => true,
            ],
            'seo' => [
                'meta_title_suffix' => ' - Ahhob Blog',
                'meta_description_length' => 155,
                'open_graph_enabled' => true,
                'twitter_card_enabled' => true,
            ],
            'features' => [
                'dark_mode' => true,
                'search' => true,
                'comments' => true,
                'social_share' => true,
                'newsletter' => false,
            ],
        ];
    }
}
