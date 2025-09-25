<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;
use App\Services\Ahhob\PostService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class PostServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $postService;
    protected $user;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->postService = new PostService();
        $this->user = User::factory()->create();
        $this->category = Category::factory()->create();
    }

    public function test_포스트를_생성할_수_있다(): void
    {
        $postData = [
            'title' => 'Test Post',
            'content' => 'This is test content',
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
            'status' => Post::STATUS_DRAFT,
        ];

        $post = $this->postService->createPost($postData);

        $this->assertInstanceOf(Post::class, $post);
        $this->assertEquals('Test Post', $post->title);
        $this->assertEquals('test-post', $post->slug);
        $this->assertDatabaseHas('posts', ['title' => 'Test Post']);
    }

    public function test_포스트_생성시_슬러그가_자동으로_생성된다(): void
    {
        $postData = [
            'title' => 'Laravel Framework Tutorial',
            'content' => 'Content here',
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ];

        $post = $this->postService->createPost($postData);

        $this->assertEquals('laravel-framework-tutorial', $post->slug);
    }

    public function test_중복된_슬러그는_자동으로_번호가_추가된다(): void
    {
        Post::factory()->create([
            'title' => 'Duplicate Title',
            'slug' => 'duplicate-title',
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $postData = [
            'title' => 'Duplicate Title',
            'content' => 'Content here',
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ];

        $post = $this->postService->createPost($postData);

        $this->assertEquals('duplicate-title-1', $post->slug);
    }

    public function test_포스트를_업데이트할_수_있다(): void
    {
        $post = Post::factory()->create([
            'title' => 'Original Title',
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $updateData = [
            'title' => 'Updated Title',
            'content' => 'Updated content',
        ];

        $updatedPost = $this->postService->updatePost($post, $updateData);

        $this->assertEquals('Updated Title', $updatedPost->title);
        $this->assertEquals('Updated content', $updatedPost->content);
    }

    public function test_포스트를_발행할_수_있다(): void
    {
        $post = Post::factory()->create([
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $publishedPost = $this->postService->publishPost($post);

        $this->assertEquals(Post::STATUS_PUBLISHED, $publishedPost->status);
        $this->assertNotNull($publishedPost->published_at);
    }

    public function test_포스트를_초안으로_되돌릴_수_있다(): void
    {
        $post = Post::factory()->create([
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $draftPost = $this->postService->unpublishPost($post);

        $this->assertEquals(Post::STATUS_DRAFT, $draftPost->status);
        $this->assertNull($draftPost->published_at);
    }

    public function test_포스트에_태그를_연결할_수_있다(): void
    {
        $post = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $tag1 = Tag::factory()->create(['name' => 'Laravel']);
        $tag2 = Tag::factory()->create(['name' => 'PHP']);

        $this->postService->attachTags($post, [$tag1->id, $tag2->id]);

        $this->assertCount(2, $post->fresh()->tags);
        $this->assertTrue($post->tags->contains('name', 'Laravel'));
        $this->assertTrue($post->tags->contains('name', 'PHP'));
    }

    public function test_포스트의_태그를_동기화할_수_있다(): void
    {
        $post = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $tag1 = Tag::factory()->create(['name' => 'Laravel']);
        $tag2 = Tag::factory()->create(['name' => 'PHP']);
        $tag3 = Tag::factory()->create(['name' => 'Vue.js']);

        // 초기 태그 연결
        $post->tags()->attach([$tag1->id, $tag2->id]);

        // 새로운 태그로 동기화
        $this->postService->syncTags($post, [$tag2->id, $tag3->id]);

        $this->assertCount(2, $post->fresh()->tags);
        $this->assertFalse($post->tags->contains('name', 'Laravel'));
        $this->assertTrue($post->tags->contains('name', 'PHP'));
        $this->assertTrue($post->tags->contains('name', 'Vue.js'));
    }

    public function test_발행된_포스트_목록을_가져올_수_있다(): void
    {
        Post::factory()->count(3)->create([
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->count(2)->create([
            'status' => Post::STATUS_DRAFT,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $publishedPosts = $this->postService->getPublishedPosts();

        $this->assertCount(3, $publishedPosts);
    }

    public function test_인기_포스트_목록을_가져올_수_있다(): void
    {
        Post::factory()->create([
            'view_count' => 100,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->create([
            'view_count' => 200,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->create([
            'view_count' => 50,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $popularPosts = $this->postService->getPopularPosts(2);

        $this->assertCount(2, $popularPosts);
        $this->assertEquals(200, $popularPosts->first()->view_count);
        $this->assertEquals(100, $popularPosts->last()->view_count);
    }

    public function test_최근_포스트_목록을_가져올_수_있다(): void
    {
        Post::factory()->create([
            'published_at' => now()->subDays(3),
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->create([
            'published_at' => now()->subDay(),
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->create([
            'published_at' => now(),
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $recentPosts = $this->postService->getRecentPosts(2);

        $this->assertCount(2, $recentPosts);
        $this->assertTrue($recentPosts->first()->published_at->isAfter($recentPosts->last()->published_at));
    }

    public function test_특성_포스트_목록을_가져올_수_있다(): void
    {
        Post::factory()->count(2)->create([
            'is_featured' => true,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->count(3)->create([
            'is_featured' => false,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $featuredPosts = $this->postService->getFeaturedPosts();

        $this->assertCount(2, $featuredPosts);
        foreach ($featuredPosts as $post) {
            $this->assertTrue($post->is_featured);
        }
    }

    public function test_카테고리별_포스트_목록을_가져올_수_있다(): void
    {
        $category1 = Category::factory()->create();
        $category2 = Category::factory()->create();

        Post::factory()->count(3)->create([
            'category_id' => $category1->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->count(2)->create([
            'category_id' => $category2->id,
            'user_id' => $this->user->id,
        ]);

        $category1Posts = $this->postService->getPostsByCategory($category1);

        $this->assertCount(3, $category1Posts);
        foreach ($category1Posts as $post) {
            $this->assertEquals($category1->id, $post->category_id);
        }
    }

    public function test_태그별_포스트_목록을_가져올_수_있다(): void
    {
        $tag = Tag::factory()->create();
        
        $posts = Post::factory()->count(3)->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $tag->posts()->attach($posts->take(2)->pluck('id'));

        $taggedPosts = $this->postService->getPostsByTag($tag);

        $this->assertCount(2, $taggedPosts);
    }

    public function test_포스트를_검색할_수_있다(): void
    {
        Post::factory()->create([
            'title' => 'Laravel Tutorial',
            'content' => 'Learn Laravel framework',
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->create([
            'title' => 'Vue.js Guide',
            'content' => 'JavaScript framework guide',
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $searchResults = $this->postService->searchPosts('Laravel');

        $this->assertCount(1, $searchResults);
        $this->assertStringContainsString('Laravel', $searchResults->first()->title);
    }

    public function test_포스트의_조회수를_증가시킬_수_있다(): void
    {
        $post = Post::factory()->create([
            'view_count' => 10,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $this->postService->incrementViewCount($post);

        $this->assertEquals(11, $post->fresh()->view_count);
    }

    public function test_관련_포스트_목록을_가져올_수_있다(): void
    {
        $mainPost = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $tag = Tag::factory()->create();
        $mainPost->tags()->attach($tag);

        // 같은 카테고리의 다른 포스트들
        $relatedByCategoryPosts = Post::factory()->count(2)->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        // 같은 태그의 다른 포스트들
        $relatedByTagPost = Post::factory()->create([
            'category_id' => Category::factory()->create()->id,
            'user_id' => $this->user->id,
        ]);
        $relatedByTagPost->tags()->attach($tag);

        // 관련 없는 포스트
        Post::factory()->create([
            'category_id' => Category::factory()->create()->id,
            'user_id' => $this->user->id,
        ]);

        $relatedPosts = $this->postService->getRelatedPosts($mainPost, 3);

        $this->assertCount(3, $relatedPosts);
        $this->assertFalse($relatedPosts->contains('id', $mainPost->id)); // 자기 자신은 포함되지 않음
    }

    public function test_포스트를_안전하게_삭제할_수_있다(): void
    {
        $post = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $result = $this->postService->deletePost($post);

        $this->assertTrue($result);
        $this->assertSoftDeleted('posts', ['id' => $post->id]);
    }

    public function test_포스트_통계를_가져올_수_있다(): void
    {
        Post::factory()->count(5)->create([
            'status' => Post::STATUS_PUBLISHED,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->count(3)->create([
            'status' => Post::STATUS_DRAFT,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $stats = $this->postService->getPostStats();

        $this->assertEquals(8, $stats['total']);
        $this->assertEquals(5, $stats['published']);
        $this->assertEquals(3, $stats['draft']);
    }

    public function test_포스트의_SEO_메타데이터를_업데이트할_수_있다(): void
    {
        $post = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $seoData = [
            'meta_title' => 'SEO Title',
            'meta_description' => 'SEO Description',
            'meta_keywords' => 'laravel, php, web',
            'og_title' => 'OG Title',
            'og_description' => 'OG Description',
        ];

        $updatedPost = $this->postService->updateSeoMetadata($post, $seoData);

        $this->assertEquals('SEO Title', $updatedPost->meta_title);
        $this->assertEquals('SEO Description', $updatedPost->meta_description);
        $this->assertEquals('laravel, php, web', $updatedPost->meta_keywords);
        $this->assertEquals('OG Title', $updatedPost->og_title);
        $this->assertEquals('OG Description', $updatedPost->og_description);
    }

    public function test_포스트_캐시를_무효화할_수_있다(): void
    {
        $post = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        // 캐시에 데이터 저장
        Cache::put("post.{$post->id}", $post, 3600);
        Cache::put("post.slug.{$post->slug}", $post, 3600);

        $this->assertTrue(Cache::has("post.{$post->id}"));
        $this->assertTrue(Cache::has("post.slug.{$post->slug}"));

        $this->postService->clearPostCache($post);

        $this->assertFalse(Cache::has("post.{$post->id}"));
        $this->assertFalse(Cache::has("post.slug.{$post->slug}"));
    }
}
