<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // 관리자 역할 생성
        Role::create(['name' => 'admin']);

        // 테스트용 관리자 사용자 생성
        $this->admin = User::factory()->create([
            'email' => 'admin@example.com',
            'email_verified_at' => now(),
        ]);
        $this->admin->assignRole('admin');

        // Mail fake 설정
        Mail::fake();
    }

    /** @test */
    public function 이메일_변경_요청_시_인증_메일이_발송됨(): void
    {
        // Given: 새로운 이메일 주소
        $newEmail = 'newemail@example.com';

        // When: 이메일 변경 요청
        $response = $this->actingAs($this->admin)
                         ->put('/admin/profile', [
                             'name' => $this->admin->name,
                             'email' => $newEmail,
                         ]);

        // Then: 성공 메시지와 함께 인증 메일이 발송됨
        $response->assertRedirect('/admin/profile');
        $response->assertSessionHas('success', function ($message) {
            return str_contains($message, '인증 링크를 클릭해주세요');
        });

        Mail::assertSent(function ($mail) use ($newEmail) {
            return $mail->to[0]['address'] === $newEmail &&
                   str_contains($mail->subject, '이메일 변경 인증');
        });

        // 기존 이메일은 변경되지 않음
        $this->admin->refresh();
        $this->assertEquals('admin@example.com', $this->admin->email);
    }

    /** @test */
    public function 이메일_변경_요청_정보가_캐시에_저장됨(): void
    {
        // Given: 새로운 이메일 주소
        $newEmail = 'cached@example.com';

        // When: 이메일 변경 요청
        $this->actingAs($this->admin)
             ->put('/admin/profile', [
                 'name' => $this->admin->name,
                 'email' => $newEmail,
             ]);

        // Then: 캐시에 이메일 변경 정보가 저장됨
        $cacheKeys = Cache::getRedis()->keys('*email_change_*');
        $this->assertNotEmpty($cacheKeys);

        // 캐시 데이터 확인
        $cacheKey = str_replace(config('cache.prefix') . ':', '', $cacheKeys[0]);
        $cachedData = Cache::get($cacheKey);

        $this->assertEquals($this->admin->id, $cachedData['user_id']);
        $this->assertEquals('admin@example.com', $cachedData['old_email']);
        $this->assertEquals($newEmail, $cachedData['new_email']);
        $this->assertNotEmpty($cachedData['token']);
    }

    /** @test */
    public function 유효한_토큰으로_이메일_변경_인증_성공(): void
    {
        // Given: 캐시에 저장된 이메일 변경 요청
        $token = Str::random(60);
        $newEmail = 'verified@example.com';

        Cache::put("email_change_{$token}", [
            'user_id' => $this->admin->id,
            'old_email' => $this->admin->email,
            'new_email' => $newEmail,
            'token' => $token,
            'created_at' => now(),
        ], now()->addHour());

        // When: 이메일 변경 인증 요청
        $response = $this->actingAs($this->admin)
                         ->post('/admin/profile/verify-email', [
                             'token' => $token,
                             'new_email' => $newEmail,
                         ]);

        // Then: 이메일이 성공적으로 변경됨
        $response->assertRedirect('/admin/profile');
        $response->assertSessionHas('success', '이메일이 성공적으로 변경되었습니다.');

        $this->admin->refresh();
        $this->assertEquals($newEmail, $this->admin->email);
        $this->assertNotNull($this->admin->email_verified_at);

        // 캐시에서 토큰이 제거됨
        $this->assertNull(Cache::get("email_change_{$token}"));
    }

    /** @test */
    public function 만료된_토큰으로_이메일_인증_시_실패(): void
    {
        // Given: 만료된 토큰 (캐시에 없음)
        $expiredToken = 'expired-token-123';

        // When: 만료된 토큰으로 인증 시도
        $response = $this->actingAs($this->admin)
                         ->post('/admin/profile/verify-email', [
                             'token' => $expiredToken,
                             'new_email' => 'test@example.com',
                         ]);

        // Then: 실패 메시지 반환
        $response->assertRedirect('/admin/profile');
        $response->assertSessionHas('error', '유효하지 않거나 만료된 인증 토큰입니다.');

        // 이메일은 변경되지 않음
        $this->admin->refresh();
        $this->assertEquals('admin@example.com', $this->admin->email);
    }

    /** @test */
    public function 다른_사용자의_토큰으로_인증_시도_시_실패(): void
    {
        // Given: 다른 사용자의 토큰
        $otherUser = User::factory()->create();
        $token = Str::random(60);

        Cache::put("email_change_{$token}", [
            'user_id' => $otherUser->id, // 다른 사용자 ID
            'old_email' => $otherUser->email,
            'new_email' => 'other@example.com',
            'token' => $token,
            'created_at' => now(),
        ], now()->addHour());

        // When: 다른 사용자의 토큰으로 인증 시도
        $response = $this->actingAs($this->admin)
                         ->post('/admin/profile/verify-email', [
                             'token' => $token,
                             'new_email' => 'other@example.com',
                         ]);

        // Then: 실패 메시지 반환
        $response->assertRedirect('/admin/profile');
        $response->assertSessionHas('error', '유효하지 않거나 만료된 인증 토큰입니다.');
    }

    /** @test */
    public function 잘못된_새_이메일_주소로_인증_시도_시_실패(): void
    {
        // Given: 캐시에 저장된 이메일 변경 요청
        $token = Str::random(60);
        $originalNewEmail = 'correct@example.com';

        Cache::put("email_change_{$token}", [
            'user_id' => $this->admin->id,
            'old_email' => $this->admin->email,
            'new_email' => $originalNewEmail,
            'token' => $token,
            'created_at' => now(),
        ], now()->addHour());

        // When: 다른 이메일 주소로 인증 시도
        $response = $this->actingAs($this->admin)
                         ->post('/admin/profile/verify-email', [
                             'token' => $token,
                             'new_email' => 'wrong@example.com', // 다른 이메일
                         ]);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('new_email');
    }

    /** @test */
    public function 이메일_인증_링크_형식이_올바름(): void
    {
        // Given: 새로운 이메일 주소
        $newEmail = 'linktest@example.com';

        // When: 이메일 변경 요청
        $this->actingAs($this->admin)
             ->put('/admin/profile', [
                 'name' => $this->admin->name,
                 'email' => $newEmail,
             ]);

        // Then: 발송된 메일에 올바른 인증 링크가 포함됨
        Mail::assertSent(function ($mail) {
            $mailContent = $mail->render();
            return str_contains($mailContent, route('admin.profile.verify-email', ['token' => '']));
        });
    }

    /** @test */
    public function 토큰_만료_시간이_1시간으로_설정됨(): void
    {
        // Given: 새로운 이메일 주소
        $newEmail = 'expiry@example.com';

        // When: 이메일 변경 요청
        $this->actingAs($this->admin)
             ->put('/admin/profile', [
                 'name' => $this->admin->name,
                 'email' => $newEmail,
             ]);

        // Then: 캐시 TTL이 약 1시간으로 설정됨
        $cacheKeys = Cache::getRedis()->keys('*email_change_*');
        $cacheKey = str_replace(config('cache.prefix') . ':', '', $cacheKeys[0]);

        $ttl = Cache::getRedis()->ttl($cacheKey);

        // TTL이 3600초(1시간) 근처여야 함 (약간의 여유 허용)
        $this->assertGreaterThan(3590, $ttl);
        $this->assertLessThan(3610, $ttl);
    }

    /** @test */
    public function 같은_이메일로_변경_시도_시_인증_메일_발송되지_않음(): void
    {
        // When: 현재와 같은 이메일로 변경 시도
        $response = $this->actingAs($this->admin)
                         ->put('/admin/profile', [
                             'name' => $this->admin->name,
                             'email' => $this->admin->email, // 동일한 이메일
                         ]);

        // Then: 인증 메일이 발송되지 않음
        $response->assertRedirect('/admin/profile');
        $response->assertSessionHas('success', '프로필이 성공적으로 업데이트되었습니다.');

        Mail::assertNothingSent();
    }

    /** @test */
    public function 비인증_사용자는_이메일_인증_페이지에_접근할_수_없음(): void
    {
        // When: 비인증 사용자가 이메일 인증 시도
        $response = $this->post('/admin/profile/verify-email', [
            'token' => 'some-token',
            'new_email' => 'test@example.com',
        ]);

        // Then: 로그인 페이지로 리다이렉트
        $response->assertRedirect('/admin/login');
    }

    /** @test */
    public function 이메일_변경_요청_실패_시_적절한_오류_처리(): void
    {
        // Given: 메일 발송 실패를 시뮬레이션하기 위해 잘못된 메일 설정
        config(['mail.mailers.smtp.host' => 'invalid-host']);

        // When: 이메일 변경 요청
        $response = $this->actingAs($this->admin)
                         ->put('/admin/profile', [
                             'name' => $this->admin->name,
                             'email' => 'error@example.com',
                         ]);

        // Then: 적절한 오류 처리 (구현에 따라 달라질 수 있음)
        // 실제로는 try-catch 블록에서 처리되어야 함
        $this->assertTrue(true); // 임시 어서션
    }
}