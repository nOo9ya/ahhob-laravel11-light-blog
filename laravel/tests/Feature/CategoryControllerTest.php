<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Post;
use Spatie\Permission\Models\Role;

class CategoryControllerTest extends TestCase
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
    public function 관리자는_카테고리_목록을_볼_수_있다()
    {
        // Given: 카테고리들이 존재
        Category::factory()->count(5)->create();

        // When: 관리자가 카테고리 목록에 접근
        $response = $this->actingAs($this->admin)->get('/admin/categories');

        // Then: 성공적으로 응답
        $response->assertStatus(200);
        $response->assertViewIs('admin.categories.index');
        $response->assertViewHas('categories');
    }

    /** @test */
    public function 관리자는_새_카테고리를_생성할_수_있다()
    {
        // When: 관리자가 카테고리를 생성
        $categoryData = [
            'name' => '웹 개발',
            'slug' => 'web-development',
            'description' => '웹 개발에 관한 카테고리입니다.',
            'color' => '#3b82f6',
            'meta_description' => '웹 개발 카테고리',
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/categories', $categoryData);

        // Then: 카테고리가 생성됨
        $response->assertRedirect();
        $this->assertDatabaseHas('categories', [
            'name' => '웹 개발',
            'slug' => 'web-development',
        ]);
    }

    /** @test */
    public function 관리자는_카테고리를_수정할_수_있다()
    {
        // Given: 카테고리가 존재
        $category = Category::factory()->create(['name' => '기존 카테고리']);

        // When: 관리자가 카테고리를 수정
        $updateData = [
            'name' => '수정된 카테고리',
            'slug' => 'updated-category',
            'description' => '수정된 설명',
            'color' => '#ef4444',
        ];

        $response = $this->actingAs($this->admin)
                         ->put("/admin/categories/{$category->id}", $updateData);

        // Then: 카테고리가 수정됨
        $response->assertRedirect();
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => '수정된 카테고리',
        ]);
    }

    /** @test */
    public function 관리자는_카테고리를_삭제할_수_있다()
    {
        // Given: 카테고리가 존재
        $category = Category::factory()->create();

        // When: 관리자가 카테고리를 삭제
        $response = $this->actingAs($this->admin)
                         ->delete("/admin/categories/{$category->id}");

        // Then: 카테고리가 소프트 삭제됨
        $response->assertRedirect();
        $this->assertSoftDeleted('categories', ['id' => $category->id]);
    }

    /** @test */
    public function 하위_카테고리를_생성할_수_있다()
    {
        // Given: 상위 카테고리가 존재
        $parentCategory = Category::factory()->create(['name' => '개발']);

        // When: 하위 카테고리 생성
        $childData = [
            'name' => '프론트엔드',
            'slug' => 'frontend',
            'parent_id' => $parentCategory->id,
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/categories', $childData);

        // Then: 하위 카테고리가 생성됨
        $response->assertRedirect();
        $this->assertDatabaseHas('categories', [
            'name' => '프론트엔드',
            'parent_id' => $parentCategory->id,
        ]);
    }

    /** @test */
    public function 카테고리_이름은_필수_입력_항목이다()
    {
        // When: 이름 없이 카테고리 생성 시도
        $categoryData = [
            'slug' => 'test-slug',
            'description' => '설명만 있는 카테고리',
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/categories', $categoryData);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('name');
    }

    /** @test */
    public function 중복된_슬러그는_허용되지_않는다()
    {
        // Given: 기존 카테고리가 존재
        Category::factory()->create(['slug' => 'existing-slug']);

        // When: 같은 슬러그로 카테고리 생성 시도
        $categoryData = [
            'name' => '새 카테고리',
            'slug' => 'existing-slug',
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/categories', $categoryData);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('slug');
    }

    /** @test */
    public function 포스트가_있는_카테고리는_삭제할_수_없다()
    {
        // Given: 포스트가 연결된 카테고리가 존재
        $category = Category::factory()->create();
        Post::factory()->create(['category_id' => $category->id]);

        // When: 카테고리 삭제 시도
        $response = $this->actingAs($this->admin)
                         ->delete("/admin/categories/{$category->id}");

        // Then: 삭제 실패 메시지
        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    /** @test */
    public function 카테고리_계층구조가_올바르게_표시된다()
    {
        // Given: 계층구조를 가진 카테고리들이 존재
        $parent = Category::factory()->create(['name' => '부모 카테고리']);
        $child = Category::factory()->create([
            'name' => '자식 카테고리',
            'parent_id' => $parent->id
        ]);

        // When: 카테고리 목록 조회
        $response = $this->actingAs($this->admin)->get('/admin/categories');

        // Then: 계층구조가 표시됨
        $response->assertStatus(200);
        $response->assertSee('부모 카테고리');
        $response->assertSee('자식 카테고리');
    }

    /** @test */
    public function 카테고리를_특성_카테고리로_설정할_수_있다()
    {
        // Given: 카테고리가 존재
        $category = Category::factory()->create(['is_featured' => false]);

        // When: 특성 카테고리로 설정
        $updateData = [
            'name' => $category->name,
            'slug' => $category->slug,
            'is_featured' => true,
        ];

        $response = $this->actingAs($this->admin)
                         ->put("/admin/categories/{$category->id}", $updateData);

        // Then: 특성 카테고리로 설정됨
        $response->assertRedirect();
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'is_featured' => true,
        ]);
    }

    /** @test */
    public function 카테고리_정렬_순서를_변경할_수_있다()
    {
        // Given: 여러 카테고리가 존재
        $category1 = Category::factory()->create(['sort_order' => 1]);
        $category2 = Category::factory()->create(['sort_order' => 2]);
        $category3 = Category::factory()->create(['sort_order' => 3]);

        // When: 정렬 순서 변경
        $response = $this->actingAs($this->admin)
                         ->post('/admin/categories/reorder', [
                             'categories' => [
                                 ['id' => $category3->id, 'sort_order' => 1],
                                 ['id' => $category1->id, 'sort_order' => 2],
                                 ['id' => $category2->id, 'sort_order' => 3],
                             ]
                         ]);

        // Then: 정렬 순서가 변경됨
        $response->assertStatus(200);
        $this->assertEquals(1, $category3->fresh()->sort_order);
        $this->assertEquals(2, $category1->fresh()->sort_order);
        $this->assertEquals(3, $category2->fresh()->sort_order);
    }

    /** @test */
    public function 공개_페이지에서_카테고리_포스트를_볼_수_있다()
    {
        // Given: 카테고리와 발행된 포스트가 존재
        $category = Category::factory()->create(['slug' => 'web-development']);
        $post = Post::factory()->published()->create(['category_id' => $category->id]);

        // When: 공개 페이지에서 카테고리에 접근
        $response = $this->get("/{$category->slug}");

        // Then: 카테고리 포스트가 표시됨
        $response->assertStatus(200);
        $response->assertSee($category->name);
        $response->assertSee($post->title);
    }

    /** @test */
    public function 빈_카테고리도_공개_페이지에서_볼_수_있다()
    {
        // Given: 포스트가 없는 카테고리가 존재
        $category = Category::factory()->create(['slug' => 'empty-category']);

        // When: 공개 페이지에서 카테고리에 접근
        $response = $this->get("/{$category->slug}");

        // Then: 카테고리 페이지가 표시됨 (빈 상태)
        $response->assertStatus(200);
        $response->assertSee($category->name);
        $response->assertSee('아직 포스트가 없습니다');
    }

    /** @test */
    public function 비인증_사용자는_카테고리_관리에_접근할_수_없다()
    {
        // When: 비인증 사용자가 카테고리 관리 페이지에 접근
        $response = $this->get('/admin/categories');

        // Then: 로그인 페이지로 리다이렉트
        $response->assertRedirect('/admin/login');
    }

    /** @test */
    public function 카테고리_슬러그가_자동_생성된다()
    {
        // When: 슬러그 없이 카테고리 생성
        $categoryData = [
            'name' => '프론트엔드 개발',
            // slug 필드 없음
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/categories', $categoryData);

        // Then: 슬러그가 자동 생성됨
        $response->assertRedirect();
        $this->assertDatabaseHas('categories', [
            'name' => '프론트엔드 개발',
            'slug' => 'frontend-development', // 자동 생성된 슬러그
        ]);
    }

    /** @test */
    public function 카테고리_검색이_작동한다()
    {
        // Given: 다양한 카테고리가 존재
        Category::factory()->create(['name' => '웹 개발']);
        Category::factory()->create(['name' => '모바일 개발']);
        Category::factory()->create(['name' => '디자인']);

        // When: '개발'로 검색
        $response = $this->actingAs($this->admin)
                         ->get('/admin/categories?search=개발');

        // Then: 해당 카테고리들만 표시됨
        $response->assertStatus(200);
        $response->assertSee('웹 개발');
        $response->assertSee('모바일 개발');
        $response->assertDontSee('디자인');
    }
}
