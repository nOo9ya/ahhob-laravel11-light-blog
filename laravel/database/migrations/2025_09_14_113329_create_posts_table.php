<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 마이그레이션 실행
     *
     * Create posts table for blog post management with SEO optimization.
     * 블로그 포스트 관리를 위한 posts 테이블을 생성합니다. SEO 최적화 포함.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            // Primary key / 기본 키
            $table->id();

            // Basic post information / 기본 포스트 정보
            $table->string('title'); // Post title / 포스트 제목
            $table->string('slug')->unique(); // URL-friendly slug / URL 친화적 슬러그
            $table->text('excerpt')->nullable(); // Post summary / 포스트 요약
            $table->longText('content'); // Post content in markdown / 마크다운 형식 포스트 내용
            $table->longText('content_html')->nullable(); // Cached HTML content / 캐시된 HTML 내용

            // Media / 미디어
            $table->string('featured_image', 500)->nullable(); // Featured image path / 대표 이미지 경로

            // Publishing status / 발행 상태
            $table->enum('status', ['draft', 'published'])->default('draft'); // Post status / 포스트 상태
            $table->timestamp('published_at')->nullable(); // Publication date / 발행일

            // SEO metadata / SEO 메타데이터
            $table->string('meta_title')->nullable(); // SEO title / SEO 제목
            $table->string('meta_description', 500)->nullable(); // SEO description / SEO 설명

            // Open Graph tags / Open Graph 태그
            $table->string('og_title')->nullable(); // OG title / OG 제목
            $table->string('og_description', 500)->nullable(); // OG description / OG 설명
            $table->string('og_image', 500)->nullable(); // OG image / OG 이미지

            // Twitter Card tags / Twitter Card 태그
            $table->string('twitter_title')->nullable(); // Twitter title / 트위터 제목
            $table->string('twitter_description', 500)->nullable(); // Twitter description / 트위터 설명
            $table->string('twitter_image', 500)->nullable(); // Twitter image / 트위터 이미지

            // Relationships / 관계
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null'); // Category reference / 카테고리 참조
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Author reference / 작성자 참조

            // Statistics / 통계
            $table->bigInteger('view_count')->default(0); // View count / 조회수
            $table->boolean('is_featured')->default(false); // Featured flag / 추천 여부

            // Timestamps / 타임스탬프
            $table->timestamps();

            // Database indexes for performance / 성능을 위한 데이터베이스 인덱스
            $table->index(['slug']); // Slug index for URL routing / URL 라우팅을 위한 슬러그 인덱스
            $table->index(['status', 'published_at']); // Composite index for published posts / 발행된 포스트를 위한 복합 인덱스
            $table->index(['category_id']); // Category filtering index / 카테고리 필터링 인덱스
            $table->index(['user_id']); // Author filtering index / 작성자 필터링 인덱스
            $table->index(['is_featured']); // Featured posts index / 추천 포스트 인덱스
        });
    }

    /**
     * Reverse the migrations.
     * 마이그레이션 롤백
     *
     * Drop the posts table.
     * posts 테이블을 삭제합니다.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
