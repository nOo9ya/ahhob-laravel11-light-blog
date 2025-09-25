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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // 원본 파일명
            $table->string('file_name'); // 저장된 파일명 (UUID 등)
            $table->string('mime_type'); // MIME 타입 (image/jpeg, image/png 등)
            $table->string('disk')->default('public'); // 저장 디스크 (public, s3 등)
            $table->string('path'); // 파일 경로
            $table->string('url'); // 접근 가능한 URL
            $table->bigInteger('size'); // 파일 크기 (bytes)
            $table->json('metadata')->nullable(); // 이미지 메타데이터 (width, height, exif 등)
            $table->string('alt_text')->nullable(); // 이미지 대체 텍스트 (접근성)
            $table->string('caption')->nullable(); // 이미지 캡션
            $table->enum('type', ['image', 'document', 'video', 'audio', 'other'])->default('image'); // 미디어 타입
            $table->enum('status', ['active', 'processing', 'failed', 'archived'])->default('active'); // 처리 상태
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade'); // 업로더
            $table->timestamps();

            // 인덱스 추가
            $table->index(['type', 'status']);
            $table->index(['uploaded_by', 'created_at']);
            $table->index('mime_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
