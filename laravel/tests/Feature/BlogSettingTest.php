<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\BlogSetting;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Cache;

class BlogSettingTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        
        // 관리자 역할 생성
        Role::create(['name' => 'admin']);
        
        // 테스트용 관리자 사용자 생성
        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    /** @test */
    public function 관리자는_블로그_설정_페이지를_볼_수_있다()
    {
        // When: 관리자가 블로그 설정 페이지에 접근
        $response = $this->actingAs($this->admin)->get('/admin/settings');

        // Then: 성공적으로 응답
        $response->assertStatus(200);
        $response->assertViewIs('admin.settings.index');
        $response->assertViewHas('settings');
    }

    /** @test */
    public function 블로그_기본_설정을_업데이트할_수_있다()
    {
        // When: 관리자가 기본 설정을 업데이트
        $settingsData = [
            'site_name' => '새로운 블로그 이름',
            'site_description' => '새로운 블로그 설명',
            'site_url' => 'https://newblog.com',
            'admin_email' => 'admin@newblog.com',
            'timezone' => 'Asia/Seoul',
            'language' => 'ko',
        ];

        $response = $this->actingAs($this->admin)
                         ->put('/admin/settings/general', $settingsData);

        // Then: 설정이 업데이트됨
        $response->assertRedirect();
        $this->assertDatabaseHas('blog_settings', [
            'key' => 'site_name',
            'value' => '새로운 블로그 이름',
        ]);
        $this->assertDatabaseHas('blog_settings', [
            'key' => 'site_description',
            'value' => '새로운 블로그 설명',
        ]);
    }

    /** @test */
    public function 댓글_설정을_업데이트할_수_있다()
    {
        // When: 관리자가 댓글 설정을 업데이트
        $commentSettings = [
            'comments_enabled' => true,
            'comment_moderation' => 'manual',
            'anonymous_comments' => false,
            'comment_max_length' => 1000,
            'comment_spam_threshold' => 70,
        ];

        $response = $this->actingAs($this->admin)
                         ->put('/admin/settings/comments', $commentSettings);

        // Then: 댓글 설정이 업데이트됨
        $response->assertRedirect();
        $this->assertDatabaseHas('blog_settings', [
            'key' => 'comments_enabled',
            'value' => '1',
        ]);
        $this->assertDatabaseHas('blog_settings', [
            'key' => 'comment_moderation',
            'value' => 'manual',
        ]);
    }

    /** @test */
    public function SEO_설정을_업데이트할_수_있다()
    {
        // When: 관리자가 SEO 설정을 업데이트
        $seoSettings = [
            'meta_title' => '새로운 메타 제목',
            'meta_description' => '새로운 메타 설명',
            'meta_keywords' => 'laravel, 블로그, php',
            'robots_txt' => "User-agent: *\nDisallow: /admin",
            'google_analytics_id' => 'GA-123456789',
            'google_search_console' => 'google-site-verification=abc123',
        ];

        $response = $this->actingAs($this->admin)
                         ->put('/admin/settings/seo', $seoSettings);

        // Then: SEO 설정이 업데이트됨
        $response->assertRedirect();
        $this->assertDatabaseHas('blog_settings', [
            'key' => 'meta_title',
            'value' => '새로운 메타 제목',
        ]);
        $this->assertDatabaseHas('blog_settings', [
            'key' => 'google_analytics_id',
            'value' => 'GA-123456789',
        ]);
    }

    /** @test */
    public function 소셜_미디어_설정을_업데이트할_수_있다()
    {
        // When: 관리자가 소셜 미디어 설정을 업데이트
        $socialSettings = [
            'facebook_url' => 'https://facebook.com/myblog',
            'twitter_url' => 'https://twitter.com/myblog',
            'instagram_url' => 'https://instagram.com/myblog',
            'youtube_url' => 'https://youtube.com/myblog',
            'github_url' => 'https://github.com/myblog',
        ];

        $response = $this->actingAs($this->admin)
                         ->put('/admin/settings/social', $socialSettings);

        // Then: 소셜 미디어 설정이 업데이트됨
        $response->assertRedirect();
        $this->assertDatabaseHas('blog_settings', [
            'key' => 'facebook_url',
            'value' => 'https://facebook.com/myblog',
        ]);
        $this->assertDatabaseHas('blog_settings', [
            'key' => 'twitter_url',
            'value' => 'https://twitter.com/myblog',
        ]);
    }

    /** @test */
    public function 보안_설정을_업데이트할_수_있다()
    {
        // When: 관리자가 보안 설정을 업데이트
        $securitySettings = [
            'two_factor_required' => true,
            'password_min_length' => 12,
            'login_attempts_limit' => 5,
            'lockout_duration' => 30,
            'session_timeout' => 120,
            'force_https' => true,
        ];

        $response = $this->actingAs($this->admin)
                         ->put('/admin/settings/security', $securitySettings);

        // Then: 보안 설정이 업데이트됨
        $response->assertRedirect();
        $this->assertDatabaseHas('blog_settings', [
            'key' => 'two_factor_required',
            'value' => '1',
        ]);
        $this->assertDatabaseHas('blog_settings', [
            'key' => 'password_min_length',
            'value' => '12',
        ]);
    }

    /** @test */
    public function 설정값이_캐시에_저장된다()
    {
        // Given: 블로그 설정이 존재
        BlogSetting::create(['key' => 'site_name', 'value' => '테스트 블로그']);

        // When: 설정값을 조회
        $siteName = BlogSetting::getValue('site_name');

        // Then: 설정값이 반환되고 캐시에 저장됨
        $this->assertEquals('테스트 블로그', $siteName);
        $this->assertTrue(Cache::has('blog_setting:site_name'));
    }

    /** @test */
    public function 설정_업데이트시_캐시가_무효화된다()
    {
        // Given: 설정이 캐시에 저장됨
        BlogSetting::create(['key' => 'site_name', 'value' => '기존 블로그']);
        $oldValue = BlogSetting::getValue('site_name'); // 캐시에 저장

        // When: 설정을 업데이트
        $response = $this->actingAs($this->admin)
                         ->put('/admin/settings/general', [
                             'site_name' => '새로운 블로그',
                         ]);

        // Then: 캐시가 무효화되고 새 값이 반환됨
        $newValue = BlogSetting::getValue('site_name');
        $this->assertEquals('새로운 블로그', $newValue);
    }

    /** @test */
    public function 존재하지_않는_설정키는_기본값을_반환한다()
    {
        // When: 존재하지 않는 설정키를 조회
        $value = BlogSetting::getValue('nonexistent_key', 'default_value');

        // Then: 기본값이 반환됨
        $this->assertEquals('default_value', $value);
    }

    /** @test */
    public function 설정_그룹별로_조회할_수_있다()
    {
        // Given: 다양한 그룹의 설정이 존재
        BlogSetting::create(['key' => 'site_name', 'value' => '블로그', 'group' => 'general']);
        BlogSetting::create(['key' => 'comments_enabled', 'value' => '1', 'group' => 'comments']);
        BlogSetting::create(['key' => 'meta_title', 'value' => '메타 제목', 'group' => 'seo']);

        // When: 특정 그룹의 설정을 조회
        $generalSettings = BlogSetting::getGroup('general');

        // Then: 해당 그룹의 설정만 반환됨
        $this->assertArrayHasKey('site_name', $generalSettings);
        $this->assertArrayNotHasKey('comments_enabled', $generalSettings);
    }

    /** @test */
    public function 불리언_설정값이_올바르게_처리된다()
    {
        // Given: 불리언 설정이 존재
        BlogSetting::create(['key' => 'comments_enabled', 'value' => '1']);
        BlogSetting::create(['key' => 'maintenance_mode', 'value' => '0']);

        // When: 불리언 설정값을 조회
        $commentsEnabled = BlogSetting::getBool('comments_enabled');
        $maintenanceMode = BlogSetting::getBool('maintenance_mode');

        // Then: 올바른 불리언 값이 반환됨
        $this->assertTrue($commentsEnabled);
        $this->assertFalse($maintenanceMode);
    }

    /** @test */
    public function 정수_설정값이_올바르게_처리된다()
    {
        // Given: 정수 설정이 존재
        BlogSetting::create(['key' => 'posts_per_page', 'value' => '10']);
        BlogSetting::create(['key' => 'comment_max_length', 'value' => '500']);

        // When: 정수 설정값을 조회
        $postsPerPage = BlogSetting::getInt('posts_per_page');
        $maxLength = BlogSetting::getInt('comment_max_length');

        // Then: 올바른 정수 값이 반환됨
        $this->assertEquals(10, $postsPerPage);
        $this->assertEquals(500, $maxLength);
    }

    /** @test */
    public function 배열_설정값이_올바르게_처리된다()
    {
        // Given: JSON 배열 설정이 존재
        BlogSetting::create([
            'key' => 'allowed_file_types',
            'value' => json_encode(['jpg', 'png', 'pdf', 'docx'])
        ]);

        // When: 배열 설정값을 조회
        $allowedTypes = BlogSetting::getArray('allowed_file_types');

        // Then: 올바른 배열이 반환됨
        $this->assertIsArray($allowedTypes);
        $this->assertContains('jpg', $allowedTypes);
        $this->assertContains('pdf', $allowedTypes);
    }

    /** @test */
    public function 설정_유효성_검사가_작동한다()
    {
        // When: 잘못된 이메일 형식으로 설정 업데이트 시도
        $response = $this->actingAs($this->admin)
                         ->put('/admin/settings/general', [
                             'admin_email' => 'invalid-email-format',
                         ]);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('admin_email');
    }

    /** @test */
    public function 설정_백업을_생성할_수_있다()
    {
        // Given: 여러 설정이 존재
        BlogSetting::create(['key' => 'site_name', 'value' => '블로그']);
        BlogSetting::create(['key' => 'site_description', 'value' => '설명']);

        // When: 설정 백업 생성
        $response = $this->actingAs($this->admin)
                         ->post('/admin/settings/backup');

        // Then: 백업 파일이 생성됨
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/json');
    }

    /** @test */
    public function 설정_백업을_복원할_수_있다()
    {
        // Given: 백업 데이터 준비
        $backupData = [
            'site_name' => '복원된 블로그',
            'site_description' => '복원된 설명',
        ];

        // When: 설정 백업 복원
        $response = $this->actingAs($this->admin)
                         ->post('/admin/settings/restore', [
                             'backup_data' => json_encode($backupData),
                         ]);

        // Then: 설정이 복원됨
        $response->assertRedirect();
        $this->assertDatabaseHas('blog_settings', [
            'key' => 'site_name',
            'value' => '복원된 블로그',
        ]);
    }

    /** @test */
    public function 비인증_사용자는_설정에_접근할_수_없다()
    {
        // When: 비인증 사용자가 설정 페이지에 접근
        $response = $this->get('/admin/settings');

        // Then: 로그인 페이지로 리다이렉트
        $response->assertRedirect('/admin/login');
    }

    /** @test */
    public function 설정_변경_이력이_기록된다()
    {
        // When: 관리자가 설정을 변경
        $response = $this->actingAs($this->admin)
                         ->put('/admin/settings/general', [
                             'site_name' => '변경된 블로그 이름',
                         ]);

        // Then: 설정 변경 이력이 기록됨
        $this->assertDatabaseHas('security_logs', [
            'event_type' => 'setting_changed',
            'user_id' => $this->admin->id,
        ]);
    }

    /** @test */
    public function 시스템_정보를_볼_수_있다()
    {
        // When: 관리자가 시스템 정보 페이지에 접근
        $response = $this->actingAs($this->admin)->get('/admin/settings/system');

        // Then: 시스템 정보가 표시됨
        $response->assertStatus(200);
        $response->assertViewIs('admin.settings.system');
        $response->assertSee('PHP 버전');
        $response->assertSee('Laravel 버전');
    }

    /** @test */
    public function 캐시를_수동으로_지울_수_있다()
    {
        // Given: 캐시에 데이터가 저장됨
        Cache::put('test_cache_key', 'test_value', 3600);

        // When: 관리자가 캐시 지우기 실행
        $response = $this->actingAs($this->admin)
                         ->post('/admin/settings/clear-cache');

        // Then: 캐시가 지워짐
        $response->assertRedirect();
        $this->assertFalse(Cache::has('test_cache_key'));
    }
}
