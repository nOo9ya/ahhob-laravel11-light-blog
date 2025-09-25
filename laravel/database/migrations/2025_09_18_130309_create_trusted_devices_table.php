<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trusted_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('device_name')->nullable(); // 사용자 지정 기기명
            $table->string('device_fingerprint', 255); // 기기 고유 식별자
            $table->string('ip_address', 45); // IPv4/IPv6 지원
            $table->text('user_agent'); // 브라우저 정보
            $table->timestamp('last_used_at')->nullable(); // 마지막 사용 시간
            $table->timestamp('expires_at'); // 신뢰 만료 시간 (30일)
            $table->timestamps();

            // 인덱스 추가
            $table->index(['user_id', 'device_fingerprint']);
            $table->index(['expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trusted_devices');
    }
};
