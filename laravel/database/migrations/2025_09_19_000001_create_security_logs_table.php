<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 보안 로그 테이블 생성
     * 모든 보안 관련 이벤트를 추적하고 모니터링하기 위한 테이블
     */
    public function up(): void
    {
        Schema::create('security_logs', function (Blueprint $table) {
            $table->id();

            // 1. 기본 이벤트 정보
            $table->string('event_type', 50)->index(); // login_attempt, login_success, login_failed, 2fa_challenge, captcha_failed, ip_blocked 등
            $table->string('event_category', 30)->default('authentication'); // authentication, authorization, suspicious_activity, system
            $table->text('event_description'); // 이벤트에 대한 상세 설명 (한글)

            // 2. 사용자 관련 정보
            $table->unsignedBigInteger('user_id')->nullable()->index(); // 연관된 사용자 ID (비로그인 이벤트는 null)
            $table->string('email')->nullable()->index(); // 로그인 시도 이메일 (실패 시에도 기록)
            $table->string('user_agent')->nullable(); // 브라우저 정보

            // 3. 네트워크 정보
            $table->string('ip_address', 45)->index(); // IPv4/IPv6 지원
            $table->string('country_code', 2)->nullable(); // 국가 코드 (향후 GeoIP 연동)
            $table->string('city', 100)->nullable(); // 도시 정보
            $table->json('location_data')->nullable(); // 추가 위치 정보 (위도, 경도 등)

            // 4. 보안 컨텍스트
            $table->enum('risk_level', ['low', 'medium', 'high', 'critical'])->default('medium')->index(); // 위험도 수준
            $table->boolean('is_suspicious')->default(false)->index(); // 의심스러운 활동 플래그
            $table->boolean('is_blocked')->default(false)->index(); // 차단된 시도인지 여부
            $table->integer('attempt_count')->default(1); // 연속 시도 횟수

            // 5. 세션 및 인증 정보
            $table->string('session_id')->nullable()->index(); // Laravel 세션 ID
            $table->string('device_fingerprint')->nullable()->index(); // 기기 식별자
            $table->enum('auth_method', ['password', 'social_google', 'social_kakao', 'social_naver', '2fa', 'recovery_code'])->nullable(); // 인증 방법
            $table->boolean('two_factor_used')->default(false); // 2FA 사용 여부

            // 6. 추가 메타데이터
            $table->json('metadata')->nullable(); // 추가 정보 (CAPTCHA 답안, 에러 코드, 브라우저 정보 등)
            $table->string('referrer_url')->nullable(); // 참조 URL
            $table->string('request_method', 10)->default('POST'); // HTTP 메서드

            // 7. 시간 정보
            $table->timestamp('created_at')->index(); // 이벤트 발생 시간
            $table->timestamp('resolved_at')->nullable(); // 이슈 해결 시간 (보안 사고인 경우)

            // 8. 외래키 제약조건
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');

            // 9. 인덱스 최적화 (보안 로그는 조회가 빈번함)
            $table->index(['event_type', 'created_at']); // 이벤트 타입별 시간순 조회
            $table->index(['ip_address', 'created_at']); // IP별 시간순 조회
            $table->index(['user_id', 'created_at']); // 사용자별 시간순 조회
            $table->index(['is_suspicious', 'risk_level', 'created_at']); // 의심스러운 활동 조회
            $table->index(['event_category', 'risk_level']); // 카테고리별 위험도 조회
        });
    }

    /**
     * 보안 로그 테이블 삭제
     */
    public function down(): void
    {
        Schema::dropIfExists('security_logs');
    }
};
