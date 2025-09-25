<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Comment;
use Spatie\Permission\Models\Role;

class CommentControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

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
    public function 관리자는_댓글_목록을_볼_수_있다()
    {
        // Given: 댓글들이 존재
        Comment::factory()->count(5)->create();

        // When: 관리자가 댓글 목록에 접근
        $response = $this->actingAs($this->admin)->get('/admin/comments');

        // Then: 성공적으로 응답
        $response->assertStatus(200);
        $response->assertViewIs('admin.comments.index');
        $response->assertViewHas('comments');
    }

    /** @test */
    public function 익명_사용자가_댓글을_작성할_수_있다()
    {
        // Given: 발행된 포스트가 존재
        $post = Post::factory()->published()->create();

        // When: 익명 사용자가 댓글 작성
        $commentData = [
            'content' => '테스트 댓글 내용입니다.',
            'author_name' => '익명 사용자',
            'author_email' => 'anonymous@example.com',
        ];

        $response = $this->post("/posts/{$post->slug}/comments", $commentData);

        // Then: 댓글이 생성됨
        $response->assertRedirect();
        $this->assertDatabaseHas('comments', [
            'content' => '테스트 댓글 내용입니다.',
            'author_name' => '익명 사용자',
            'post_id' => $post->id,
            'is_anonymous' => true,
        ]);
    }

    /** @test */
    public function 등록_사용자가_댓글을_작성할_수_있다()
    {
        // Given: 발행된 포스트와 등록 사용자가 존재
        $post = Post::factory()->published()->create();
        $user = User::factory()->create();

        // When: 등록 사용자가 댓글 작성
        $commentData = [
            'content' => '등록 사용자 댓글입니다.',
        ];

        $response = $this->actingAs($user)->post("/posts/{$post->slug}/comments", $commentData);

        // Then: 댓글이 생성됨
        $response->assertRedirect();
        $this->assertDatabaseHas('comments', [
            'content' => '등록 사용자 댓글입니다.',
            'user_id' => $user->id,
            'post_id' => $post->id,
            'is_anonymous' => false,
        ]);
    }

    /** @test */
    public function 관리자는_댓글을_승인할_수_있다()
    {
        // Given: 승인 대기 중인 댓글이 존재
        $comment = Comment::factory()->create(['status' => 'pending']);

        // When: 관리자가 댓글을 승인
        $response = $this->actingAs($this->admin)
                         ->patch("/admin/comments/{$comment->id}/approve");

        // Then: 댓글이 승인됨
        $response->assertRedirect();
        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'status' => 'approved',
        ]);
        $this->assertNotNull($comment->fresh()->approved_at);
    }

    /** @test */
    public function 관리자는_댓글을_스팸으로_표시할_수_있다()
    {
        // Given: 댓글이 존재
        $comment = Comment::factory()->create(['status' => 'pending']);

        // When: 관리자가 댓글을 스팸으로 표시
        $response = $this->actingAs($this->admin)
                         ->patch("/admin/comments/{$comment->id}/spam");

        // Then: 댓글이 스팸으로 표시됨
        $response->assertRedirect();
        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'status' => 'spam',
        ]);
    }

    /** @test */
    public function 관리자는_댓글을_삭제할_수_있다()
    {
        // Given: 댓글이 존재
        $comment = Comment::factory()->create();

        // When: 관리자가 댓글을 삭제
        $response = $this->actingAs($this->admin)
                         ->delete("/admin/comments/{$comment->id}");

        // Then: 댓글이 삭제됨
        $response->assertRedirect();
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    /** @test */
    public function 대댓글을_작성할_수_있다()
    {
        // Given: 포스트와 부모 댓글이 존재
        $post = Post::factory()->published()->create();
        $parentComment = Comment::factory()->create(['post_id' => $post->id]);

        // When: 대댓글 작성
        $replyData = [
            'content' => '대댓글 내용입니다.',
            'author_name' => '대댓글 작성자',
            'author_email' => 'reply@example.com',
            'parent_id' => $parentComment->id,
        ];

        $response = $this->post("/posts/{$post->slug}/comments", $replyData);

        // Then: 대댓글이 생성됨
        $response->assertRedirect();
        $this->assertDatabaseHas('comments', [
            'content' => '대댓글 내용입니다.',
            'parent_id' => $parentComment->id,
            'post_id' => $post->id,
        ]);
    }

    /** @test */
    public function 댓글_내용은_필수_입력_항목이다()
    {
        // Given: 포스트가 존재
        $post = Post::factory()->published()->create();

        // When: 내용 없이 댓글 작성 시도
        $commentData = [
            'author_name' => '작성자',
            'author_email' => 'author@example.com',
        ];

        $response = $this->post("/posts/{$post->slug}/comments", $commentData);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('content');
    }

    /** @test */
    public function 익명_댓글시_이름과_이메일은_필수다()
    {
        // Given: 포스트가 존재
        $post = Post::factory()->published()->create();

        // When: 이름과 이메일 없이 익명 댓글 작성 시도
        $commentData = [
            'content' => '댓글 내용',
        ];

        $response = $this->post("/posts/{$post->slug}/comments", $commentData);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors(['author_name', 'author_email']);
    }

    /** @test */
    public function 스팸_필터가_작동한다()
    {
        // Given: 포스트가 존재하고 스팸성 댓글 데이터
        $post = Post::factory()->published()->create();
        $spamContent = 'Click here for free money! http://spam.com Visit now!';

        // When: 스팸성 댓글 작성
        $commentData = [
            'content' => $spamContent,
            'author_name' => '스팸 사용자',
            'author_email' => 'spam@example.com',
        ];

        $response = $this->post("/posts/{$post->slug}/comments", $commentData);

        // Then: 댓글이 스팸으로 분류됨
        $comment = Comment::where('content', $spamContent)->first();
        $this->assertNotNull($comment);
        $this->assertGreaterThan(50, $comment->spam_score); // 높은 스팸 점수
    }

    /** @test */
    public function 댓글_상태별_필터링이_작동한다()
    {
        // Given: 다양한 상태의 댓글들이 존재
        Comment::factory()->approved()->count(3)->create();
        Comment::factory()->spam()->count(2)->create();
        Comment::factory()->create(['status' => 'pending']);

        // When: 승인된 댓글만 필터링
        $response = $this->actingAs($this->admin)
                         ->get('/admin/comments?status=approved');

        // Then: 승인된 댓글만 표시됨
        $response->assertStatus(200);
        $response->assertViewHas('comments');
    }

    /** @test */
    public function 비인증_사용자는_댓글_관리_페이지에_접근할_수_없다()
    {
        // When: 비인증 사용자가 댓글 관리 페이지에 접근
        $response = $this->get('/admin/comments');

        // Then: 로그인 페이지로 리다이렉트
        $response->assertRedirect('/admin/login');
    }

    /** @test */
    public function 댓글_벌크_액션이_작동한다()
    {
        // Given: 여러 댓글이 존재
        $comments = Comment::factory()->count(3)->create(['status' => 'pending']);
        $commentIds = $comments->pluck('id')->toArray();

        // When: 벌크 승인 액션 실행
        $response = $this->actingAs($this->admin)
                         ->patch('/admin/comments/bulk-action', [
                             'action' => 'approve',
                             'comment_ids' => $commentIds,
                         ]);

        // Then: 모든 댓글이 승인됨
        $response->assertRedirect();
        foreach ($commentIds as $id) {
            $this->assertDatabaseHas('comments', [
                'id' => $id,
                'status' => 'approved',
            ]);
        }
    }
}
