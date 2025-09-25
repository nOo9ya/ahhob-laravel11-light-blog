<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        
        // 관리자 역할 생성
        Role::create(['name' => 'admin']);
    }

    /** @test */
    public function 로그인_페이지를_볼_수_있다()
    {
        // When: 로그인 페이지에 접근
        $response = $this->get('/admin/login');

        // Then: 성공적으로 로드됨
        $response->assertStatus(200);
        $response->assertViewIs('admin.auth.login');
    }

    /** @test */
    public function 올바른_인증정보로_로그인할_수_있다()
    {
        // Given: 관리자 사용자가 존재
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('password123')
        ]);
        $admin->assignRole('admin');

        // When: 올바른 인증정보로 로그인 시도
        $response = $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        // Then: 로그인 성공하고 대시보드로 리다이렉트
        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
    }

    /** @test */
    public function 잘못된_인증정보로는_로그인할_수_없다()
    {
        // Given: 관리자 사용자가 존재
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('password123')
        ]);
        $admin->assignRole('admin');

        // When: 잘못된 비밀번호로 로그인 시도
        $response = $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'wrongpassword',
        ]);

        // Then: 로그인 실패하고 에러 메시지 표시
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /** @test */
    public function 이메일은_필수_입력_항목이다()
    {
        // When: 이메일 없이 로그인 시도
        $response = $this->post('/admin/login', [
            'password' => 'password123',
        ]);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('email');
    }

    /** @test */
    public function 비밀번호는_필수_입력_항목이다()
    {
        // When: 비밀번호 없이 로그인 시도
        $response = $this->post('/admin/login', [
            'email' => 'admin@example.com',
        ]);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('password');
    }

    /** @test */
    public function 로그아웃할_수_있다()
    {
        // Given: 로그인된 관리자
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // When: 로그아웃 요청
        $response = $this->actingAs($admin)->post('/admin/logout');

        // Then: 로그아웃되고 로그인 페이지로 리다이렉트
        $response->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    /** @test */
    public function 관리자_권한이_없는_사용자는_접근할_수_없다()
    {
        // Given: 일반 사용자
        $user = User::factory()->create();

        // When: 관리자 페이지에 접근 시도
        $response = $this->actingAs($user)->get('/admin');

        // Then: 접근 거부
        $response->assertStatus(403);
    }

    /** @test */
    public function Remember_Me_기능이_작동한다()
    {
        // Given: 관리자 사용자가 존재
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('password123')
        ]);
        $admin->assignRole('admin');

        // When: Remember Me 체크박스와 함께 로그인
        $response = $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
            'remember' => true,
        ]);

        // Then: 로그인 성공하고 remember 쿠키 설정
        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
        $response->assertCookie('remember_web_' . sha1(config('app.key')));
    }

    /** @test */
    public function 이미_로그인한_사용자는_로그인_페이지에서_리다이렉트된다()
    {
        // Given: 로그인된 관리자
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // When: 로그인 페이지에 접근
        $response = $this->actingAs($admin)->get('/admin/login');

        // Then: 대시보드로 리다이렉트
        $response->assertRedirect('/admin');
    }

    /** @test */
    public function 잘못된_이메일_형식은_거부된다()
    {
        // When: 잘못된 이메일 형식으로 로그인 시도
        $response = $this->post('/admin/login', [
            'email' => 'invalid-email',
            'password' => 'password123',
        ]);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('email');
    }

    /** @test */
    public function 로그인_시_세션이_재생성된다()
    {
        // Given: 관리자 사용자가 존재
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('password123')
        ]);
        $admin->assignRole('admin');

        // Given: 초기 세션 ID 저장
        $this->startSession();
        $initialSessionId = session()->getId();

        // When: 로그인
        $response = $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        // Then: 세션 ID가 변경됨 (세션 재생성)
        $newSessionId = session()->getId();
        $this->assertNotEquals($initialSessionId, $newSessionId);
    }
}
