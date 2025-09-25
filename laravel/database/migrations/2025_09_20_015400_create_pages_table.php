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
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // 페이지 제목
            $table->string('slug')->unique(); // URL 슬러그 (고유값)
            $table->text('content'); // 마크다운 원본 콘텐츠
            $table->text('content_html')->nullable(); // 렌더링된 HTML (캐시)
            $table->string('template', 50)->default('default'); // 템플릿 유형
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft'); // 상태
            $table->string('meta_title')->nullable(); // SEO 메타 제목
            $table->text('meta_description')->nullable(); // SEO 메타 설명
            $table->integer('sort_order')->default(0); // 정렬 순서
            $table->boolean('is_featured')->default(false); // 특별 페이지 여부
            $table->timestamps();

            // 인덱스 추가
            $table->index(['status', 'sort_order']); // 상태별 정렬을 위한 복합 인덱스
            $table->index('template'); // 템플릿별 검색을 위한 인덱스
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};