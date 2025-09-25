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
        Schema::create('category_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('locale', 2); // ko, en
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();

            // 하나의 카테고리에 대해 하나의 언어는 하나의 번역만
            $table->unique(['category_id', 'locale']);
            
            // 인덱스
            $table->index(['locale', 'name']);
            $table->index(['category_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_translations');
    }
};
