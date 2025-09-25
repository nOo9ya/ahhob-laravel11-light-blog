<?php

namespace Database\Seeders;

use App\Models\Ahhob\BlogSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 댓글 시스템 기본 설정
        BlogSetting::setCommentSettings([
            'enabled' => true,                    // 댓글 기능 활성화
            'allow_anonymous' => true,            // 익명 댓글 허용
            'require_approval' => true,           // 승인 필요
            'max_depth' => 2,                     // 대댓글 최대 깊이
            'auto_approve_registered' => true,    // 등록 사용자 자동 승인
            'spam_filter_level' => 'medium',      // 스팸 필터 강도 (low, medium, high)
            'notification_email' => true,         // 새 댓글 이메일 알림
            'show_email' => false,                // 댓글 작성자 이메일 공개
            'show_website' => true,               // 웹사이트 URL 표시
            'allow_html' => false,                // HTML 태그 허용
            'max_comment_length' => 1000,         // 댓글 최대 길이
            'allowed_html_tags' => '<b><i><u><em><strong><a>', // 허용 HTML 태그
            'blocked_words' => ['스팸', 'spam', '광고'], // 금지 단어 목록
            'auto_close_days' => 30,              // 포스트별 댓글 자동 닫기 (일)
        ]);

        // 블로그 기본 정보 설정
        BlogSetting::setBlogInfo([
            'title' => config('app.name', 'Laravel Blog'),
            'description' => 'A lightweight and fast Laravel blog system',
            'keywords' => 'blog, laravel, php, lightweight',
            'author' => 'Blog Administrator',
            'timezone' => 'Asia/Seoul',
            'posts_per_page' => 12,
            'date_format' => 'Y-m-d',
            'time_format' => 'H:i',
            'language' => 'ko',
            'excerpt_length' => 150,
        ]);

        // SEO 설정
        BlogSetting::set('seo_settings', [
            'meta_description' => 'A modern, lightweight Laravel blog system',
            'meta_keywords' => 'blog, laravel, cms, php',
            'og_image' => '/images/default-og-image.jpg',
            'twitter_card' => 'summary_large_image',
            'google_analytics_id' => '',
            'google_search_console' => '',
            'robots_txt_custom' => '',
        ], 'seo', 'SEO 및 소셜 미디어 설정');

        // 이메일 알림 설정
        BlogSetting::set('notification_settings', [
            'admin_email' => config('mail.from.address'),
            'new_comment_notification' => true,
            'new_post_notification' => false,
            'system_notification' => true,
            'email_template' => 'default',
        ], 'notifications', '이메일 알림 설정');

        // 보안 설정
        BlogSetting::set('security_settings', [
            'enable_captcha' => false,
            'captcha_provider' => 'recaptcha',
            'login_attempts_limit' => 5,
            'login_lockout_duration' => 15, // 분
            'enable_2fa' => false,
            'session_timeout' => 120, // 분
        ], 'security', '보안 및 인증 설정');

        $this->command->info('블로그 기본 설정이 생성되었습니다.');
    }
}
