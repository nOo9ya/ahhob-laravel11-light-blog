<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;
use App\Models\Ahhob\Comment;
use App\Models\Ahhob\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class PostModelTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->category = Category::factory()->create();
    }

    public function test_포스트가_발행된_상태인지_확인할_수_있다(): void
    {
        $publishedPost = Post::factory()->create([
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => Carbon::yesterday(),
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $draftPost = Post::factory()->create([
            'status' => Post::STATUS_DRAFT,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $this->assertTrue($publishedPost->isPublished());
        $this->assertFalse($draftPost->isPublished());
    }

    public function test_포스트가_초안_상태인지_확인할_수_있다(): void
    {
        $draftPost = Post::factory()->create([
            'status' => Post::STATUS_DRAFT,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $publishedPost = Post::factory()->create([
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => Carbon::yesterday(),
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $this->assertTrue($draftPost->isDraft());
        $this->assertFalse($publishedPost->isDraft());
    }

    public function test_포스트의_읽기_시간을_계산할_수_있다(): void
    {
        $shortContent = str_repeat('word ', 100); // 100단어
        $longContent = str_repeat('word ', 500);  // 500단어

        $shortPost = Post::factory()->create([
            'content' => $shortContent,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $longPost = Post::factory()->create([
            'content' => $longContent,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $this->assertEquals(1, $shortPost->reading_time);
        $this->assertEquals(3, $longPost->reading_time);
    }

    public function test_포스트의_요약을_자동으로_생성할_수_있다(): void
    {
        $longContent = str_repeat('word ', 100);

        $post = Post::factory()->create([
            'content' => $longContent,
            'excerpt' => null,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $excerpt = $post->excerpt;

        $this->assertNotEmpty($excerpt);
        $this->assertStringContainsString('...', $excerpt);
    }

    public function test_포스트의_조회수를_증가시킬_수_있다(): void
    {
        $post = Post::factory()->create([
            'view_count' => 10,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $originalViewCount = $post->view_count;
        $post->incrementViewCount();

        $this->assertEquals($originalViewCount + 1, $post->fresh()->view_count);
    }

    public function test_발행된_포스트만_조회하는_스코프가_작동한다(): void
    {
        Post::factory()->create([
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => Carbon::yesterday(),
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->create([
            'status' => Post::STATUS_DRAFT,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->create([
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => Carbon::tomorrow(),
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $publishedPosts = Post::published()->get();

        $this->assertCount(1, $publishedPosts);
    }

    public function test_초안_포스트만_조회하는_스코프가_작동한다(): void
    {
        Post::factory()->count(2)->create([
            'status' => Post::STATUS_DRAFT,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->create([
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => Carbon::yesterday(),
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $draftPosts = Post::draft()->get();

        $this->assertCount(2, $draftPosts);
    }

    public function test_특성_포스트만_조회하는_스코프가_작동한다(): void
    {
        Post::factory()->create([
            'is_featured' => true,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->count(2)->create([
            'is_featured' => false,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $featuredPosts = Post::featured()->get();

        $this->assertCount(1, $featuredPosts);
    }

    public function test_검색_스코프가_제목과_내용에서_작동한다(): void
    {
        Post::factory()->create([
            'title' => 'Laravel Tutorial',
            'content' => 'PHP framework guide',
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->create([
            'title' => 'Vue.js Guide',
            'content' => 'JavaScript framework',
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $laravelPosts = Post::search('Laravel')->get();
        $phpPosts = Post::search('PHP')->get();

        $this->assertCount(1, $laravelPosts);
        $this->assertCount(1, $phpPosts);
    }

    public function test_카테고리별_포스트_조회_스코프가_작동한다(): void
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

        $category1Posts = Post::byCategory($category1->id)->get();
        $category2Posts = Post::byCategory($category2->id)->get();

        $this->assertCount(3, $category1Posts);
        $this->assertCount(2, $category2Posts);
    }

    public function test_태그별_포스트_조회_스코프가_작동한다(): void
    {
        $tag = Tag::factory()->create();

        $post1 = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $post2 = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $post1->tags()->attach($tag);

        $taggedPosts = Post::byTag($tag)->get();

        $this->assertCount(1, $taggedPosts);
        $this->assertEquals($post1->id, $taggedPosts->first()->id);
    }

    public function test_인기_포스트_조회_스코프가_작동한다(): void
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

        $popularPosts = Post::popular(2)->get();

        $this->assertCount(2, $popularPosts);
        $this->assertEquals(200, $popularPosts->first()->view_count);
        $this->assertEquals(100, $popularPosts->last()->view_count);
    }

    public function test_최근_포스트_조회_스코프가_작동한다(): void
    {
        Post::factory()->create([
            'published_at' => Carbon::yesterday(),
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->create([
            'published_at' => Carbon::now(),
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        Post::factory()->create([
            'published_at' => Carbon::now()->subDays(2),
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $recentPosts = Post::recent(2)->get();

        $this->assertCount(2, $recentPosts);
        $this->assertTrue($recentPosts->first()->published_at->isAfter($recentPosts->last()->published_at));
    }

    public function test_OG_이미지_URL을_올바르게_반환한다(): void
    {
        $postWithOgImage = Post::factory()->create([
            'og_image' => 'og-image.jpg',
            'featured_image' => 'featured.jpg',
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $postWithFeaturedImage = Post::factory()->create([
            'og_image' => null,
            'featured_image' => 'featured.jpg',
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $postWithoutImages = Post::factory()->create([
            'og_image' => null,
            'featured_image' => null,
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $this->assertStringContainsString('og-image.jpg', $postWithOgImage->getOgImageUrl());
        $this->assertStringContainsString('featured.jpg', $postWithFeaturedImage->getOgImageUrl());
        $this->assertNull($postWithoutImages->getOgImageUrl());
    }

    public function test_작성자_관계가_올바르게_작동한다(): void
    {
        $author = User::factory()->create(['name' => 'John Doe']);

        $post = Post::factory()->create([
            'user_id' => $author->id,
            'category_id' => $this->category->id,
        ]);

        $this->assertEquals('John Doe', $post->author->name);
        $this->assertInstanceOf(User::class, $post->author);
    }

    public function test_카테고리_관계가_올바르게_작동한다(): void
    {
        $category = Category::factory()->create(['name' => 'Technology']);

        $post = Post::factory()->create([
            'category_id' => $category->id,
            'user_id' => $this->user->id,
        ]);

        $this->assertEquals('Technology', $post->category->name);
        $this->assertInstanceOf(Category::class, $post->category);
    }

    public function test_태그_관계가_올바르게_작동한다(): void
    {
        $post = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $tag1 = Tag::factory()->create(['name' => 'Laravel']);
        $tag2 = Tag::factory()->create(['name' => 'PHP']);

        $post->tags()->attach([$tag1->id, $tag2->id]);

        $this->assertCount(2, $post->tags);
        $this->assertTrue($post->tags->contains('name', 'Laravel'));
        $this->assertTrue($post->tags->contains('name', 'PHP'));
    }
}