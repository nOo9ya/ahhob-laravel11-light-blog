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
        Schema::table('users', function (Blueprint $table) {
            // 2FA 시크릿 키 (Google Authenticator용)
            $table->text('two_factor_secret')->nullable();

            // 2FA 활성화 확인 타임스탬프  
            $table->timestamp('two_factor_confirmed_at')->nullable();

            // 백업 복구 코드 (암호화된 JSON)
            $table->text('two_factor_recovery_codes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'two_factor_secret',
                'two_factor_confirmed_at', 
                'two_factor_recovery_codes'
            ]);
        });
    }
};
