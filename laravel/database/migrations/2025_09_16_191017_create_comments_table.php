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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('posts')->onDelete('cascade'); // 포스트 참조
            $table->foreignId('parent_id')->nullable()->constrained('comments')->onDelete('cascade'); // 대댓글을 위한 자기 참조
            $table->string('author_name'); // 작성자 이름
            $table->string('author_email'); // 작성자 이메일
            $table->string('author_website')->nullable(); // 작성자 웹사이트 (선택)
            $table->text('content'); // 댓글 내용
            $table->enum('status', ['pending', 'approved', 'spam', 'trash'])->default('pending'); // 승인 상태
            $table->ipAddress('author_ip')->nullable(); // 작성자 IP
            $table->string('user_agent')->nullable(); // 브라우저 정보
            $table->json('metadata')->nullable(); // 추가 메타데이터
            $table->timestamps();

            // 인덱스 추가
            $table->index(['post_id', 'status']);
            $table->index(['parent_id']);
            $table->index(['status', 'created_at']);
            $table->index('author_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
