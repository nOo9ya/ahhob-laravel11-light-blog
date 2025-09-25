<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;
use App\Models\Ahhob\Comment;
use App\Models\Ahhob\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BlogWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->category = Category::factory()->create(['name' => 'Technology']);
        
        Storage::fake('public');
    }

    public function test_전체_블로그_포스트_작성_워크플로우가_작동한다(): void
    {
        // 1. 관리자 로그인
        $this->actingAs($this->admin);

        // 2. 포스트 작성 페이지 접근
        $response = $this->get('/admin/posts/create');
        $response->assertStatus(200);

        // 3. 새 포스트 생성
        $response = $this->post('/admin/posts', [
            'title' => '통합 테스트 포스트',
            'content' => '이것은 통합 테스트를 위한 포스트 내용입니다.',
            'excerpt' => '짧은 요약 내용',
            'category_id' => $this->category->id,
            'status' => Post::STATUS_DRAFT,
            'meta_title' => 'SEO 제목',
            'meta_description' => 'SEO 설명',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('posts', [
            'title' => '통합 테스트 포스트',
            'status' => Post::STATUS_DRAFT,
        ]);

        $post = Post::where('title', '통합 테스트 포스트')->first();

        // 4. 포스트에 태그 추가
        $tag1 = Tag::factory()->create(['name' => 'Laravel']);
        $tag2 = Tag::factory()->create(['name' => 'Testing']);

        $response = $this->put("/admin/posts/{$post->id}", [
            'title' => $post->title,
            'content' => $post->content,
            'category_id' => $post->category_id,
            'status' => $post->status,
            'tags' => [$tag1->id, $tag2->id],
        ]);

        $post->refresh();
        $this->assertCount(2, $post->tags);

        // 5. 포스트 발행
        $response = $this->put("/admin/posts/{$post->id}", [
            'title' => $post->title,
            'content' => $post->content,
            'category_id' => $post->category_id,
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
            'tags' => [$tag1->id, $tag2->id],
        ]);

        $post->refresh();
        $this->assertEquals(Post::STATUS_PUBLISHED, $post->status);
        $this->assertNotNull($post->published_at);

        // 6. 공개 블로그에서 포스트 확인
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('통합 테스트 포스트');

        // 7. 포스트 상세 페이지 확인
        $response = $this->get("/post/{$post->slug}");
        $response->assertStatus(200);
        $response->assertSee('통합 테스트 포스트');
        $response->assertSee('이것은 통합 테스트를 위한 포스트 내용입니다.');

        // 8. 조회수 증가 확인
        $initialViewCount = $post->view_count;
        $response = $this->get("/post/{$post->slug}");
        $post->refresh();
        $this->assertEquals($initialViewCount + 1, $post->view_count);
    }

    public function test_댓글_작성_및_관리_워크플로우가_작동한다(): void
    {
        // 포스트 생성
        $post = Post::factory()->create([
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
        ]);

        // 1. 익명 댓글 작성
        $response = $this->post("/post/{$post->slug}/comments", [
            'author_name' => '익명 사용자',
            'author_email' => 'anonymous@example.com',
            'content' => '이것은 익명 댓글입니다.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'author_name' => '익명 사용자',
            'content' => '이것은 익명 댓글입니다.',
            'status' => Comment::STATUS_PENDING,
        ]);

        $comment = Comment::where('post_id', $post->id)->first();

        // 2. 관리자로 로그인하여 댓글 승인
        $this->actingAs($this->admin);

        $response = $this->get('/admin/comments');
        $response->assertStatus(200);
        $response->assertSee('익명 사용자');

        $response = $this->patch("/admin/comments/{$comment->id}/approve");
        $response->assertRedirect();

        $comment->refresh();
        $this->assertEquals(Comment::STATUS_APPROVED, $comment->status);

        // 3. 공개 페이지에서 승인된 댓글 확인
        $response = $this->get("/post/{$post->slug}");
        $response->assertSee('익명 사용자');
        $response->assertSee('이것은 익명 댓글입니다.');

        // 4. 인증된 사용자 댓글 작성
        $user = User::factory()->create(['name' => '인증 사용자']);
        $this->actingAs($user);

        $response = $this->post("/post/{$post->slug}/comments", [
            'content' => '이것은 인증된 사용자의 댓글입니다.',
        ]);

        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'user_id' => $user->id,
            'content' => '이것은 인증된 사용자의 댓글입니다.',
        ]);
    }

    public function test_미디어_업로드_및_포스트_연결_워크플로우가_작동한다(): void
    {
        $this->actingAs($this->admin);

        // 1. 미디어 업로드
        $file = UploadedFile::fake()->image('test-image.jpg', 800, 600);

        $response = $this->post('/admin/media/upload', [
            'file' => $file,
            'alt_text' => '테스트 이미지',
            'caption' => '테스트용 이미지입니다.',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('media', [
            'file_name' => 'test-image.jpg',
            'mime_type' => 'image/jpeg',
        ]);

        $media = Media::where('file_name', 'test-image.jpg')->first();

        // 2. 포스트 생성 시 미디어 연결
        $response = $this->post('/admin/posts', [
            'title' => '미디어가 포함된 포스트',
            'content' => "![테스트 이미지]({$media->getUrl()})\n\n이 포스트에는 이미지가 포함되어 있습니다.",
            'category_id' => $this->category->id,
            'status' => Post::STATUS_PUBLISHED,
            'featured_image' => $media->file_path,
        ]);

        $post = Post::where('title', '미디어가 포함된 포스트')->first();
        $this->assertNotNull($post);
        $this->assertEquals($media->file_path, $post->featured_image);

        // 3. 공개 페이지에서 이미지 확인
        $response = $this->get("/post/{$post->slug}");
        $response->assertSee($media->getUrl());
    }

    public function test_검색_기능_워크플로우가_작동한다(): void
    {
        // 테스트 데이터 생성
        $post1 = Post::factory()->create([
            'title' => 'Laravel 프레임워크 튜토리얼',
            'content' => 'Laravel은 PHP의 우아한 웹 프레임워크입니다.',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
        ]);

        $post2 = Post::factory()->create([
            'title' => 'Vue.js 시작하기',
            'content' => 'Vue.js는 사용자 인터페이스를 구축하기 위한 프로그레시브 프레임워크입니다.',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
        ]);

        $category2 = Category::factory()->create(['name' => 'Frontend']);

        // 1. 통합 검색 테스트
        $response = $this->get('/search?q=Laravel');
        $response->assertStatus(200);
        $response->assertSee('Laravel 프레임워크 튜토리얼');
        $response->assertDontSee('Vue.js 시작하기');

        // 2. 카테고리 검색 테스트
        $response = $this->get('/search?q=Technology&type=category');
        $response->assertStatus(200);
        $response->assertSee('Technology');

        // 3. 자동완성 API 테스트
        $response = $this->get('/api/search/autocomplete?q=Laravel');
        $response->assertStatus(200);
        $response->assertJsonFragment(['title' => 'Laravel 프레임워크 튜토리얼']);

        // 4. 빈 검색어 처리 테스트
        $response = $this->get('/search?q=');
        $response->assertStatus(200);
        $response->assertSee('검색어를 입력해주세요');
    }

    public function test_카테고리_계층구조_워크플로우가_작동한다(): void
    {
        $this->actingAs($this->admin);

        // 1. 루트 카테고리 생성
        $response = $this->post('/admin/categories', [
            'name' => '프로그래밍',
            'description' => '프로그래밍 관련 글들',
            'is_active' => true,
        ]);

        $parentCategory = Category::where('name', '프로그래밍')->first();

        // 2. 자식 카테고리 생성
        $response = $this->post('/admin/categories', [
            'name' => '웹 개발',
            'description' => '웹 개발 관련 글들',
            'parent_id' => $parentCategory->id,
            'is_active' => true,
        ]);

        $childCategory = Category::where('name', '웹 개발')->first();

        // 3. 자식 카테고리에 포스트 생성
        $post = Post::factory()->create([
            'title' => '웹 개발 가이드',
            'category_id' => $childCategory->id,
            'user_id' => $this->admin->id,
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        // 4. 카테고리 페이지에서 계층구조 확인
        $response = $this->get("/category/{$parentCategory->slug}");
        $response->assertStatus(200);
        $response->assertSee('프로그래밍');

        $response = $this->get("/category/{$childCategory->slug}");
        $response->assertStatus(200);
        $response->assertSee('웹 개발');
        $response->assertSee('웹 개발 가이드');

        // 5. 관리자 페이지에서 계층구조 확인
        $response = $this->get('/admin/categories');
        $response->assertStatus(200);
        $response->assertSee('프로그래밍');
        $response->assertSee('웹 개발');
    }

    public function test_RSS_피드_생성_워크플로우가_작동한다(): void
    {
        // 테스트 포스트 생성
        Post::factory()->count(3)->create([
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
        ]);

        // 1. RSS 피드 확인
        $response = $this->get('/rss');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8');

        // 2. Atom 피드 확인
        $response = $this->get('/atom');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/atom+xml; charset=UTF-8');

        // 3. 카테고리별 RSS 피드 확인
        $response = $this->get("/category/{$this->category->slug}/rss");
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    public function test_SEO_메타태그_생성_워크플로우가_작동한다(): void
    {
        // SEO 메타데이터가 포함된 포스트 생성
        $post = Post::factory()->create([
            'title' => 'SEO 최적화된 포스트',
            'meta_title' => 'SEO 제목 - 최고의 가이드',
            'meta_description' => 'SEO 최적화에 대한 완벽한 가이드입니다.',
            'meta_keywords' => 'SEO, 검색엔진최적화, 마케팅',
            'og_title' => 'Facebook용 제목',
            'og_description' => 'Facebook 공유용 설명',
            'twitter_title' => 'Twitter용 제목',
            'twitter_description' => 'Twitter 공유용 설명',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
        ]);

        // 포스트 페이지에서 메타태그 확인
        $response = $this->get("/post/{$post->slug}");
        $response->assertStatus(200);
        
        // Basic meta tags
        $response->assertSee('<title>SEO 제목 - 최고의 가이드</title>', false);
        $response->assertSee('name="description" content="SEO 최적화에 대한 완벽한 가이드입니다."', false);
        $response->assertSee('name="keywords" content="SEO, 검색엔진최적화, 마케팅"', false);
        
        // Open Graph tags
        $response->assertSee('property="og:title" content="Facebook용 제목"', false);
        $response->assertSee('property="og:description" content="Facebook 공유용 설명"', false);
        
        // Twitter Card tags
        $response->assertSee('name="twitter:title" content="Twitter용 제목"', false);
        $response->assertSee('name="twitter:description" content="Twitter 공유용 설명"', false);
    }

    public function test_전체_사이트맵_생성_워크플로우가_작동한다(): void
    {
        // 테스트 데이터 생성
        Post::factory()->count(5)->create([
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
        ]);

        Category::factory()->count(3)->create();

        // Sitemap 확인
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        
        // URL 포함 확인
        $response->assertSee('<url>', false);
        $response->assertSee('<loc>', false);
        $response->assertSee('<lastmod>', false);
    }
}
