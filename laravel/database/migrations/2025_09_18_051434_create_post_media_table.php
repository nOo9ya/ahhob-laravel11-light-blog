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
        Schema::create('post_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('posts')->onDelete('cascade');
            $table->foreignId('media_id')->constrained('media')->onDelete('cascade');
            $table->integer('sort_order')->default(0); // 미디어 파일 정렬 순서
            $table->enum('usage_type', ['content', 'featured', 'gallery', 'attachment'])->default('content'); // 사용 용도
            $table->text('description')->nullable(); // 개별 미디어 설명
            $table->timestamps();

            // 복합 유니크 키 (같은 포스트에 같은 미디어 중복 방지)
            $table->unique(['post_id', 'media_id']);

            // 인덱스 추가
            $table->index(['post_id', 'sort_order']);
            $table->index(['usage_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_media');
    }
};
