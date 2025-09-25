<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;
use Spatie\Permission\Models\Role;

/**
 * Post Controller Feature Tests
 * 포스트 컨트롤러 기능 테스트
 *
 * 관리자 포스트 CRUD 기능에 대한 통합 테스트를 수행합니다.
 * 권한 검증, 유효성 검사, 비즈니스 로직 동작을 확인합니다.
 */
class PostControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * Set up the test case.
     * 테스트 케이스 설정
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        // 관리자 역할 생성
        Role::create(['name' => 'admin']);
        
        // 테스트용 관리자 사용자 생성
        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    /** @test */
    public function 관리자는_포스트_목록을_볼_수_있다()
    {
        // Given: 포스트들이 존재
        Post::factory()->count(5)->create();

        // When: 관리자가 포스트 목록에 접근
        $response = $this->actingAs($this->admin)->get('/admin/posts');

        // Then: 성공적으로 응답
        $response->assertStatus(200);
        $response->assertViewIs('admin.posts.index');
        $response->assertViewHas('posts');
    }

    /** @test */
    public function 관리자는_포스트를_생성할_수_있다()
    {
        // Given: 카테고리가 존재
        $category = Category::factory()->create();

        // When: 관리자가 포스트를 생성
        $postData = [
            'title' => '테스트 포스트 제목',
            'slug' => 'test-post-title',
            'content' => '테스트 포스트 내용입니다.',
            'excerpt' => '테스트 포스트 요약',
            'status' => 'published',
            'category_id' => $category->id,
            'meta_description' => '테스트 메타 설명',
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/posts', $postData);

        // Then: 포스트가 생성되고 리다이렉트
        $response->assertRedirect();
        $this->assertDatabaseHas('posts', [
            'title' => '테스트 포스트 제목',
            'slug' => 'test-post-title',
            'user_id' => $this->admin->id,
        ]);
    }

    /** @test */
    public function 관리자는_포스트를_수정할_수_있다()
    {
        // Given: 포스트가 존재
        $post = Post::factory()->create(['user_id' => $this->admin->id]);

        // When: 관리자가 포스트를 수정
        $updateData = [
            'title' => '수정된 제목',
            'slug' => 'updated-title',
            'content' => '수정된 내용',
            'status' => 'published',
            'category_id' => $post->category_id,
        ];

        $response = $this->actingAs($this->admin)
                         ->put("/admin/posts/{$post->id}", $updateData);

        // Then: 포스트가 수정됨
        $response->assertRedirect();
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => '수정된 제목',
        ]);
    }

    /** @test */
    public function 관리자는_포스트를_삭제할_수_있다()
    {
        // Given: 포스트가 존재
        $post = Post::factory()->create(['user_id' => $this->admin->id]);

        // When: 관리자가 포스트를 삭제
        $response = $this->actingAs($this->admin)
                         ->delete("/admin/posts/{$post->id}");

        // Then: 포스트가 소프트 삭제됨
        $response->assertRedirect();
        $this->assertSoftDeleted('posts', ['id' => $post->id]);
    }

    /** @test */
    public function 포스트에_태그를_연결할_수_있다()
    {
        // Given: 포스트와 태그들이 존재
        $post = Post::factory()->create(['user_id' => $this->admin->id]);
        $tags = Tag::factory()->count(3)->create();

        // When: 포스트에 태그를 연결
        $updateData = [
            'title' => $post->title,
            'content' => $post->content,
            'status' => $post->status,
            'category_id' => $post->category_id,
            'tags' => $tags->pluck('id')->toArray(),
        ];

        $response = $this->actingAs($this->admin)
                         ->put("/admin/posts/{$post->id}", $updateData);

        // Then: 태그가 연결됨
        $response->assertRedirect();
        $this->assertEquals(3, $post->fresh()->tags()->count());
    }

    /** @test */
    public function 비인증_사용자는_관리자_포스트_페이지에_접근할_수_없다()
    {
        // When: 비인증 사용자가 관리자 포스트 페이지에 접근
        $response = $this->get('/admin/posts');

        // Then: 로그인 페이지로 리다이렉트
        $response->assertRedirect('/admin/login');
    }

    /** @test */
    public function 포스트_제목은_필수_입력_항목이다()
    {
        // When: 제목 없이 포스트 생성 시도
        $postData = [
            'content' => '내용만 있는 포스트',
            'status' => 'draft',
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/posts', $postData);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('title');
    }

    /** @test */
    public function 발행된_포스트는_공개_페이지에서_볼_수_있다()
    {
        // Given: 발행된 포스트가 존재
        $post = Post::factory()->published()->create();

        // When: 공개 페이지에서 포스트에 접근
        $response = $this->get("/posts/{$post->slug}");

        // Then: 포스트가 표시됨
        $response->assertStatus(200);
        $response->assertSee($post->title);
        $response->assertSee($post->content);
    }

    /** @test */
    public function 초안_포스트는_공개_페이지에서_볼_수_없다()
    {
        // Given: 초안 포스트가 존재
        $post = Post::factory()->create(['status' => 'draft']);

        // When: 공개 페이지에서 포스트에 접근
        $response = $this->get("/posts/{$post->slug}");

        // Then: 404 응답
        $response->assertStatus(404);
    }

    /** @test */
    public function 포스트_조회수가_증가한다()
    {
        // Given: 발행된 포스트가 존재
        $post = Post::factory()->published()->create(['view_count' => 0]);

        // When: 포스트를 조회
        $this->get("/posts/{$post->slug}");

        // Then: 조회수가 증가함
        $this->assertEquals(1, $post->fresh()->view_count);
    }
}
