<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Http\Controllers\Ahhob\AhhobController;
use App\Models\Ahhob\BlogSetting;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CommentSettingController extends AhhobController
{
    public function index()
    {
        $commentSettings = BlogSetting::getCommentSettings();
        $blogInfo = BlogSetting::getBlogInfo();

        return view('admin.settings.comments', compact('commentSettings', 'blogInfo'));
    }

    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'enabled' => 'boolean',
            'allow_anonymous' => 'boolean',
            'require_approval' => 'boolean',
            'max_depth' => 'integer|min:0|max:5',
            'auto_approve_registered' => 'boolean',
            'spam_filter_level' => 'in:low,medium,high',
            'notification_email' => 'boolean',
            'show_email' => 'boolean',
            'show_website' => 'boolean',
            'allow_html' => 'boolean',
            'max_comment_length' => 'integer|min:100|max:5000',
            'allowed_html_tags' => 'string|nullable',
            'blocked_words' => 'array',
            'auto_close_days' => 'integer|min:0|max:365',
        ]);

        try {
            BlogSetting::setCommentSettings($request->all());

            return response()->json([
                'success' => true,
                'message' => '댓글 설정이 성공적으로 저장되었습니다.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '댓글 설정 저장 중 오류가 발생했습니다: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getSettings(): JsonResponse
    {
        try {
            $settings = BlogSetting::getCommentSettings();

            return response()->json([
                'success' => true,
                'settings' => $settings,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '설정 조회 중 오류가 발생했습니다: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function reset(): JsonResponse
    {
        try {
            // 기본 설정으로 리셋
            $defaultSettings = [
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
                'allowed_html_tags' => '<b><i><u><em><strong><a>',
                'blocked_words' => ['스팸', 'spam', '광고'],
                'auto_close_days' => 30,
            ];

            BlogSetting::setCommentSettings($defaultSettings);

            return response()->json([
                'success' => true,
                'message' => '댓글 설정이 기본값으로 초기화되었습니다.',
                'settings' => $defaultSettings,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '설정 초기화 중 오류가 발생했습니다: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function testSettings(Request $request): JsonResponse
    {
        // 댓글 설정의 유효성을 테스트
        $settings = $request->all();

        $issues = [];

        // 익명 댓글이 허용되지 않는데 승인이 필요한 경우
        if (!$settings['allow_anonymous'] && $settings['require_approval']) {
            $issues[] = '익명 댓글이 비활성화되어 있으면 승인 시스템이 필요하지 않을 수 있습니다.';
        }

        // 대댓글 깊이가 너무 깊은 경우
        if ($settings['max_depth'] > 3) {
            $issues[] = '대댓글 깊이가 3단계를 초과하면 UI가 복잡해질 수 있습니다.';
        }

        // HTML 허용 시 보안 경고
        if ($settings['allow_html'] && empty($settings['allowed_html_tags'])) {
            $issues[] = 'HTML이 허용되어 있지만 허용 태그가 설정되지 않았습니다. 보안 위험이 있을 수 있습니다.';
        }

        return response()->json([
            'success' => true,
            'issues' => $issues,
            'score' => max(0, 100 - (count($issues) * 20)), // 간단한 점수 계산
        ]);
    }
}
