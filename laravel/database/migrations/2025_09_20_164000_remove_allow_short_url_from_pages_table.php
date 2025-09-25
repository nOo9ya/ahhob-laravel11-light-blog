<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * 모든 페이지가 /{slug} 형태로 통합되므로 allow_short_url 필드 제거
     */
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // allow_short_url 필드가 존재하는 경우에만 제거
            if (Schema::hasColumn('pages', 'allow_short_url')) {
                $table->dropColumn('allow_short_url');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // 롤백 시 allow_short_url 필드 복구
            $table->boolean('allow_short_url')->default(false)->after('is_featured');
        });
    }
};