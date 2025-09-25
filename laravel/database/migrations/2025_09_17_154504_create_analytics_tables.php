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
        // 페이지 뷰 추적 테이블
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index();
            $table->string('user_id')->nullable()->index();
            $table->string('url', 500);
            $table->string('page_type', 50); // post, category, tag, home, about
            $table->unsignedBigInteger('content_id')->nullable(); // post_id, category_id, tag_id
            $table->string('content_type', 50)->nullable(); // App\Models\Ahhob\Post
            $table->string('referrer', 500)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->ipAddress('ip_address');
            $table->string('country', 2)->nullable();
            $table->string('device_type', 50)->nullable(); // desktop, mobile, tablet
            $table->string('browser', 100)->nullable();
            $table->string('platform', 100)->nullable();
            $table->string('locale', 5)->default('ko');
            $table->timestamp('viewed_at');
            $table->timestamps();
            
            $table->index(['page_type', 'content_id']);
            $table->index(['viewed_at', 'page_type']);
            $table->index(['session_id', 'viewed_at']);
        });

        // 사용자 세션 추적 테이블
        Schema::create('user_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->unique();
            $table->string('user_id')->nullable()->index();
            $table->ipAddress('ip_address');
            $table->string('user_agent', 500)->nullable();
            $table->string('country', 2)->nullable();
            $table->string('device_type', 50)->nullable();
            $table->string('browser', 100)->nullable();
            $table->string('platform', 100)->nullable();
            $table->string('locale', 5)->default('ko');
            $table->timestamp('started_at');
            $table->timestamp('last_activity_at');
            $table->integer('page_views_count')->default(0);
            $table->integer('duration_seconds')->default(0);
            $table->boolean('is_bounce')->default(true); // single page visit
            $table->string('entry_page', 500)->nullable();
            $table->string('exit_page', 500)->nullable();
            $table->timestamps();
            
            $table->index(['started_at', 'locale']);
            $table->index(['is_bounce', 'started_at']);
        });

        // 콘텐츠 성과 통계 테이블 (일별 집계)
        Schema::create('content_analytics', function (Blueprint $table) {
            $table->id();
            $table->string('content_type', 50); // post, category, tag
            $table->unsignedBigInteger('content_id');
            $table->date('date');
            $table->string('locale', 5)->default('ko');
            $table->integer('views')->default(0);
            $table->integer('unique_views')->default(0);
            $table->integer('bounce_rate')->default(0); // percentage
            $table->integer('avg_time_on_page')->default(0); // seconds
            $table->integer('shares')->default(0);
            $table->integer('comments')->default(0);
            $table->json('referrer_breakdown')->nullable(); // {"direct": 50, "google": 30, "facebook": 20}
            $table->json('device_breakdown')->nullable(); // {"desktop": 60, "mobile": 40}
            $table->timestamps();
            
            $table->unique(['content_type', 'content_id', 'date', 'locale']);
            $table->index(['content_type', 'date']);
            $table->index(['date', 'locale']);
        });

        // 검색 키워드 통계 테이블
        Schema::create('search_analytics', function (Blueprint $table) {
            $table->id();
            $table->string('query', 255);
            $table->string('locale', 5)->default('ko');
            $table->integer('search_count')->default(1);
            $table->integer('results_count')->default(0);
            $table->integer('click_count')->default(0); // 검색 결과 클릭 수
            $table->decimal('click_through_rate', 5, 2)->default(0); // percentage
            $table->date('date');
            $table->timestamps();
            
            $table->unique(['query', 'locale', 'date']);
            $table->index(['date', 'locale']);
            $table->index(['search_count', 'date']);
        });

        // 실시간 방문자 추적 테이블
        Schema::create('active_visitors', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->unique();
            $table->string('user_id')->nullable();
            $table->string('current_page', 500);
            $table->string('page_type', 50);
            $table->unsignedBigInteger('content_id')->nullable();
            $table->string('locale', 5)->default('ko');
            $table->ipAddress('ip_address');
            $table->string('country', 2)->nullable();
            $table->string('device_type', 50)->nullable();
            $table->timestamp('last_seen_at');
            $table->timestamps();
            
            $table->index(['last_seen_at']);
            $table->index(['page_type', 'last_seen_at']);
        });

        // SEO 성과 추적 테이블
        Schema::create('seo_analytics', function (Blueprint $table) {
            $table->id();
            $table->string('url', 500);
            $table->string('page_type', 50);
            $table->unsignedBigInteger('content_id')->nullable();
            $table->string('locale', 5)->default('ko');
            $table->date('date');
            $table->integer('organic_views')->default(0);
            $table->integer('organic_clicks')->default(0);
            $table->decimal('avg_position', 5, 2)->nullable(); // Google Search Console
            $table->decimal('click_through_rate', 5, 2)->default(0);
            $table->json('keywords')->nullable(); // top performing keywords
            $table->integer('backlinks_count')->default(0);
            $table->decimal('page_speed_score', 3, 1)->nullable(); // 0-100
            $table->timestamps();
            
            $table->unique(['url', 'date']);
            $table->index(['page_type', 'date']);
            $table->index(['date', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo_analytics');
        Schema::dropIfExists('active_visitors');
        Schema::dropIfExists('search_analytics');
        Schema::dropIfExists('content_analytics');
        Schema::dropIfExists('user_sessions');
        Schema::dropIfExists('page_views');
    }
};
