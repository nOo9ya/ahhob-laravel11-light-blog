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
        Schema::create('blog_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique()->comment('설정 키 (예: comment_settings, general_settings)');
            $table->json('value')->comment('설정값 (JSON 형태로 저장)');
            $table->string('category')->default('general')->comment('설정 카테고리');
            $table->string('description')->nullable()->comment('설정에 대한 설명');
            $table->boolean('is_active')->default(true)->comment('설정 활성화 여부');
            $table->timestamps();

            $table->index(['category', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_settings');
    }
};
