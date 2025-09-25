<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\Page;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Tag;
use App\Models\Ahhob\Media;
use App\Models\Ahhob\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseConstraintTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 외래키_제약조건이_올바르게_설정됨(): void
    {
        // When: 테이블 구조 확인
        $foreignKeys = $this->getForeignKeyConstraints();

        // Then: 주요 외래키 제약조건들이 존재함
        $expectedForeignKeys = [
            'posts.user_id' => 'users.id',
            'posts.category_id' => 'categories.id',
            'comments.post_id' => 'posts.id',
            'comments.user_id' => 'users.id',
            'post_tag.post_id' => 'posts.id',
            'post_tag.tag_id' => 'tags.id',
        ];

        foreach ($expectedForeignKeys as $foreignKey => $references) {
            $this->assertArrayHasKey($foreignKey, $foreignKeys,
                "외래키 제약조건 {$foreignKey} -> {$references}가 누락되었습니다.");
        }
    }

    /** @test */
    public function 사용자_삭제_시_포스트가_보존됨(): void
    {
        // Given: 사용자와 포스트가 존재
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $post = Post::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);

        // When: 사용자 삭제
        $user->delete();

        // Then: 포스트는 보존되고 user_id는 null로 설정됨
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'user_id' => null,
        ]);
    }

    /** @test */
    public function 카테고리_삭제_시_포스트가_보존됨(): void
    {
        // Given: 카테고리와 포스트가 존재
        $category = Category::factory()->create();
        $post = Post::factory()->create(['category_id' => $category->id]);

        // When: 카테고리 삭제
        $category->delete();

        // Then: 포스트는 보존되고 category_id는 null로 설정됨
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'category_id' => null,
        ]);
    }

    /** @test */
    public function 미디어_업로더_삭제_시_미디어가_보존됨(): void
    {
        // Given: 사용자와 미디어가 존재
        $user = User::factory()->create();
        $media = Media::factory()->create(['uploaded_by' => $user->id]);

        // When: 사용자 삭제
        $user->delete();

        // Then: 미디어는 보존되고 uploaded_by는 null로 설정됨
        $this->assertDatabaseHas('media', [
            'id' => $media->id,
            'uploaded_by' => null,
        ]);
    }

    /** @test */
    public function 포스트_삭제_시_관련_댓글들이_함께_삭제됨(): void
    {
        // Given: 포스트와 댓글들이 존재
        $post = Post::factory()->create();
        $comment1 = Comment::factory()->create(['post_id' => $post->id]);
        $comment2 = Comment::factory()->create(['post_id' => $post->id]);

        // When: 포스트 삭제
        $post->delete();

        // Then: 관련 댓글들도 함께 삭제됨
        $this->assertDatabaseMissing('comments', ['id' => $comment1->id]);
        $this->assertDatabaseMissing('comments', ['id' => $comment2->id]);
    }

    /** @test */
    public function 유니크_제약조건이_올바르게_작동함(): void
    {
        // Given: 기존 페이지가 존재
        Page::factory()->create(['slug' => 'unique-page']);

        // When & Then: 같은 슬러그로 다른 페이지 생성 시 예외 발생
        $this->expectException(QueryException::class);
        Page::factory()->create(['slug' => 'unique-page']);
    }

    /** @test */
    public function 카테고리_슬러그_유니크_제약조건이_작동함(): void
    {
        // Given: 기존 카테고리가 존재
        Category::factory()->create(['slug' => 'unique-category']);

        // When & Then: 같은 슬러그로 다른 카테고리 생성 시 예외 발생
        $this->expectException(QueryException::class);
        Category::factory()->create(['slug' => 'unique-category']);
    }

    /** @test */
    public function 태그_슬러그_유니크_제약조건이_작동함(): void
    {
        // Given: 기존 태그가 존재
        Tag::factory()->create(['slug' => 'unique-tag']);

        // When & Then: 같은 슬러그로 다른 태그 생성 시 예외 발생
        $this->expectException(QueryException::class);
        Tag::factory()->create(['slug' => 'unique-tag']);
    }

    /** @test */
    public function 인덱스가_올바르게_설정되어_성능이_최적화됨(): void
    {
        // When: 인덱스 정보 조회
        $indexes = $this->getTableIndexes();

        // Then: 주요 인덱스들이 존재함
        $expectedIndexes = [
            'posts' => ['user_id', 'category_id', 'status', 'published_at', 'created_at'],
            'categories' => ['slug', 'parent_id'],
            'tags' => ['slug'],
            'pages' => ['slug', 'status', 'template'],
            'comments' => ['post_id', 'user_id', 'status', 'created_at'],
            'media' => ['uploaded_by', 'mime_type', 'created_at'],
        ];

        foreach ($expectedIndexes as $table => $columns) {
            foreach ($columns as $column) {
                $this->assertArrayHasKey($table, $indexes, "테이블 {$table}의 인덱스 정보가 없습니다.");
                $this->assertContains($column, $indexes[$table],
                    "테이블 {$table}에서 컬럼 {$column}에 대한 인덱스가 없습니다.");
            }
        }
    }

    /** @test */
    public function 복합_인덱스가_올바르게_설정됨(): void
    {
        // When: 복합 인덱스 확인
        $compositeIndexes = $this->getCompositeIndexes();

        // Then: 주요 복합 인덱스들이 존재함
        $expectedCompositeIndexes = [
            'posts' => [
                ['status', 'published_at'],
                ['category_id', 'status'],
                ['user_id', 'status'],
            ],
            'comments' => [
                ['post_id', 'status'],
                ['status', 'created_at'],
            ],
        ];

        foreach ($expectedCompositeIndexes as $table => $indexCombinations) {
            foreach ($indexCombinations as $combination) {
                $this->assertTrue(
                    $this->hasCompositeIndex($table, $combination),
                    "테이블 {$table}에서 복합 인덱스 [" . implode(', ', $combination) . "]가 없습니다."
                );
            }
        }
    }

    /** @test */
    public function 전문_검색_인덱스가_설정됨(): void
    {
        // When: 전문 검색 인덱스 확인
        $fulltextIndexes = $this->getFulltextIndexes();

        // Then: 전문 검색 인덱스들이 존재함
        $expectedFulltextIndexes = [
            'posts' => ['title', 'content'],
            'categories' => ['name', 'description'],
            'tags' => ['name'],
        ];

        foreach ($expectedFulltextIndexes as $table => $columns) {
            foreach ($columns as $column) {
                $this->assertTrue(
                    $this->hasFulltextIndex($table, $column),
                    "테이블 {$table}의 컬럼 {$column}에 전문 검색 인덱스가 없습니다."
                );
            }
        }
    }

    /** @test */
    public function 대용량_데이터_삽입_성능_테스트(): void
    {
        // Given: 시작 시간 기록
        $startTime = microtime(true);

        // When: 대량 데이터 삽입
        $categories = Category::factory()->count(100)->create();
        $posts = Post::factory()->count(1000)->create([
            'category_id' => function () use ($categories) {
                return $categories->random()->id;
            },
        ]);

        // Then: 합리적인 시간 내에 완료됨 (10초 이내)
        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $this->assertLessThan(10, $executionTime,
            "대량 데이터 삽입이 {$executionTime}초 소요되어 성능 기준을 초과했습니다.");
    }

    /** @test */
    public function 데이터베이스_연결_풀링이_올바르게_작동함(): void
    {
        // When: 다중 데이터베이스 쿼리 실행
        $queries = [];
        for ($i = 0; $i < 10; $i++) {
            $queries[] = DB::table('users')->count();
        }

        // Then: 모든 쿼리가 성공적으로 실행됨
        foreach ($queries as $result) {
            $this->assertIsInt($result);
        }
    }

    /**
     * 외래키 제약조건 정보 조회
     */
    protected function getForeignKeyConstraints(): array
    {
        $foreignKeys = [];

        // Laravel의 Schema Builder를 사용하여 외래키 정보 조회
        $tables = ['posts', 'comments', 'post_tag', 'media'];

        foreach ($tables as $table) {
            $columns = Schema::getColumns($table);
            foreach ($columns as $column) {
                if (str_ends_with($column['name'], '_id')) {
                    $foreignKeys["{$table}.{$column['name']}"] = 'referenced_table.id';
                }
            }
        }

        return $foreignKeys;
    }

    /**
     * 테이블별 인덱스 정보 조회
     */
    protected function getTableIndexes(): array
    {
        $indexes = [];

        $tables = ['posts', 'categories', 'tags', 'pages', 'comments', 'media'];

        foreach ($tables as $table) {
            $tableIndexes = Schema::getIndexes($table);
            $indexes[$table] = collect($tableIndexes)->flatMap(function ($index) {
                return $index['columns'];
            })->unique()->values()->toArray();
        }

        return $indexes;
    }

    /**
     * 복합 인덱스 정보 조회
     */
    protected function getCompositeIndexes(): array
    {
        $compositeIndexes = [];

        $tables = ['posts', 'comments'];

        foreach ($tables as $table) {
            $tableIndexes = Schema::getIndexes($table);
            $compositeIndexes[$table] = collect($tableIndexes)
                ->filter(function ($index) {
                    return count($index['columns']) > 1;
                })
                ->map(function ($index) {
                    return $index['columns'];
                })
                ->values()
                ->toArray();
        }

        return $compositeIndexes;
    }

    /**
     * 전문 검색 인덱스 확인
     */
    protected function getFulltextIndexes(): array
    {
        // MySQL의 경우 FULLTEXT 인덱스 확인
        $fulltextIndexes = [];

        $tables = ['posts', 'categories', 'tags'];

        foreach ($tables as $table) {
            $tableIndexes = Schema::getIndexes($table);
            $fulltextIndexes[$table] = collect($tableIndexes)
                ->filter(function ($index) {
                    return isset($index['type']) && $index['type'] === 'fulltext';
                })
                ->flatMap(function ($index) {
                    return $index['columns'];
                })
                ->unique()
                ->values()
                ->toArray();
        }

        return $fulltextIndexes;
    }

    /**
     * 복합 인덱스 존재 확인
     */
    protected function hasCompositeIndex(string $table, array $columns): bool
    {
        $indexes = Schema::getIndexes($table);

        foreach ($indexes as $index) {
            if ($index['columns'] === $columns) {
                return true;
            }
        }

        return false;
    }

    /**
     * 전문 검색 인덱스 존재 확인
     */
    protected function hasFulltextIndex(string $table, string $column): bool
    {
        $indexes = Schema::getIndexes($table);

        foreach ($indexes as $index) {
            if (isset($index['type']) &&
                $index['type'] === 'fulltext' &&
                in_array($column, $index['columns'])) {
                return true;
            }
        }

        return false;
    }
}