<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Ahhob\Page;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Theme;
use Illuminate\Support\Facades\Cache;

class UniversalRouteTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        // 기본 테마 생성
        Theme::factory()->create([
            'name' => 'default',
            'display_name' => '기본 테마',
            'version' => '1.0.0',
            'is_active' => true,
        ]);
    }

    /** @test */
    public function 페이지_슬러그로_접근_시_올바른_페이지_반환(): void
    {
        // Given: 게시된 페이지가 존재
        $page = Page::factory()->create([
            'title' => '회사 소개',
            'slug' => 'about',
            'status' => 'published',
            'template' => 'about',
        ]);

        // When: /{slug} 접근
        $response = $this->get('/about');

        // Then: 페이지가 올바르게 표시됨
        $response->assertStatus(200);
        $response->assertSee($page->title);
        $response->assertViewHas('page', function ($viewPage) use ($page) {
            return $viewPage->id === $page->id;
        });
    }

    /** @test */
    public function 초안_페이지는_접근할_수_없음(): void
    {
        // Given: 초안 상태의 페이지가 존재
        $page = Page::factory()->create([
            'slug' => 'draft-page',
            'status' => 'draft',
        ]);

        // When: /{slug} 접근
        $response = $this->get('/draft-page');

        // Then: 404 응답
        $response->assertStatus(404);
    }

    /** @test */
    public function 페이지가_없으면_카테고리로_라우팅됨(): void
    {
        // Given: 카테고리가 존재하고 페이지는 없음
        $category = Category::factory()->create([
            'name' => '기술 블로그',
            'slug' => 'tech',
        ]);

        // 카테고리에 포스트들 추가
        Post::factory()->count(3)->published()->create([
            'category_id' => $category->id,
        ]);

        // When: /{slug} 접근
        $response = $this->get('/tech');

        // Then: 카테고리 페이지가 표시됨
        $response->assertStatus(200);
        $response->assertSee($category->name);
        $response->assertViewHas('category', function ($viewCategory) use ($category) {
            return $viewCategory->id === $category->id;
        });
        $response->assertViewHas('posts');
    }

    /** @test */
    public function 페이지와_카테고리_모두_없으면_404_반환(): void
    {
        // Given: 존재하지 않는 슬러그

        // When: /{slug} 접근
        $response = $this->get('/non-existent-slug');

        // Then: 404 응답
        $response->assertStatus(404);
    }

    /** @test */
    public function 페이지가_카테고리보다_우선순위가_높음(): void
    {
        // Given: 같은 슬러그를 가진 페이지와 카테고리가 모두 존재
        $page = Page::factory()->create([
            'title' => '연락처 페이지',
            'slug' => 'contact',
            'status' => 'published',
        ]);

        $category = Category::factory()->create([
            'name' => '연락처 카테고리',
            'slug' => 'contact',
        ]);

        // When: /{slug} 접근
        $response = $this->get('/contact');

        // Then: 페이지가 우선적으로 표시됨
        $response->assertStatus(200);
        $response->assertSee($page->title);
        $response->assertViewHas('page', function ($viewPage) use ($page) {
            return $viewPage->id === $page->id;
        });
    }

    /** @test */
    public function 연락처_템플릿_페이지는_연락처_정보를_포함함(): void
    {
        // Given: 연락처 템플릿 페이지가 존재
        $page = Page::factory()->create([
            'slug' => 'contact',
            'status' => 'published',
            'template' => 'contact',
        ]);

        // When: 연락처 페이지 접근
        $response = $this->get('/contact');

        // Then: 연락처 정보가 포함됨
        $response->assertStatus(200);
        $response->assertViewHas('contact_info');
        $response->assertViewHas('social_links');
    }

    /** @test */
    public function 소개_템플릿_페이지는_회사_통계를_포함함(): void
    {
        // Given: 소개 템플릿 페이지가 존재
        $page = Page::factory()->create([
            'slug' => 'about',
            'status' => 'published',
            'template' => 'about',
        ]);

        // 일부 포스트와 카테고리 생성 (통계용)
        Post::factory()->count(5)->published()->create();
        Category::factory()->count(3)->create();

        // When: 소개 페이지 접근
        $response = $this->get('/about');

        // Then: 회사 통계가 포함됨
        $response->assertStatus(200);
        $response->assertViewHas('company_stats');
        $response->assertViewHas('team_members');
    }

    /** @test */
    public function 법적_템플릿_페이지는_법적_정보를_포함함(): void
    {
        // Given: 개인정보처리방침 페이지가 존재
        $page = Page::factory()->create([
            'slug' => 'privacy',
            'status' => 'published',
            'template' => 'privacy',
        ]);

        // When: 개인정보처리방침 페이지 접근
        $response = $this->get('/privacy');

        // Then: 법적 정보가 포함됨
        $response->assertStatus(200);
        $response->assertViewHas('last_updated');
        $response->assertViewHas('company_name');
        $response->assertViewHas('contact_email');
    }

    /** @test */
    public function 카테고리_페이지는_페이지네이션된_포스트_목록을_표시함(): void
    {
        // Given: 카테고리와 많은 포스트들이 존재
        $category = Category::factory()->create(['slug' => 'tech']);

        Post::factory()->count(15)->published()->create([
            'category_id' => $category->id,
        ]);

        // When: 카테고리 페이지 접근
        $response = $this->get('/tech');

        // Then: 페이지네이션된 포스트 목록이 표시됨
        $response->assertStatus(200);
        $response->assertViewHas('posts', function ($posts) {
            return $posts->hasPages() && $posts->count() === 12; // 페이지당 12개
        });
    }

    /** @test */
    public function 페이지_SEO_메타데이터가_올바르게_설정됨(): void
    {
        // Given: SEO 메타데이터가 있는 페이지
        $page = Page::factory()->create([
            'title' => '회사 소개',
            'slug' => 'about',
            'status' => 'published',
            'meta_title' => '회사 소개 - 우리의 이야기',
            'meta_description' => '우리 회사의 역사와 미션을 소개합니다.',
        ]);

        // When: 페이지 접근
        $response = $this->get('/about');

        // Then: SEO 메타데이터가 올바르게 설정됨
        $response->assertStatus(200);
        $response->assertViewHas('seoData', function ($seoData) use ($page) {
            return $seoData['title'] === $page->meta_title &&
                   $seoData['description'] === $page->meta_description &&
                   $seoData['type'] === 'article';
        });
    }

    /** @test */
    public function 카테고리_SEO_메타데이터가_올바르게_설정됨(): void
    {
        // Given: 카테고리가 존재
        $category = Category::factory()->create([
            'name' => '기술 블로그',
            'slug' => 'tech',
            'description' => '최신 기술 동향과 개발 팁을 공유합니다.',
        ]);

        // When: 카테고리 페이지 접근
        $response = $this->get('/tech');

        // Then: SEO 메타데이터가 올바르게 설정됨
        $response->assertStatus(200);
        $response->assertViewHas('seoData', function ($seoData) use ($category) {
            return $seoData['title'] === $category->name &&
                   $seoData['description'] === $category->description &&
                   $seoData['type'] === 'website';
        });
    }

    /** @test */
    public function 활성_테마가_없으면_500_오류_반환(): void
    {
        // Given: 모든 테마를 비활성화
        Theme::query()->update(['is_active' => false]);

        $page = Page::factory()->create([
            'slug' => 'test',
            'status' => 'published',
        ]);

        // When: 페이지 접근
        $response = $this->get('/test');

        // Then: 500 오류 반환
        $response->assertStatus(500);
    }

    /** @test */
    public function 보관된_페이지는_접근할_수_없음(): void
    {
        // Given: 보관된 상태의 페이지
        $page = Page::factory()->create([
            'slug' => 'archived-page',
            'status' => 'archived',
        ]);

        // When: 페이지 접근
        $response = $this->get('/archived-page');

        // Then: 카테고리가 없다면 404 응답
        $response->assertStatus(404);
    }
}