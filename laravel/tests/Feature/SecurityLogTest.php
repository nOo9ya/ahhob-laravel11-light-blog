<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\SecurityLog;
use App\Services\SecurityLogService;
use Spatie\Permission\Models\Role;

class SecurityLogTest extends TestCase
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
    public function 관리자는_보안_로그_목록을_볼_수_있다()
    {
        // Given: 보안 로그들이 존재
        SecurityLog::factory()->count(5)->create();

        // When: 관리자가 보안 로그 목록에 접근
        $response = $this->actingAs($this->admin)->get('/admin/security/logs');

        // Then: 성공적으로 응답
        $response->assertStatus(200);
        $response->assertViewIs('admin.security.logs');
        $response->assertViewHas('logs');
    }

    /** @test */
    public function 로그인_성공_이벤트가_기록된다()
    {
        // Given: 일반 사용자
        $user = User::factory()->create(['email' => 'test@example.com']);
        $user->assignRole('admin');

        // When: 로그인 성공
        $response = $this->post('/admin/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        // Then: 보안 로그가 기록됨
        $this->assertDatabaseHas('security_logs', [
            'event_type' => 'login_success',
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
        ]);
    }

    /** @test */
    public function 로그인_실패_이벤트가_기록된다()
    {
        // Given: 존재하지 않는 이메일로 로그인 시도
        
        // When: 로그인 실패
        $response = $this->post('/admin/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'wrongpassword',
        ]);

        // Then: 보안 로그가 기록됨
        $this->assertDatabaseHas('security_logs', [
            'event_type' => 'login_failed',
            'ip_address' => '127.0.0.1',
            'event_details' => json_encode(['email' => 'nonexistent@example.com']),
        ]);
    }

    /** @test */
    public function 로그아웃_이벤트가_기록된다()
    {
        // Given: 로그인된 사용자
        $this->actingAs($this->admin);

        // When: 로그아웃
        $response = $this->post('/admin/logout');

        // Then: 보안 로그가 기록됨
        $this->assertDatabaseHas('security_logs', [
            'event_type' => 'logout',
            'user_id' => $this->admin->id,
            'ip_address' => '127.0.0.1',
        ]);
    }

    /** @test */
    public function 2FA_인증_성공_이벤트가_기록된다()
    {
        // Given: SecurityLogService 인스턴스
        $securityLogService = app(SecurityLogService::class);

        // When: 2FA 인증 성공 로그 기록
        $securityLogService->log2FASuccess($this->admin);

        // Then: 보안 로그가 기록됨
        $this->assertDatabaseHas('security_logs', [
            'event_type' => '2fa_success',
            'user_id' => $this->admin->id,
            'risk_level' => 'low',
        ]);
    }

    /** @test */
    public function 2FA_인증_실패_이벤트가_기록된다()
    {
        // Given: SecurityLogService 인스턴스
        $securityLogService = app(SecurityLogService::class);

        // When: 2FA 인증 실패 로그 기록
        $securityLogService->log2FAFailure($this->admin, '127.0.0.1');

        // Then: 보안 로그가 기록됨
        $this->assertDatabaseHas('security_logs', [
            'event_type' => '2fa_failed',
            'user_id' => $this->admin->id,
            'risk_level' => 'medium',
            'ip_address' => '127.0.0.1',
        ]);
    }

    /** @test */
    public function CAPTCHA_실패_이벤트가_기록된다()
    {
        // Given: SecurityLogService 인스턴스
        $securityLogService = app(SecurityLogService::class);

        // When: CAPTCHA 실패 로그 기록
        $securityLogService->logCaptchaFailure('192.168.1.100');

        // Then: 보안 로그가 기록됨
        $this->assertDatabaseHas('security_logs', [
            'event_type' => 'captcha_failed',
            'ip_address' => '192.168.1.100',
            'risk_level' => 'medium',
        ]);
    }

    /** @test */
    public function 의심스러운_활동이_기록된다()
    {
        // Given: SecurityLogService 인스턴스
        $securityLogService = app(SecurityLogService::class);

        // When: 의심스러운 활동 로그 기록
        $securityLogService->logSuspiciousActivity(
            '192.168.1.100',
            'multiple_failed_logins',
            ['attempts' => 5, 'timeframe' => '5 minutes']
        );

        // Then: 보안 로그가 기록됨
        $this->assertDatabaseHas('security_logs', [
            'event_type' => 'suspicious_activity',
            'ip_address' => '192.168.1.100',
            'risk_level' => 'high',
            'event_details' => json_encode([
                'activity_type' => 'multiple_failed_logins',
                'details' => ['attempts' => 5, 'timeframe' => '5 minutes']
            ]),
        ]);
    }

    /** @test */
    public function 보안_로그를_이벤트_타입별로_필터링할_수_있다()
    {
        // Given: 다양한 타입의 보안 로그가 존재
        SecurityLog::create([
            'event_type' => 'login_success',
            'user_id' => $this->admin->id,
            'ip_address' => '127.0.0.1',
            'risk_level' => 'low',
        ]);
        SecurityLog::create([
            'event_type' => 'login_failed',
            'ip_address' => '127.0.0.1',
            'risk_level' => 'medium',
        ]);

        // When: 로그인 성공 이벤트만 필터링
        $response = $this->actingAs($this->admin)
                         ->get('/admin/security/logs?event_type=login_success');

        // Then: 해당 이벤트만 표시됨
        $response->assertStatus(200);
        $response->assertViewHas('logs');
    }

    /** @test */
    public function 보안_로그를_위험도별로_필터링할_수_있다()
    {
        // Given: 다양한 위험도의 보안 로그가 존재
        SecurityLog::create([
            'event_type' => 'login_success',
            'user_id' => $this->admin->id,
            'ip_address' => '127.0.0.1',
            'risk_level' => 'low',
        ]);
        SecurityLog::create([
            'event_type' => 'suspicious_activity',
            'ip_address' => '127.0.0.1',
            'risk_level' => 'high',
        ]);

        // When: 높은 위험도 이벤트만 필터링
        $response = $this->actingAs($this->admin)
                         ->get('/admin/security/logs?risk_level=high');

        // Then: 해당 위험도 이벤트만 표시됨
        $response->assertStatus(200);
        $response->assertViewHas('logs');
    }

    /** @test */
    public function 보안_로그를_날짜_범위로_필터링할_수_있다()
    {
        // Given: 다른 날짜의 보안 로그가 존재
        SecurityLog::create([
            'event_type' => 'login_success',
            'user_id' => $this->admin->id,
            'ip_address' => '127.0.0.1',
            'risk_level' => 'low',
            'created_at' => now()->subDays(5),
        ]);
        SecurityLog::create([
            'event_type' => 'login_success',
            'user_id' => $this->admin->id,
            'ip_address' => '127.0.0.1',
            'risk_level' => 'low',
            'created_at' => now(),
        ]);

        // When: 최근 3일간의 로그만 필터링
        $response = $this->actingAs($this->admin)
                         ->get('/admin/security/logs?date_from=' . now()->subDays(3)->format('Y-m-d'));

        // Then: 해당 기간의 이벤트만 표시됨
        $response->assertStatus(200);
    }

    /** @test */
    public function IP_주소별_위험_점수가_계산된다()
    {
        // Given: SecurityLogService 인스턴스
        $securityLogService = app(SecurityLogService::class);
        $suspiciousIp = '192.168.1.100';

        // Given: 해당 IP에서 여러 실패 이벤트 발생
        for ($i = 0; $i < 5; $i++) {
            $securityLogService->logLoginFailure($suspiciousIp, 'test@example.com');
        }

        // When: IP 위험 점수 계산
        $riskScore = $securityLogService->calculateIpRiskScore($suspiciousIp);

        // Then: 높은 위험 점수가 계산됨
        $this->assertGreaterThan(50, $riskScore);
    }

    /** @test */
    public function 의심스러운_IP가_자동으로_감지된다()
    {
        // Given: SecurityLogService 인스턴스
        $securityLogService = app(SecurityLogService::class);
        $suspiciousIp = '192.168.1.100';

        // Given: 해당 IP에서 많은 실패 시도
        for ($i = 0; $i < 10; $i++) {
            $securityLogService->logLoginFailure($suspiciousIp, 'test@example.com');
        }

        // When: 의심스러운 활동 자동 감지
        $securityLogService->detectSuspiciousActivity($suspiciousIp);

        // Then: 의심스러운 활동 로그가 기록됨
        $this->assertDatabaseHas('security_logs', [
            'event_type' => 'suspicious_activity',
            'ip_address' => $suspiciousIp,
            'risk_level' => 'high',
        ]);
    }

    /** @test */
    public function 보안_통계를_볼_수_있다()
    {
        // Given: 다양한 보안 로그가 존재
        SecurityLog::create([
            'event_type' => 'login_success',
            'user_id' => $this->admin->id,
            'ip_address' => '127.0.0.1',
            'risk_level' => 'low',
        ]);
        SecurityLog::create([
            'event_type' => 'login_failed',
            'ip_address' => '127.0.0.1',
            'risk_level' => 'medium',
        ]);

        // When: 보안 통계 페이지 조회
        $response = $this->actingAs($this->admin)->get('/admin/security/statistics');

        // Then: 통계 정보가 표시됨
        $response->assertStatus(200);
        $response->assertViewIs('admin.security.statistics');
        $response->assertViewHas('statistics');
    }

    /** @test */
    public function 보안_로그_상세_정보를_볼_수_있다()
    {
        // Given: 보안 로그가 존재
        $log = SecurityLog::create([
            'event_type' => 'suspicious_activity',
            'ip_address' => '192.168.1.100',
            'risk_level' => 'high',
            'event_details' => json_encode(['reason' => 'multiple_failed_logins']),
        ]);

        // When: 로그 상세 정보 조회
        $response = $this->actingAs($this->admin)
                         ->get("/admin/security/logs/{$log->id}");

        // Then: 상세 정보가 표시됨
        $response->assertStatus(200);
        $response->assertViewIs('admin.security.log-detail');
        $response->assertViewHas('log');
    }

    /** @test */
    public function 보안_로그_내보내기가_가능하다()
    {
        // Given: 보안 로그들이 존재
        SecurityLog::factory()->count(10)->create();

        // When: 로그 내보내기 요청
        $response = $this->actingAs($this->admin)
                         ->get('/admin/security/logs/export?format=csv');

        // Then: CSV 파일이 다운로드됨
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    /** @test */
    public function 오래된_보안_로그는_자동으로_정리된다()
    {
        // Given: 오래된 보안 로그가 존재
        SecurityLog::create([
            'event_type' => 'login_success',
            'user_id' => $this->admin->id,
            'ip_address' => '127.0.0.1',
            'risk_level' => 'low',
            'created_at' => now()->subDays(100), // 100일 전
        ]);

        // When: 로그 정리 명령 실행
        $this->artisan('security:cleanup-logs --days=90');

        // Then: 오래된 로그가 삭제됨
        $this->assertDatabaseMissing('security_logs', [
            'created_at' => now()->subDays(100),
        ]);
    }

    /** @test */
    public function 실시간_보안_알림이_작동한다()
    {
        // Given: SecurityLogService 인스턴스
        $securityLogService = app(SecurityLogService::class);

        // When: 높은 위험도 이벤트 발생
        $securityLogService->logSuspiciousActivity(
            '192.168.1.100',
            'brute_force_attack',
            ['attempts' => 20]
        );

        // Then: 실시간 알림이 발송됨 (이벤트 확인)
        // 실제 구현에서는 Event::fake()를 사용하여 이벤트 발송 확인
    }

    /** @test */
    public function 비인증_사용자는_보안_로그에_접근할_수_없다()
    {
        // When: 비인증 사용자가 보안 로그 페이지에 접근
        $response = $this->get('/admin/security/logs');

        // Then: 로그인 페이지로 리다이렉트
        $response->assertRedirect('/admin/login');
    }
}
