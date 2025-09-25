<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\Tag;
use App\Models\Ahhob\Post;
use Spatie\Permission\Models\Role;

class TagControllerTest extends TestCase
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
    public function 관리자는_태그_목록을_볼_수_있다()
    {
        // Given: 태그들이 존재
        Tag::factory()->count(5)->create();

        // When: 관리자가 태그 목록에 접근
        $response = $this->actingAs($this->admin)->get('/admin/tags');

        // Then: 성공적으로 응답
        $response->assertStatus(200);
        $response->assertViewIs('admin.tags.index');
        $response->assertViewHas('tags');
    }

    /** @test */
    public function 관리자는_새_태그를_생성할_수_있다()
    {
        // When: 관리자가 태그를 생성
        $tagData = [
            'name' => 'Laravel',
            'slug' => 'laravel',
            'description' => 'Laravel 프레임워크에 관한 태그입니다.',
            'color' => '#ff2d20',
            'meta_description' => 'Laravel 태그',
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/tags', $tagData);

        // Then: 태그가 생성됨
        $response->assertRedirect();
        $this->assertDatabaseHas('tags', [
            'name' => 'Laravel',
            'slug' => 'laravel',
        ]);
    }

    /** @test */
    public function 관리자는_태그를_수정할_수_있다()
    {
        // Given: 태그가 존재
        $tag = Tag::factory()->create(['name' => '기존 태그']);

        // When: 관리자가 태그를 수정
        $updateData = [
            'name' => '수정된 태그',
            'slug' => 'updated-tag',
            'description' => '수정된 설명',
            'color' => '#10b981',
        ];

        $response = $this->actingAs($this->admin)
                         ->put("/admin/tags/{$tag->id}", $updateData);

        // Then: 태그가 수정됨
        $response->assertRedirect();
        $this->assertDatabaseHas('tags', [
            'id' => $tag->id,
            'name' => '수정된 태그',
        ]);
    }

    /** @test */
    public function 관리자는_태그를_삭제할_수_있다()
    {
        // Given: 태그가 존재
        $tag = Tag::factory()->create();

        // When: 관리자가 태그를 삭제
        $response = $this->actingAs($this->admin)
                         ->delete("/admin/tags/{$tag->id}");

        // Then: 태그가 소프트 삭제됨
        $response->assertRedirect();
        $this->assertSoftDeleted('tags', ['id' => $tag->id]);
    }

    /** @test */
    public function 태그_이름은_필수_입력_항목이다()
    {
        // When: 이름 없이 태그 생성 시도
        $tagData = [
            'slug' => 'test-slug',
            'description' => '설명만 있는 태그',
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/tags', $tagData);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('name');
    }

    /** @test */
    public function 중복된_태그_이름은_허용되지_않는다()
    {
        // Given: 기존 태그가 존재
        Tag::factory()->create(['name' => 'PHP']);

        // When: 같은 이름으로 태그 생성 시도
        $tagData = [
            'name' => 'PHP',
            'slug' => 'php-2',
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/tags', $tagData);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('name');
    }

    /** @test */
    public function 중복된_슬러그는_허용되지_않는다()
    {
        // Given: 기존 태그가 존재
        Tag::factory()->create(['slug' => 'existing-slug']);

        // When: 같은 슬러그로 태그 생성 시도
        $tagData = [
            'name' => '새 태그',
            'slug' => 'existing-slug',
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/tags', $tagData);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('slug');
    }

    /** @test */
    public function 포스트가_연결된_태그는_삭제할_수_없다()
    {
        // Given: 포스트에 연결된 태그가 존재
        $tag = Tag::factory()->create();
        $post = Post::factory()->create();
        $post->tags()->attach($tag->id);

        // When: 태그 삭제 시도
        $response = $this->actingAs($this->admin)
                         ->delete("/admin/tags/{$tag->id}");

        // Then: 삭제 실패 메시지
        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('tags', ['id' => $tag->id]);
    }

    /** @test */
    public function 태그를_특성_태그로_설정할_수_있다()
    {
        // Given: 태그가 존재
        $tag = Tag::factory()->create(['is_featured' => false]);

        // When: 특성 태그로 설정
        $updateData = [
            'name' => $tag->name,
            'slug' => $tag->slug,
            'is_featured' => true,
        ];

        $response = $this->actingAs($this->admin)
                         ->put("/admin/tags/{$tag->id}", $updateData);

        // Then: 특성 태그로 설정됨
        $response->assertRedirect();
        $this->assertDatabaseHas('tags', [
            'id' => $tag->id,
            'is_featured' => true,
        ]);
    }

    /** @test */
    public function 태그_색상이_올바른_형식인지_검증된다()
    {
        // When: 잘못된 색상 형식으로 태그 생성 시도
        $tagData = [
            'name' => '테스트 태그',
            'color' => 'invalid-color', // 잘못된 색상 형식
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/tags', $tagData);

        // Then: 유효성 검사 실패
        $response->assertSessionHasErrors('color');
    }

    /** @test */
    public function 공개_페이지에서_태그_포스트를_볼_수_있다()
    {
        // Given: 태그와 발행된 포스트가 존재
        $tag = Tag::factory()->create(['slug' => 'laravel']);
        $post = Post::factory()->published()->create();
        $post->tags()->attach($tag->id);

        // When: 공개 페이지에서 태그에 접근
        $response = $this->get("/tags/{$tag->slug}");

        // Then: 태그 포스트가 표시됨
        $response->assertStatus(200);
        $response->assertSee($tag->name);
        $response->assertSee($post->title);
    }

    /** @test */
    public function 포스트가_없는_태그도_공개_페이지에서_볼_수_있다()
    {
        // Given: 포스트가 연결되지 않은 태그가 존재
        $tag = Tag::factory()->create(['slug' => 'empty-tag']);

        // When: 공개 페이지에서 태그에 접근
        $response = $this->get("/tags/{$tag->slug}");

        // Then: 태그 페이지가 표시됨 (빈 상태)
        $response->assertStatus(200);
        $response->assertSee($tag->name);
        $response->assertSee('아직 포스트가 없습니다');
    }

    /** @test */
    public function 태그_인기도_순으로_정렬할_수_있다()
    {
        // Given: 포스트 수가 다른 태그들이 존재
        $popularTag = Tag::factory()->create(['name' => '인기 태그']);
        $normalTag = Tag::factory()->create(['name' => '일반 태그']);
        
        // 인기 태그에 더 많은 포스트 연결
        $posts1 = Post::factory()->count(5)->create();
        $posts2 = Post::factory()->count(2)->create();
        
        $popularTag->posts()->attach($posts1->pluck('id'));
        $normalTag->posts()->attach($posts2->pluck('id'));

        // When: 인기도 순으로 태그 목록 조회
        $response = $this->actingAs($this->admin)
                         ->get('/admin/tags?sort=popularity');

        // Then: 인기 태그가 먼저 표시됨
        $response->assertStatus(200);
        $response->assertSeeInOrder(['인기 태그', '일반 태그']);
    }

    /** @test */
    public function 태그_슬러그가_자동_생성된다()
    {
        // When: 슬러그 없이 태그 생성
        $tagData = [
            'name' => 'Vue.js 개발',
            // slug 필드 없음
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/tags', $tagData);

        // Then: 슬러그가 자동 생성됨
        $response->assertRedirect();
        $this->assertDatabaseHas('tags', [
            'name' => 'Vue.js 개발',
            'slug' => 'vuejs-development', // 자동 생성된 슬러그
        ]);
    }

    /** @test */
    public function 태그_벌크_삭제가_작동한다()
    {
        // Given: 여러 태그가 존재 (포스트와 연결되지 않음)
        $tags = Tag::factory()->count(3)->create();
        $tagIds = $tags->pluck('id')->toArray();

        // When: 벌크 삭제 액션 실행
        $response = $this->actingAs($this->admin)
                         ->delete('/admin/tags/bulk-delete', [
                             'tag_ids' => $tagIds,
                         ]);

        // Then: 모든 태그가 삭제됨
        $response->assertRedirect();
        foreach ($tagIds as $id) {
            $this->assertSoftDeleted('tags', ['id' => $id]);
        }
    }

    /** @test */
    public function 태그_검색이_작동한다()
    {
        // Given: 다양한 태그가 존재
        Tag::factory()->create(['name' => 'Laravel']);
        Tag::factory()->create(['name' => 'PHP']);
        Tag::factory()->create(['name' => 'JavaScript']);

        // When: 'PHP'로 검색
        $response = $this->actingAs($this->admin)
                         ->get('/admin/tags?search=PHP');

        // Then: 해당 태그만 표시됨
        $response->assertStatus(200);
        $response->assertSee('PHP');
        $response->assertDontSee('Laravel');
        $response->assertDontSee('JavaScript');
    }

    /** @test */
    public function 비인증_사용자는_태그_관리에_접근할_수_없다()
    {
        // When: 비인증 사용자가 태그 관리 페이지에 접근
        $response = $this->get('/admin/tags');

        // Then: 로그인 페이지로 리다이렉트
        $response->assertRedirect('/admin/login');
    }

    /** @test */
    public function 태그_통계_정보가_표시된다()
    {
        // Given: 포스트가 연결된 태그가 존재
        $tag = Tag::factory()->create();
        $posts = Post::factory()->published()->count(3)->create();
        $tag->posts()->attach($posts->pluck('id'));

        // When: 태그 상세 정보 조회
        $response = $this->actingAs($this->admin)
                         ->get("/admin/tags/{$tag->id}");

        // Then: 포스트 수 등 통계 정보가 표시됨
        $response->assertStatus(200);
        $response->assertSee('3개의 포스트');
    }

    /** @test */
    public function 태그_자동완성_API가_작동한다()
    {
        // Given: 태그들이 존재
        Tag::factory()->create(['name' => 'Laravel']);
        Tag::factory()->create(['name' => 'PHP']);

        // When: 자동완성 API 호출
        $response = $this->get('/api/tags/autocomplete?q=La');

        // Then: JSON 응답으로 제안 목록 반환
        $response->assertStatus(200);
        $response->assertJson([
            'suggestions' => [
                ['id' => 1, 'name' => 'Laravel']
            ]
        ]);
    }
}
