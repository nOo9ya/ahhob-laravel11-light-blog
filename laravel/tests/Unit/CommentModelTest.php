<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class CommentModelTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $post;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $category = Category::factory()->create();
        $this->post = Post::factory()->create([
            'category_id' => $category->id,
            'user_id' => $this->user->id,
        ]);
    }

    /** @test */
    public function 댓글이_승인된_상태인지_확인할_수_있다()
    {
        $approvedComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_APPROVED,
        ]);

        $pendingComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_PENDING,
        ]);

        $this->assertTrue($approvedComment->isApproved());
        $this->assertFalse($pendingComment->isApproved());
    }

    /** @test */
    public function 댓글이_대기_상태인지_확인할_수_있다()
    {
        $pendingComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_PENDING,
        ]);

        $approvedComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_APPROVED,
        ]);

        $this->assertTrue($pendingComment->isPending());
        $this->assertFalse($approvedComment->isPending());
    }

    /** @test */
    public function 댓글이_스팸인지_확인할_수_있다()
    {
        $spamComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_SPAM,
        ]);

        $normalComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_APPROVED,
        ]);

        $this->assertTrue($spamComment->isSpam());
        $this->assertFalse($normalComment->isSpam());
    }

    /** @test */
    public function 댓글이_휴지통에_있는지_확인할_수_있다()
    {
        $trashedComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_TRASH,
        ]);

        $normalComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_APPROVED,
        ]);

        $this->assertTrue($trashedComment->isTrashed());
        $this->assertFalse($normalComment->isTrashed());
    }

    /** @test */
    public function 댓글이_익명_댓글인지_확인할_수_있다()
    {
        $anonymousComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'user_id' => null,
            'author_name' => 'Anonymous User',
        ]);

        $userComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'user_id' => $this->user->id,
        ]);

        $this->assertTrue($anonymousComment->isAnonymous());
        $this->assertFalse($userComment->isAnonymous());
    }

    /** @test */
    public function 댓글이_답글인지_확인할_수_있다()
    {
        $parentComment = Comment::factory()->create([
            'post_id' => $this->post->id,
        ]);

        $replyComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'parent_id' => $parentComment->id,
        ]);

        $this->assertTrue($replyComment->isReply());
        $this->assertFalse($parentComment->isReply());
    }

    /** @test */
    public function 부모_댓글_관계가_올바르게_작동한다()
    {
        $parentComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'content' => 'Parent comment',
        ]);

        $replyComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'parent_id' => $parentComment->id,
            'content' => 'Reply comment',
        ]);

        $this->assertEquals($parentComment->id, $replyComment->parent_id);
        $this->assertEquals('Parent comment', $replyComment->parent->content);
        $this->assertInstanceOf(Comment::class, $replyComment->parent);
    }

    /** @test */
    public function 자식_댓글_관계가_올바르게_작동한다()
    {
        $parentComment = Comment::factory()->create([
            'post_id' => $this->post->id,
        ]);

        $reply1 = Comment::factory()->create([
            'post_id' => $this->post->id,
            'parent_id' => $parentComment->id,
            'content' => 'First reply',
        ]);

        $reply2 = Comment::factory()->create([
            'post_id' => $this->post->id,
            'parent_id' => $parentComment->id,
            'content' => 'Second reply',
        ]);

        $this->assertCount(2, $parentComment->replies);
        $this->assertTrue($parentComment->replies->contains('content', 'First reply'));
        $this->assertTrue($parentComment->replies->contains('content', 'Second reply'));
    }

    /** @test */
    public function 포스트_관계가_올바르게_작동한다()
    {
        $comment = Comment::factory()->create([
            'post_id' => $this->post->id,
        ]);

        $this->assertEquals($this->post->id, $comment->post_id);
        $this->assertEquals($this->post->title, $comment->post->title);
        $this->assertInstanceOf(Post::class, $comment->post);
    }

    /** @test */
    public function 사용자_관계가_올바르게_작동한다()
    {
        $comment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'user_id' => $this->user->id,
        ]);

        $this->assertEquals($this->user->id, $comment->user_id);
        $this->assertEquals($this->user->name, $comment->user->name);
        $this->assertInstanceOf(User::class, $comment->user);
    }

    /** @test */
    public function 승인된_댓글만_조회하는_스코프가_작동한다()
    {
        Comment::factory()->count(2)->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_APPROVED,
        ]);

        Comment::factory()->count(3)->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_PENDING,
        ]);

        $approvedComments = Comment::approved()->get();

        $this->assertCount(2, $approvedComments);
    }

    /** @test */
    public function 대기_중인_댓글만_조회하는_스코프가_작동한다()
    {
        Comment::factory()->count(3)->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_PENDING,
        ]);

        Comment::factory()->count(2)->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_APPROVED,
        ]);

        $pendingComments = Comment::pending()->get();

        $this->assertCount(3, $pendingComments);
    }

    /** @test */
    public function 스팸_댓글만_조회하는_스코프가_작동한다()
    {
        Comment::factory()->count(2)->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_SPAM,
        ]);

        Comment::factory()->count(3)->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_APPROVED,
        ]);

        $spamComments = Comment::spam()->get();

        $this->assertCount(2, $spamComments);
    }

    /** @test */
    public function 최근_댓글_조회_스코프가_작동한다()
    {
        Comment::factory()->create([
            'post_id' => $this->post->id,
            'created_at' => Carbon::now()->subDays(2),
        ]);

        Comment::factory()->create([
            'post_id' => $this->post->id,
            'created_at' => Carbon::now()->subDay(),
        ]);

        Comment::factory()->create([
            'post_id' => $this->post->id,
            'created_at' => Carbon::now(),
        ]);

        $recentComments = Comment::recent(2)->get();

        $this->assertCount(2, $recentComments);
        $this->assertTrue($recentComments->first()->created_at->isAfter($recentComments->last()->created_at));
    }

    /** @test */
    public function 특정_포스트의_댓글만_조회하는_스코프가_작동한다()
    {
        $anotherPost = Post::factory()->create([
            'category_id' => $this->post->category_id,
            'user_id' => $this->user->id,
        ]);

        Comment::factory()->count(3)->create([
            'post_id' => $this->post->id,
        ]);

        Comment::factory()->count(2)->create([
            'post_id' => $anotherPost->id,
        ]);

        $postComments = Comment::forPost($this->post->id)->get();

        $this->assertCount(3, $postComments);
    }

    /** @test */
    public function 댓글을_승인할_수_있다()
    {
        $comment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_PENDING,
        ]);

        $comment->approve();

        $this->assertEquals(Comment::STATUS_APPROVED, $comment->fresh()->status);
        $this->assertNotNull($comment->fresh()->approved_at);
    }

    /** @test */
    public function 댓글을_거부할_수_있다()
    {
        $comment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_PENDING,
        ]);

        $comment->reject();

        $this->assertEquals(Comment::STATUS_REJECTED, $comment->fresh()->status);
    }

    /** @test */
    public function 댓글을_스팸으로_표시할_수_있다()
    {
        $comment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_APPROVED,
        ]);

        $comment->markAsSpam();

        $this->assertEquals(Comment::STATUS_SPAM, $comment->fresh()->status);
    }

    /** @test */
    public function 댓글을_휴지통으로_이동할_수_있다()
    {
        $comment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'status' => Comment::STATUS_APPROVED,
        ]);

        $comment->moveToTrash();

        $this->assertEquals(Comment::STATUS_TRASH, $comment->fresh()->status);
    }

    /** @test */
    public function 댓글의_작성자_이름을_가져올_수_있다()
    {
        $userComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'user_id' => $this->user->id,
        ]);

        $anonymousComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'user_id' => null,
            'author_name' => 'John Doe',
        ]);

        $this->assertEquals($this->user->name, $userComment->getAuthorName());
        $this->assertEquals('John Doe', $anonymousComment->getAuthorName());
    }

    /** @test */
    public function 댓글의_작성자_이메일을_가져올_수_있다()
    {
        $userComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'user_id' => $this->user->id,
        ]);

        $anonymousComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'user_id' => null,
            'author_email' => 'john@example.com',
        ]);

        $this->assertEquals($this->user->email, $userComment->getAuthorEmail());
        $this->assertEquals('john@example.com', $anonymousComment->getAuthorEmail());
    }

    /** @test */
    public function 댓글의_Gravatar_URL을_생성할_수_있다()
    {
        $comment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'author_email' => 'test@example.com',
        ]);

        $gravatarUrl = $comment->getGravatarUrl();

        $this->assertStringContainsString('gravatar.com', $gravatarUrl);
        $this->assertStringContainsString(md5('test@example.com'), $gravatarUrl);
    }

    /** @test */
    public function 댓글의_스팸_점수를_계산할_수_있다()
    {
        $normalComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'content' => 'This is a normal comment.',
        ]);

        $suspiciousComment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'content' => 'Buy cheap pills online! Visit http://spam-site.com',
        ]);

        $this->assertEquals(0, $normalComment->getSpamScore());
        $this->assertGreaterThan(0, $suspiciousComment->getSpamScore());
    }

    /** @test */
    public function 댓글의_깊이를_계산할_수_있다()
    {
        $level1Comment = Comment::factory()->create([
            'post_id' => $this->post->id,
        ]);

        $level2Comment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'parent_id' => $level1Comment->id,
        ]);

        $level3Comment = Comment::factory()->create([
            'post_id' => $this->post->id,
            'parent_id' => $level2Comment->id,
        ]);

        $this->assertEquals(0, $level1Comment->getDepth());
        $this->assertEquals(1, $level2Comment->getDepth());
        $this->assertEquals(2, $level3Comment->getDepth());
    }

    /** @test */
    public function 댓글에_답글이_있는지_확인할_수_있다()
    {
        $parentComment = Comment::factory()->create([
            'post_id' => $this->post->id,
        ]);

        $childlessComment = Comment::factory()->create([
            'post_id' => $this->post->id,
        ]);

        Comment::factory()->create([
            'post_id' => $this->post->id,
            'parent_id' => $parentComment->id,
        ]);

        $this->assertTrue($parentComment->hasReplies());
        $this->assertFalse($childlessComment->hasReplies());
    }
}
