<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ahhob\Theme;

/**
 * 테마 시더
 *
 * 기본 테마(default)를 데이터베이스에 생성합니다.
 */
class ThemeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 기본 테마 생성 또는 업데이트
        Theme::updateOrCreate(
            ['slug' => 'default'],
            [
                'name' => 'Default Theme',
                'description' => 'Ahhob 블로그의 기본 테마입니다. 깔끔하고 반응형 디자인으로 모든 디바이스에서 완벽하게 작동합니다.',
                'version' => '1.0.0',
                'status' => 'active',
                'author' => 'Ahhob Team',
                'settings' => [
                    // 색상 설정
                    'colors' => [
                        'primary' => '#3B82F6', // blue-500
                        'secondary' => '#6B7280', // gray-500
                        'accent' => '#10B981', // emerald-500
                        'background' => '#FFFFFF',
                        'text' => '#111827', // gray-900
                    ],
                    // 타이포그래피
                    'typography' => [
                        'font_family' => 'Inter, sans-serif',
                        'heading_font' => 'Inter, sans-serif',
                        'font_size_base' => '16px',
                        'line_height' => '1.6',
                    ],
                    // 레이아웃
                    'layout' => [
                        'container_width' => '1200px',
                        'sidebar_width' => '300px',
                        'header_sticky' => true,
                        'footer_sticky' => false,
                    ],
                    // 블로그 설정
                    'blog' => [
                        'posts_per_page' => 12,
                        'show_excerpt' => true,
                        'show_reading_time' => true,
                        'show_author' => true,
                        'show_tags' => true,
                        'show_share_buttons' => true,
                    ],
                    // SEO 설정
                    'seo' => [
                        'meta_title_suffix' => ' - Ahhob Blog',
                        'meta_description_length' => 155,
                        'open_graph_enabled' => true,
                        'twitter_card_enabled' => true,
                    ],
                    // 기능
                    'features' => [
                        'dark_mode' => true,
                        'search' => true,
                        'comments' => true,
                        'social_share' => true,
                        'newsletter' => false,
                    ],
                ],
                'screenshot' => '/images/themes/default-screenshot.png',
                'preview_url' => '/',
            ]
        );

        $this->command->info('✅ Default theme created successfully!');
    }
}
