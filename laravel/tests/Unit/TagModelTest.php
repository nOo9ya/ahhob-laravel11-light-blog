<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\Tag;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TagModelTest extends TestCase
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

    /** @test */
    public function 태그의_슬러그가_자동으로_생성된다()
    {
        $tag = Tag::factory()->create([
            'name' => 'Laravel Framework',
            'slug' => null,
        ]);

        $this->assertNotEmpty($tag->slug);
        $this->assertEquals('laravel-framework', $tag->slug);
    }

    /** @test */
    public function 태그의_포스트_관계가_올바르게_작동한다()
    {
        $tag = Tag::factory()->create(['name' => 'Laravel']);
        
        $post1 = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);
        
        $post2 = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $tag->posts()->attach([$post1->id, $post2->id]);

        $this->assertCount(2, $tag->posts);
        $this->assertTrue($tag->posts->contains('id', $post1->id));
        $this->assertTrue($tag->posts->contains('id', $post2->id));
    }

    /** @test */
    public function 태그의_색상_코드가_올바르게_저장된다()
    {
        $tag = Tag::factory()->create([
            'color' => '#FF5733',
        ]);

        $this->assertEquals('#FF5733', $tag->color);
    }

    /** @test */
    public function 태그의_기본_색상이_설정된다()
    {
        $tag = Tag::factory()->create([
            'color' => null,
        ]);

        $this->assertNotNull($tag->color);
        $this->assertStringStartsWith('#', $tag->color);
    }

    /** @test */
    public function 태그의_포스트_수를_계산할_수_있다()
    {
        $tag = Tag::factory()->create();
        
        $posts = Post::factory()->count(3)->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $tag->posts()->attach($posts->pluck('id'));

        $this->assertEquals(3, $tag->getPostCount());
    }

    /** @test */
    public function 태그의_발행된_포스트_수를_계산할_수_있다()
    {
        $tag = Tag::factory()->create();
        
        $publishedPosts = Post::factory()->count(2)->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);
        
        $draftPosts = Post::factory()->count(3)->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
            'status' => Post::STATUS_DRAFT,
        ]);

        $tag->posts()->attach($publishedPosts->pluck('id'));
        $tag->posts()->attach($draftPosts->pluck('id'));

        $this->assertEquals(2, $tag->getPublishedPostCount());
    }

    /** @test */
    public function 태그에_포스트가_있는지_확인할_수_있다()
    {
        $tagWithPosts = Tag::factory()->create();
        $tagWithoutPosts = Tag::factory()->create();
        
        $post = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $tagWithPosts->posts()->attach($post);

        $this->assertTrue($tagWithPosts->hasPosts());
        $this->assertFalse($tagWithoutPosts->hasPosts());
    }

    /** @test */
    public function 인기_태그_조회_스코프가_작동한다()
    {
        $popularTag = Tag::factory()->create(['name' => 'Popular']);
        $normalTag = Tag::factory()->create(['name' => 'Normal']);
        $unpopularTag = Tag::factory()->create(['name' => 'Unpopular']);
        
        $posts1 = Post::factory()->count(5)->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);
        
        $posts2 = Post::factory()->count(2)->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $popularTag->posts()->attach($posts1->pluck('id'));
        $normalTag->posts()->attach($posts2->pluck('id'));

        $popularTags = Tag::popular(2)->get();
        
        $this->assertCount(2, $popularTags);
        $this->assertEquals('Popular', $popularTags->first()->name);
        $this->assertEquals('Normal', $popularTags->last()->name);
    }

    /** @test */
    public function 사용된_태그만_조회하는_스코프가_작동한다()
    {
        $usedTag = Tag::factory()->create();
        $unusedTag = Tag::factory()->create();
        
        $post = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $usedTag->posts()->attach($post);

        $usedTags = Tag::used()->get();
        
        $this->assertCount(1, $usedTags);
        $this->assertEquals($usedTag->id, $usedTags->first()->id);
    }

    /** @test */
    public function 태그의_URL을_생성할_수_있다()
    {
        $tag = Tag::factory()->create([
            'slug' => 'laravel-framework'
        ]);

        $url = $tag->getUrl();
        
        $this->assertStringContainsString('laravel-framework', $url);
        $this->assertStringContainsString('tag', $url);
    }

    /** @test */
    public function 태그를_안전하게_삭제할_수_있다()
    {
        $tag = Tag::factory()->create();
        
        $post = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $tag->posts()->attach($post);

        $result = $tag->safeDelete();
        
        $this->assertFalse($result); // 포스트가 있으므로 삭제 실패
        $this->assertDatabaseHas('tags', ['id' => $tag->id]);
    }

    /** @test */
    public function 포스트가_없는_태그는_안전하게_삭제할_수_있다()
    {
        $tag = Tag::factory()->create();

        $result = $tag->safeDelete();
        
        $this->assertTrue($result); // 포스트가 없으므로 삭제 성공
        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
    }

    /** @test */
    public function 태그의_메타_정보를_가져올_수_있다()
    {
        $tag = Tag::factory()->create([
            'name' => 'Laravel',
            'description' => 'PHP web framework',
            'meta_title' => 'Laravel Framework Articles',
            'meta_description' => 'All articles about Laravel framework',
        ]);

        $this->assertEquals('Laravel Framework Articles', $tag->getMetaTitle());
        $this->assertEquals('All articles about Laravel framework', $tag->getMetaDescription());
    }

    /** @test */
    public function 태그의_색상이_유효한지_확인할_수_있다()
    {
        $validTag = Tag::factory()->create(['color' => '#FF5733']);
        $invalidTag = Tag::factory()->create(['color' => 'invalid-color']);

        $this->assertTrue($validTag->hasValidColor());
        $this->assertFalse($invalidTag->hasValidColor());
    }

    /** @test */
    public function 태그의_밝기를_계산할_수_있다()
    {
        $lightTag = Tag::factory()->create(['color' => '#FFFFFF']); // 흰색 (밝음)
        $darkTag = Tag::factory()->create(['color' => '#000000']); // 검은색 (어두움)

        $this->assertTrue($lightTag->isLightColor());
        $this->assertFalse($lightTag->isDarkColor());
        
        $this->assertTrue($darkTag->isDarkColor());
        $this->assertFalse($darkTag->isLightColor());
    }

    /** @test */
    public function 태그의_텍스트_색상을_자동으로_결정할_수_있다()
    {
        $lightBackgroundTag = Tag::factory()->create(['color' => '#FFFFFF']);
        $darkBackgroundTag = Tag::factory()->create(['color' => '#000000']);

        $this->assertEquals('#000000', $lightBackgroundTag->getTextColor()); // 밝은 배경에는 어두운 텍스트
        $this->assertEquals('#FFFFFF', $darkBackgroundTag->getTextColor()); // 어두운 배경에는 밝은 텍스트
    }

    /** @test */
    public function 관련된_태그들을_가져올_수_있다()
    {
        $mainTag = Tag::factory()->create(['name' => 'Laravel']);
        $relatedTag1 = Tag::factory()->create(['name' => 'PHP']);
        $relatedTag2 = Tag::factory()->create(['name' => 'Web Development']);
        $unrelatedTag = Tag::factory()->create(['name' => 'Python']);
        
        $post = Post::factory()->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        // 같은 포스트에 태그들을 연결하여 관련성 생성
        $post->tags()->attach([$mainTag->id, $relatedTag1->id, $relatedTag2->id]);

        $relatedTags = $mainTag->getRelatedTags(2);
        
        $this->assertCount(2, $relatedTags);
        $this->assertTrue($relatedTags->contains('name', 'PHP'));
        $this->assertTrue($relatedTags->contains('name', 'Web Development'));
        $this->assertFalse($relatedTags->contains('name', 'Python'));
    }

    /** @test */
    public function 태그_클라우드_데이터를_생성할_수_있다()
    {
        $tag1 = Tag::factory()->create(['name' => 'Popular']);
        $tag2 = Tag::factory()->create(['name' => 'Normal']);
        
        $posts1 = Post::factory()->count(10)->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);
        
        $posts2 = Post::factory()->count(3)->create([
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
        ]);

        $tag1->posts()->attach($posts1->pluck('id'));
        $tag2->posts()->attach($posts2->pluck('id'));

        $cloudData = Tag::getCloudData();
        
        $this->assertIsArray($cloudData);
        $this->assertArrayHasKey('tags', $cloudData);
        $this->assertArrayHasKey('maxCount', $cloudData);
        $this->assertArrayHasKey('minCount', $cloudData);
        
        $this->assertEquals(10, $cloudData['maxCount']);
        $this->assertEquals(3, $cloudData['minCount']);
    }

    /** @test */
    public function 태그_검색이_작동한다()
    {
        Tag::factory()->create(['name' => 'Laravel Framework']);
        Tag::factory()->create(['name' => 'Vue.js Frontend']);
        Tag::factory()->create(['name' => 'React Library']);

        $results = Tag::search('Laravel')->get();
        
        $this->assertCount(1, $results);
        $this->assertEquals('Laravel Framework', $results->first()->name);
    }

    /** @test */
    public function 태그를_이름으로_찾을_수_있다()
    {
        $tag = Tag::factory()->create(['name' => 'Laravel']);

        $foundTag = Tag::findByName('Laravel');
        $notFoundTag = Tag::findByName('NonExistent');
        
        $this->assertNotNull($foundTag);
        $this->assertEquals($tag->id, $foundTag->id);
        $this->assertNull($notFoundTag);
    }

    /** @test */
    public function 태그를_슬러그로_찾을_수_있다()
    {
        $tag = Tag::factory()->create([
            'name' => 'Laravel Framework',
            'slug' => 'laravel-framework'
        ]);

        $foundTag = Tag::findBySlug('laravel-framework');
        $notFoundTag = Tag::findBySlug('non-existent');
        
        $this->assertNotNull($foundTag);
        $this->assertEquals($tag->id, $foundTag->id);
        $this->assertNull($notFoundTag);
    }
}
