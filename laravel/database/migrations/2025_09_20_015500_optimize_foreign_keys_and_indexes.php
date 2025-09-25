<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * 외래키 제약조건 최적화 및 인덱스 성능 향상을 위한 마이그레이션
 *
 * 주요 개선사항:
 * 1. media 테이블의 uploaded_by 외래키를 CASCADE에서 SET NULL로 변경 (사용자 삭제 시 미디어 보존)
 * 2. 검색 및 정렬 성능 최적화를 위한 복합 인덱스 추가
 * 3. 전문 검색을 위한 fulltext 인덱스 추가
 * 4. 안전한 마이그레이션을 위한 외래키 제약조건 임시 비활성화
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * 마이그레이션 실행
     */
    public function up(): void
    {
        // 안전한 마이그레이션을 위해 외래키 제약조건 임시 비활성화
        Schema::withoutForeignKeyConstraints(function () {

            // 1. media 테이블 외래키 제약조건 수정
            Schema::table('media', function (Blueprint $table) {
                // 기존 외래키 제약조건이 존재하면 삭제
                $foreignKeys = Schema::getForeignKeys('media');
                $hasUploadedByForeignKey = collect($foreignKeys)->contains(function ($key) {
                    return in_array('uploaded_by', $key['columns']);
                });

                if ($hasUploadedByForeignKey) {
                    $table->dropForeign(['uploaded_by']);
                }

                // uploaded_by 컬럼을 nullable로 변경 (SET NULL 제약조건 적용을 위해)
                $table->unsignedBigInteger('uploaded_by')->nullable()->change();

                // 새로운 외래키 제약조건 추가 (SET NULL - 사용자 삭제 시 미디어 보존)
                $table->foreign('uploaded_by')
                    ->references('id')
                    ->on('users')
                    ->onDelete('set null');
            });

            // 2. posts 테이블 성능 최적화 인덱스 추가
            Schema::table('posts', function (Blueprint $table) {
                // 복합 인덱스: 카테고리별 게시 상태 및 날짜 정렬 (자주 사용되는 쿼리 패턴)
                $table->index(['category_id', 'status', 'published_at'], 'posts_category_status_date_index');

                // 복합 인덱스: 사용자별 상태 및 생성일 정렬 (작성자 페이지 최적화)
                $table->index(['user_id', 'status', 'created_at'], 'posts_user_status_created_index');

                // 복합 인덱스: 추천 포스트 및 게시 날짜 정렬 (메인 페이지 최적화)
                $table->index(['is_featured', 'status', 'published_at'], 'posts_featured_status_date_index');

                // 뷰 수 정렬을 위한 인덱스 (인기 포스트 조회 최적화)
                $table->index(['view_count', 'status'], 'posts_views_status_index');
            });

            // 3. categories 테이블 성능 최적화 인덱스 추가
            Schema::table('categories', function (Blueprint $table) {
                // 복합 인덱스: 활성 상태 및 정렬 순서 (카테고리 목록 최적화)
                $table->index(['is_active', 'sort_order'], 'categories_active_sort_index');

                // 복합 인덱스: 부모 카테고리별 정렬 순서 (계층 구조 최적화)
                $table->index(['parent_id', 'sort_order'], 'categories_parent_sort_index');
            });

            // 4. comments 테이블 성능 최적화 인덱스 추가
            Schema::table('comments', function (Blueprint $table) {
                // 복합 인덱스: 이메일별 상태 및 생성일 (스팸 관리 최적화)
                $table->index(['author_email', 'status', 'created_at'], 'comments_email_status_created_index');

                // IP 주소 기반 검색 인덱스 (보안 관리 최적화)
                $table->index(['author_ip', 'created_at'], 'comments_ip_created_index');
            });

            // 5. tags 테이블 성능 최적화 인덱스 추가
            Schema::table('tags', function (Blueprint $table) {
                // 이름 검색을 위한 인덱스 (태그 자동완성 최적화)
                $table->index(['name'], 'tags_name_index');
            });

            // 6. post_tag 테이블 성능 최적화 인덱스 추가
            Schema::table('post_tag', function (Blueprint $table) {
                // 태그별 포스트 조회 최적화 (기존 primary key와 다른 방향)
                $table->index(['tag_id', 'created_at'], 'post_tag_tag_created_index');
            });

            // 7. post_media 테이블 성능 최적화 인덱스 추가
            Schema::table('post_media', function (Blueprint $table) {
                // 미디어별 포스트 조회 최적화
                $table->index(['media_id', 'usage_type'], 'post_media_media_usage_index');

                // 용도별 정렬 순서 최적화
                $table->index(['usage_type', 'sort_order'], 'post_media_usage_sort_index');
            });
        });

        // 8. 전문 검색을 위한 fulltext 인덱스 추가 (외래키 제약조건과 별개로 처리)
        // MariaDB/MySQL에서 fulltext 인덱스 지원
        if (Schema::hasTable('posts')) {
            Schema::table('posts', function (Blueprint $table) {
                // 포스트 제목과 내용에 대한 전문 검색 인덱스
                $table->fullText(['title', 'excerpt', 'content'], 'posts_fulltext_search_index');
            });
        }

        if (Schema::hasTable('categories')) {
            Schema::table('categories', function (Blueprint $table) {
                // 카테고리 이름과 설명에 대한 전문 검색 인덱스
                $table->fullText(['name', 'description'], 'categories_fulltext_search_index');
            });
        }

        if (Schema::hasTable('tags')) {
            Schema::table('tags', function (Blueprint $table) {
                // 태그 이름과 설명에 대한 전문 검색 인덱스
                $table->fullText(['name', 'description'], 'tags_fulltext_search_index');
            });
        }
    }

    /**
     * Reverse the migrations.
     * 마이그레이션 롤백
     */
    public function down(): void
    {
        // 안전한 롤백을 위해 외래키 제약조건 임시 비활성화
        Schema::withoutForeignKeyConstraints(function () {

            // 1. media 테이블 외래키 제약조건 원복
            Schema::table('media', function (Blueprint $table) {
                // 현재 외래키 제약조건 삭제
                $table->dropForeign(['uploaded_by']);

                // uploaded_by 컬럼을 다시 not null로 변경
                $table->unsignedBigInteger('uploaded_by')->nullable(false)->change();

                // 원래 외래키 제약조건 복구 (CASCADE)
                $table->foreign('uploaded_by')
                    ->references('id')
                    ->on('users')
                    ->onDelete('cascade');
            });

            // 2. posts 테이블 인덱스 제거
            Schema::table('posts', function (Blueprint $table) {
                $table->dropIndex('posts_category_status_date_index');
                $table->dropIndex('posts_user_status_created_index');
                $table->dropIndex('posts_featured_status_date_index');
                $table->dropIndex('posts_views_status_index');

                // fulltext 인덱스 제거
                $table->dropFullText('posts_fulltext_search_index');
            });

            // 3. categories 테이블 인덱스 제거
            Schema::table('categories', function (Blueprint $table) {
                $table->dropIndex('categories_active_sort_index');
                $table->dropIndex('categories_parent_sort_index');

                // fulltext 인덱스 제거
                $table->dropFullText('categories_fulltext_search_index');
            });

            // 4. comments 테이블 인덱스 제거
            Schema::table('comments', function (Blueprint $table) {
                $table->dropIndex('comments_email_status_created_index');
                $table->dropIndex('comments_ip_created_index');
            });

            // 5. tags 테이블 인덱스 제거
            Schema::table('tags', function (Blueprint $table) {
                $table->dropIndex('tags_name_index');

                // fulltext 인덱스 제거
                $table->dropFullText('tags_fulltext_search_index');
            });

            // 6. post_tag 테이블 인덱스 제거
            Schema::table('post_tag', function (Blueprint $table) {
                $table->dropIndex('post_tag_tag_created_index');
            });

            // 7. post_media 테이블 인덱스 제거
            Schema::table('post_media', function (Blueprint $table) {
                $table->dropIndex('post_media_media_usage_index');
                $table->dropIndex('post_media_usage_sort_index');
            });
        });
    }
};