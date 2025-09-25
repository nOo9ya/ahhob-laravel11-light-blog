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
        Schema::create('tag_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');
            $table->string('locale', 2); // ko, en
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();

            // 하나의 태그에 대해 하나의 언어는 하나의 번역만
            $table->unique(['tag_id', 'locale']);
            
            // 인덱스
            $table->index(['locale', 'name']);
            $table->index(['tag_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tag_translations');
    }
};
