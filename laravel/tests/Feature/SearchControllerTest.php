<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;

class SearchControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /** @test */
    public function 검색_페이지를_볼_수_있다()
    {
        // When: 검색 페이지에 접근
        $response = $this->get('/search');

        // Then: 성공적으로 로드됨
        $response->assertStatus(200);
        $response->assertViewIs('blog.themes.default.search');
    }

    /** @test */
    public function 포스트_제목으로_검색할_수_있다()
    {
        // Given: 특정 제목을 가진 포스트가 존재
        $post = Post::factory()->published()->create([
            'title' => '라라벨 테스트 방법'
        ]);
        $otherPost = Post::factory()->published()->create([
            'title' => '리액트 개발 가이드'
        ]);

        // When: '라라벨'로 검색
        $response = $this->get('/search?q=라라벨');

        // Then: 해당 포스트가 검색됨
        $response->assertStatus(200);
        $response->assertSee($post->title);
        $response->assertDontSee($otherPost->title);
    }

    /** @test */
    public function 포스트_내용으로_검색할_수_있다()
    {
        // Given: 특정 내용을 가진 포스트가 존재
        $post = Post::factory()->published()->create([
            'content' => '이 포스트는 PHP 개발에 대한 내용입니다.'
        ]);
        $otherPost = Post::factory()->published()->create([
            'content' => '이 포스트는 JavaScript에 대한 내용입니다.'
        ]);

        // When: 'PHP'로 검색
        $response = $this->get('/search?q=PHP');

        // Then: 해당 포스트가 검색됨
        $response->assertStatus(200);
        $response->assertSee($post->title);
        $response->assertDontSee($otherPost->title);
    }

    /** @test */
    public function 카테고리_이름으로_검색할_수_있다()
    {
        // Given: 특정 이름을 가진 카테고리가 존재
        $category = Category::factory()->create([
            'name' => '웹 개발'
        ]);
        $otherCategory = Category::factory()->create([
            'name' => '모바일 개발'
        ]);

        // When: '웹'으로 검색
        $response = $this->get('/search?q=웹');

        // Then: 해당 카테고리가 검색됨
        $response->assertStatus(200);
        $response->assertSee($category->name);
        $response->assertDontSee($otherCategory->name);
    }

    /** @test */
    public function 태그_이름으로_검색할_수_있다()
    {
        // Given: 특정 이름을 가진 태그가 존재
        $tag = Tag::factory()->create([
            'name' => 'Laravel'
        ]);
        $otherTag = Tag::factory()->create([
            'name' => 'Vue.js'
        ]);

        // When: 'Laravel'로 검색
        $response = $this->get('/search?q=Laravel');

        // Then: 해당 태그가 검색됨
        $response->assertStatus(200);
        $response->assertSee($tag->name);
        $response->assertDontSee($otherTag->name);
    }

    /** @test */
    public function 검색_결과를_타입별로_필터링할_수_있다()
    {
        // Given: 포스트, 카테고리, 태그가 존재
        $post = Post::factory()->published()->create(['title' => '테스트 포스트']);
        $category = Category::factory()->create(['name' => '테스트 카테고리']);
        $tag = Tag::factory()->create(['name' => '테스트 태그']);

        // When: 포스트만 필터링하여 검색
        $response = $this->get('/search?q=테스트&type=posts');

        // Then: 포스트만 표시됨
        $response->assertStatus(200);
        $response->assertSee($post->title);
        $response->assertDontSee($category->name);
        $response->assertDontSee($tag->name);
    }

    /** @test */
    public function 초안_포스트는_검색되지_않는다()
    {
        // Given: 초안과 발행된 포스트가 존재
        $draftPost = Post::factory()->create([
            'title' => '초안 포스트',
            'status' => 'draft'
        ]);
        $publishedPost = Post::factory()->published()->create([
            'title' => '발행된 포스트'
        ]);

        // When: 포스트로 검색
        $response = $this->get('/search?q=포스트');

        // Then: 발행된 포스트만 검색됨
        $response->assertStatus(200);
        $response->assertSee($publishedPost->title);
        $response->assertDontSee($draftPost->title);
    }

    /** @test */
    public function 빈_검색어로는_검색할_수_없다()
    {
        // When: 빈 검색어로 검색
        $response = $this->get('/search?q=');

        // Then: 에러 메시지 표시
        $response->assertStatus(200);
        $response->assertSee('검색어를 입력해주세요');
    }

    /** @test */
    public function 너무_짧은_검색어는_거부된다()
    {
        // When: 1글자 검색어로 검색
        $response = $this->get('/search?q=a');

        // Then: 에러 메시지 표시
        $response->assertStatus(200);
        $response->assertSee('검색어는 2글자 이상 입력해주세요');
    }

    /** @test */
    public function 검색_결과가_없을_때_메시지가_표시된다()
    {
        // Given: 어떤 콘텐츠도 존재하지 않음

        // When: 검색
        $response = $this->get('/search?q=존재하지않는검색어');

        // Then: 결과 없음 메시지 표시
        $response->assertStatus(200);
        $response->assertSee('검색 결과가 없습니다');
    }

    /** @test */
    public function 검색_결과가_페이지네이션된다()
    {
        // Given: 많은 포스트가 존재
        Post::factory()->published()->count(25)->create([
            'title' => '검색 테스트 포스트'
        ]);

        // When: 검색
        $response = $this->get('/search?q=검색');

        // Then: 페이지네이션이 표시됨
        $response->assertStatus(200);
        $response->assertSee('다음');
    }

    /** @test */
    public function 자동완성_API가_작동한다()
    {
        // Given: 포스트가 존재
        Post::factory()->published()->create(['title' => '라라벨 기초']);
        Post::factory()->published()->create(['title' => '라라벨 고급']);

        // When: 자동완성 API 호출
        $response = $this->get('/api/search/autocomplete?q=라라');

        // Then: JSON 응답으로 제안 목록 반환
        $response->assertStatus(200);
        $response->assertJson([
            'suggestions' => [
                '라라벨 기초',
                '라라벨 고급'
            ]
        ]);
    }

    /** @test */
    public function 검색어_하이라이팅이_작동한다()
    {
        // Given: 포스트가 존재
        $post = Post::factory()->published()->create([
            'title' => 'Laravel 개발 가이드',
            'excerpt' => 'Laravel 프레임워크를 사용한 개발'
        ]);

        // When: 'Laravel'로 검색
        $response = $this->get('/search?q=Laravel');

        // Then: 검색어가 하이라이트됨
        $response->assertStatus(200);
        $response->assertSee('<mark>Laravel</mark>', false);
    }

    /** @test */
    public function 대소문자를_구분하지_않고_검색한다()
    {
        // Given: 포스트가 존재
        $post = Post::factory()->published()->create([
            'title' => 'LARAVEL Tutorial'
        ]);

        // When: 소문자로 검색
        $response = $this->get('/search?q=laravel');

        // Then: 포스트가 검색됨
        $response->assertStatus(200);
        $response->assertSee($post->title);
    }

    /** @test */
    public function 부분_단어로도_검색할_수_있다()
    {
        // Given: 포스트가 존재
        $post = Post::factory()->published()->create([
            'title' => 'JavaScript 개발자를 위한 가이드'
        ]);

        // When: 부분 단어로 검색
        $response = $this->get('/search?q=Script');

        // Then: 포스트가 검색됨
        $response->assertStatus(200);
        $response->assertSee($post->title);
    }
}
