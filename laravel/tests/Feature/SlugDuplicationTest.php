<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\Page;
use App\Models\Ahhob\Category;
use Spatie\Permission\Models\Role;

class SlugDuplicationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $admin;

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
    public function 페이지는_기존_카테고리_슬러그와_중복될_수_없다(): void
    {
        // Given: 기존 카테고리가 존재
        Category::factory()->create(['slug' => 'technology']);

        // When: 같은 슬러그로 페이지 생성 시도
        $response = $this->actingAs($this->admin)
                         ->post('/admin/pages', [
                             'title' => '기술 페이지',
                             'slug' => 'technology',
                             'content' => '기술 관련 페이지입니다.',
                             'template' => 'default',
                             'status' => 'published',
                         ]);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('slug');
        $response->assertSessionHasErrorsIn('default', [
            'slug' => '이 슬러그는 카테고리에서 이미 사용 중입니다. 다른 슬러그를 사용해주세요.'
        ]);
    }

    /** @test */
    public function 카테고리는_기존_페이지_슬러그와_중복될_수_없다(): void
    {
        // Given: 기존 페이지가 존재
        Page::factory()->create(['slug' => 'about']);

        // When: 같은 슬러그로 카테고리 생성 시도
        $response = $this->actingAs($this->admin)
                         ->post('/admin/categories', [
                             'name' => '소개 카테고리',
                             'slug' => 'about',
                             'description' => '소개 관련 카테고리입니다.',
                         ]);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('slug');
        $response->assertSessionHasErrorsIn('default', [
            'slug' => '이 슬러그는 페이지에서 이미 사용 중입니다. 다른 슬러그를 사용해주세요.'
        ]);
    }

    /** @test */
    public function 페이지는_다른_페이지_슬러그와_중복될_수_없다(): void
    {
        // Given: 기존 페이지가 존재
        Page::factory()->create(['slug' => 'contact']);

        // When: 같은 슬러그로 다른 페이지 생성 시도
        $response = $this->actingAs($this->admin)
                         ->post('/admin/pages', [
                             'title' => '다른 연락처 페이지',
                             'slug' => 'contact',
                             'content' => '다른 연락처 페이지입니다.',
                             'template' => 'default',
                             'status' => 'published',
                         ]);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('slug');
    }

    /** @test */
    public function 카테고리는_다른_카테고리_슬러그와_중복될_수_없다(): void
    {
        // Given: 기존 카테고리가 존재
        Category::factory()->create(['slug' => 'news']);

        // When: 같은 슬러그로 다른 카테고리 생성 시도
        $response = $this->actingAs($this->admin)
                         ->post('/admin/categories', [
                             'name' => '다른 뉴스 카테고리',
                             'slug' => 'news',
                             'description' => '다른 뉴스 카테고리입니다.',
                         ]);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('slug');
    }

    /** @test */
    public function 페이지_수정_시_다른_엔티티와_슬러그_중복_검증됨(): void
    {
        // Given: 기존 페이지와 카테고리가 존재
        $page = Page::factory()->create(['slug' => 'my-page']);
        Category::factory()->create(['slug' => 'existing-category']);

        // When: 페이지를 기존 카테고리 슬러그로 수정 시도
        $response = $this->actingAs($this->admin)
                         ->put("/admin/pages/{$page->id}", [
                             'title' => $page->title,
                             'slug' => 'existing-category',
                             'content' => $page->content,
                             'template' => $page->template,
                             'status' => $page->status,
                         ]);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('slug');
    }

    /** @test */
    public function 카테고리_수정_시_다른_엔티티와_슬러그_중복_검증됨(): void
    {
        // Given: 기존 카테고리와 페이지가 존재
        $category = Category::factory()->create(['slug' => 'my-category']);
        Page::factory()->create(['slug' => 'existing-page']);

        // When: 카테고리를 기존 페이지 슬러그로 수정 시도
        $response = $this->actingAs($this->admin)
                         ->put("/admin/categories/{$category->id}", [
                             'name' => $category->name,
                             'slug' => 'existing-page',
                             'description' => $category->description,
                         ]);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('slug');
    }

    /** @test */
    public function 자기_자신의_슬러그로_수정_시에는_허용됨(): void
    {
        // Given: 기존 페이지가 존재
        $page = Page::factory()->create(['slug' => 'my-unique-page']);

        // When: 같은 슬러그로 자기 자신을 수정
        $response = $this->actingAs($this->admin)
                         ->put("/admin/pages/{$page->id}", [
                             'title' => '수정된 제목',
                             'slug' => 'my-unique-page', // 동일한 슬러그
                             'content' => $page->content,
                             'template' => $page->template,
                             'status' => $page->status,
                         ]);

        // Then: 성공적으로 수정됨
        $response->assertRedirect();
        $this->assertDatabaseHas('pages', [
            'id' => $page->id,
            'title' => '수정된 제목',
            'slug' => 'my-unique-page',
        ]);
    }

    /** @test */
    public function 유니크한_슬러그로는_페이지를_생성할_수_있다(): void
    {
        // Given: 다른 슬러그들이 존재
        Page::factory()->create(['slug' => 'existing-page']);
        Category::factory()->create(['slug' => 'existing-category']);

        // When: 유니크한 슬러그로 페이지 생성
        $response = $this->actingAs($this->admin)
                         ->post('/admin/pages', [
                             'title' => '새로운 페이지',
                             'slug' => 'brand-new-page',
                             'content' => '새로운 페이지 내용입니다.',
                             'template' => 'default',
                             'status' => 'published',
                         ]);

        // Then: 성공적으로 생성됨
        $response->assertRedirect();
        $this->assertDatabaseHas('pages', [
            'slug' => 'brand-new-page',
        ]);
    }

    /** @test */
    public function 유니크한_슬러그로는_카테고리를_생성할_수_있다(): void
    {
        // Given: 다른 슬러그들이 존재
        Page::factory()->create(['slug' => 'existing-page']);
        Category::factory()->create(['slug' => 'existing-category']);

        // When: 유니크한 슬러그로 카테고리 생성
        $response = $this->actingAs($this->admin)
                         ->post('/admin/categories', [
                             'name' => '새로운 카테고리',
                             'slug' => 'brand-new-category',
                             'description' => '새로운 카테고리입니다.',
                         ]);

        // Then: 성공적으로 생성됨
        $response->assertRedirect();
        $this->assertDatabaseHas('categories', [
            'slug' => 'brand-new-category',
        ]);
    }

    /** @test */
    public function 빈_슬러그로_페이지_생성_시_자동_생성됨(): void
    {
        // When: 슬러그 없이 페이지 생성
        $response = $this->actingAs($this->admin)
                         ->post('/admin/pages', [
                             'title' => '자동 슬러그 페이지',
                             'slug' => '', // 빈 슬러그
                             'content' => '자동 슬러그 페이지입니다.',
                             'template' => 'default',
                             'status' => 'published',
                         ]);

        // Then: 성공적으로 생성되고 슬러그가 자동 생성됨
        $response->assertRedirect();
        $this->assertDatabaseHas('pages', [
            'title' => '자동 슬러그 페이지',
        ]);

        // 생성된 페이지의 슬러그가 비어있지 않은지 확인
        $page = Page::where('title', '자동 슬러그 페이지')->first();
        $this->assertNotEmpty($page->slug);
    }

    /** @test */
    public function 잘못된_슬러그_형식은_거부됨(): void
    {
        // When: 잘못된 형식의 슬러그로 페이지 생성 시도
        $response = $this->actingAs($this->admin)
                         ->post('/admin/pages', [
                             'title' => '잘못된 슬러그 페이지',
                             'slug' => 'Invalid Slug!@#', // 잘못된 형식
                             'content' => '잘못된 슬러그 페이지입니다.',
                             'template' => 'default',
                             'status' => 'published',
                         ]);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('slug');
    }

    /** @test */
    public function 한글_슬러그는_거부됨(): void
    {
        // When: 한글 슬러그로 페이지 생성 시도
        $response = $this->actingAs($this->admin)
                         ->post('/admin/pages', [
                             'title' => '한글 슬러그 페이지',
                             'slug' => '한글슬러그', // 한글
                             'content' => '한글 슬러그 페이지입니다.',
                             'template' => 'default',
                             'status' => 'published',
                         ]);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('slug');
    }

    /** @test */
    public function 너무_긴_슬러그는_거부됨(): void
    {
        // Given: 255자보다 긴 슬러그
        $longSlug = str_repeat('a', 256);

        // When: 긴 슬러그로 페이지 생성 시도
        $response = $this->actingAs($this->admin)
                         ->post('/admin/pages', [
                             'title' => '긴 슬러그 페이지',
                             'slug' => $longSlug,
                             'content' => '긴 슬러그 페이지입니다.',
                             'template' => 'default',
                             'status' => 'published',
                         ]);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('slug');
    }
}