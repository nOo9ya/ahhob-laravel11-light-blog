<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\TrustedDevice;
use Spatie\Permission\Models\Role;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorAuthenticationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        
        // 관리자 역할 생성
        Role::create(['name' => 'admin']);
        
        // 2FA가 활성화된 관리자 사용자 생성
        $this->admin = User::factory()->create([
            'two_factor_secret' => encrypt('JBSWY3DPEHPK3PXP'),
            'two_factor_confirmed_at' => now(),
        ]);
        $this->admin->assignRole('admin');
    }

    /** @test */
    public function 두단계_인증_활성화_페이지를_볼_수_있다()
    {
        // Given: 2FA가 비활성화된 사용자
        $user = User::factory()->create();
        $user->assignRole('admin');

        // When: 2FA 설정 페이지에 접근
        $response = $this->actingAs($user)->get('/admin/two-factor');

        // Then: 성공적으로 응답
        $response->assertStatus(200);
        $response->assertViewIs('admin.auth.two-factor.setup');
    }

    /** @test */
    public function 두단계_인증을_활성화할_수_있다()
    {
        // Given: 2FA가 비활성화된 사용자
        $user = User::factory()->create(['two_factor_secret' => null]);
        $user->assignRole('admin');

        // When: 2FA 활성화 요청
        $response = $this->actingAs($user)->post('/admin/two-factor/enable');

        // Then: 2FA가 활성화됨
        $response->assertRedirect();
        $user->refresh();
        $this->assertNotNull($user->two_factor_secret);
        $this->assertNotNull($user->two_factor_recovery_codes);
    }

    /** @test */
    public function 올바른_2FA_코드로_인증할_수_있다()
    {
        // Given: 로그인 세션에 사용자가 저장됨
        session(['login.user' => $this->admin, 'login.remember' => false]);

        // Given: 유효한 2FA 코드 생성
        $google2fa = new Google2FA();
        $secret = decrypt($this->admin->two_factor_secret);
        $validCode = $google2fa->getCurrentOtp($secret);

        // When: 올바른 2FA 코드로 인증
        $response = $this->post('/admin/two-factor-challenge', [
            'code' => $validCode,
        ]);

        // Then: 로그인 성공하고 대시보드로 리다이렉트
        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($this->admin);
    }

    /** @test */
    public function 잘못된_2FA_코드는_거부된다()
    {
        // Given: 로그인 세션에 사용자가 저장됨
        session(['login.user' => $this->admin, 'login.remember' => false]);

        // When: 잘못된 2FA 코드로 인증 시도
        $response = $this->post('/admin/two-factor-challenge', [
            'code' => '123456', // 잘못된 코드
        ]);

        // Then: 인증 실패
        $response->assertRedirect();
        $response->assertSessionHasErrors('code');
        $this->assertGuest();
    }

    /** @test */
    public function 백업_복구_코드로_인증할_수_있다()
    {
        // Given: 로그인 세션에 사용자가 저장됨
        session(['login.user' => $this->admin, 'login.remember' => false]);

        // Given: 백업 복구 코드 설정
        $recoveryCodes = ['recovery-code-1', 'recovery-code-2'];
        $this->admin->two_factor_recovery_codes = encrypt(json_encode($recoveryCodes));
        $this->admin->save();

        // When: 백업 복구 코드로 인증
        $response = $this->post('/admin/two-factor-challenge', [
            'recovery_code' => 'recovery-code-1',
        ]);

        // Then: 로그인 성공하고 복구 코드가 사용됨
        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($this->admin);
        
        // 사용된 복구 코드가 제거되었는지 확인
        $remainingCodes = json_decode(decrypt($this->admin->fresh()->two_factor_recovery_codes), true);
        $this->assertNotContains('recovery-code-1', $remainingCodes);
    }

    /** @test */
    public function 신뢰할_수_있는_기기에서는_2FA를_건너뛸_수_있다()
    {
        // Given: 신뢰할 수 있는 기기가 등록됨
        $deviceFingerprint = hash('sha256', 'trusted-device-fingerprint');
        TrustedDevice::factory()->create([
            'user_id' => $this->admin->id,
            'device_fingerprint' => $deviceFingerprint,
            'expires_at' => now()->addDays(30),
        ]);

        // Given: 로그인 세션에 사용자가 저장됨
        session(['login.user' => $this->admin, 'login.remember' => false]);

        // Mock 기기 지문
        $this->app->instance('request', request());
        request()->merge(['device_fingerprint' => $deviceFingerprint]);

        // When: 2FA 페이지에 접근
        $response = $this->get('/admin/two-factor-challenge');

        // Then: 자동으로 로그인되고 대시보드로 리다이렉트
        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($this->admin);
    }

    /** @test */
    public function 기기를_신뢰할_수_있는_기기로_등록할_수_있다()
    {
        // Given: 로그인 세션에 사용자가 저장됨
        session(['login.user' => $this->admin, 'login.remember' => false]);

        // Given: 유효한 2FA 코드 생성
        $google2fa = new Google2FA();
        $secret = decrypt($this->admin->two_factor_secret);
        $validCode = $google2fa->getCurrentOtp($secret);

        // When: 신뢰 기기 등록과 함께 2FA 인증
        $response = $this->post('/admin/two-factor-challenge', [
            'code' => $validCode,
            'trust_device' => true,
        ]);

        // Then: 신뢰할 수 있는 기기가 등록됨
        $response->assertRedirect('/admin');
        $this->assertDatabaseHas('trusted_devices', [
            'user_id' => $this->admin->id,
        ]);
    }

    /** @test */
    public function 두단계_인증을_비활성화할_수_있다()
    {
        // When: 관리자가 2FA 비활성화
        $response = $this->actingAs($this->admin)
                         ->post('/admin/two-factor/disable', [
                             'password' => 'password', // 현재 비밀번호로 확인
                         ]);

        // Then: 2FA가 비활성화됨
        $response->assertRedirect();
        $this->admin->refresh();
        $this->assertNull($this->admin->two_factor_secret);
        $this->assertNull($this->admin->two_factor_confirmed_at);
    }

    /** @test */
    public function 새로운_백업_복구_코드를_생성할_수_있다()
    {
        // Given: 기존 복구 코드가 있음
        $oldCodes = ['old-code-1', 'old-code-2'];
        $this->admin->two_factor_recovery_codes = encrypt(json_encode($oldCodes));
        $this->admin->save();

        // When: 새로운 복구 코드 생성 요청
        $response = $this->actingAs($this->admin)
                         ->post('/admin/two-factor/recovery-codes/regenerate');

        // Then: 새로운 복구 코드가 생성됨
        $response->assertRedirect();
        $newCodes = json_decode(decrypt($this->admin->fresh()->two_factor_recovery_codes), true);
        $this->assertNotEquals($oldCodes, $newCodes);
        $this->assertCount(8, $newCodes); // 기본 8개 코드
    }

    /** @test */
    public function 2FA가_필요한_페이지는_인증_없이_접근할_수_없다()
    {
        // Given: 2FA 인증이 완료되지 않은 상태로 로그인
        $this->actingAs($this->admin);
        session()->forget('two_factor_authenticated');

        // When: 2FA가 필요한 페이지에 접근
        $response = $this->get('/admin/posts');

        // Then: 2FA 인증 페이지로 리다이렉트
        $response->assertRedirect('/admin/two-factor-challenge');
    }

    /** @test */
    public function 만료된_신뢰_기기는_자동으로_무효화된다()
    {
        // Given: 만료된 신뢰할 수 있는 기기가 등록됨
        $deviceFingerprint = hash('sha256', 'expired-device-fingerprint');
        TrustedDevice::factory()->create([
            'user_id' => $this->admin->id,
            'device_fingerprint' => $deviceFingerprint,
            'expires_at' => now()->subDays(1), // 만료됨
        ]);

        // Given: 로그인 세션에 사용자가 저장됨
        session(['login.user' => $this->admin, 'login.remember' => false]);

        // When: 2FA 페이지에 접근
        $response = $this->get('/admin/two-factor-challenge');

        // Then: 2FA 인증 페이지가 표시됨 (자동 로그인되지 않음)
        $response->assertStatus(200);
        $response->assertViewIs('admin.auth.two-factor.challenge');
    }

    /** @test */
    public function QR_코드를_생성할_수_있다()
    {
        // Given: 2FA가 활성화된 사용자
        $user = User::factory()->create(['two_factor_secret' => encrypt('JBSWY3DPEHPK3PXP')]);
        $user->assignRole('admin');

        // When: QR 코드 요청
        $response = $this->actingAs($user)->get('/admin/two-factor/qr-code');

        // Then: QR 코드 SVG가 반환됨
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'image/svg+xml');
    }

    /** @test */
    public function 비밀번호_확인_없이는_2FA를_비활성화할_수_없다()
    {
        // When: 비밀번호 확인 없이 2FA 비활성화 시도
        $response = $this->actingAs($this->admin)
                         ->post('/admin/two-factor/disable', [
                             'password' => 'wrong-password',
                         ]);

        // Then: 실패하고 에러 메시지 표시
        $response->assertSessionHasErrors('password');
        $this->assertNotNull($this->admin->fresh()->two_factor_secret);
    }

    /** @test */
    public function 신뢰_기기_목록을_볼_수_있다()
    {
        // Given: 여러 신뢰할 수 있는 기기가 등록됨
        TrustedDevice::factory()->count(3)->create(['user_id' => $this->admin->id]);

        // When: 신뢰 기기 목록 조회
        $response = $this->actingAs($this->admin)
                         ->get('/admin/two-factor/trusted-devices');

        // Then: 기기 목록이 표시됨
        $response->assertStatus(200);
        $response->assertViewIs('admin.auth.two-factor.trusted-devices');
        $response->assertViewHas('trustedDevices');
    }

    /** @test */
    public function 신뢰_기기를_제거할_수_있다()
    {
        // Given: 신뢰할 수 있는 기기가 등록됨
        $trustedDevice = TrustedDevice::factory()->create(['user_id' => $this->admin->id]);

        // When: 신뢰 기기 제거
        $response = $this->actingAs($this->admin)
                         ->delete("/admin/two-factor/trusted-devices/{$trustedDevice->id}");

        // Then: 기기가 제거됨
        $response->assertRedirect();
        $this->assertDatabaseMissing('trusted_devices', ['id' => $trustedDevice->id]);
    }
}
