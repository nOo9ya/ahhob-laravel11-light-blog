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
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // 테마명
            $table->string('slug')->unique(); // URL용 슬러그
            $table->text('description')->nullable(); // 테마 설명
            $table->string('version', 20)->default('1.0.0'); // 테마 버전
            $table->enum('status', ['active', 'inactive'])->default('inactive'); // 테마 상태
            $table->json('settings')->nullable(); // 테마 설정 (JSON)
            $table->string('author')->nullable(); // 테마 제작자
            $table->string('screenshot')->nullable(); // 테마 스크린샷 경로
            $table->string('preview_url')->nullable(); // 테마 미리보기 URL
            $table->timestamps();

            // 인덱스
            $table->index('slug');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('themes');
    }
};
