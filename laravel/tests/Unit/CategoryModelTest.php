<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CategoryModelTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /** @test */
    public function 카테고리의_슬러그가_자동으로_생성된다()
    {
        $category = Category::factory()->create([
            'name' => 'Laravel Framework',
            'slug' => null,
        ]);

        $this->assertNotEmpty($category->slug);
        $this->assertEquals('laravel-framework', $category->slug);
    }

    /** @test */
    public function 부모_카테고리_관계가_올바르게_작동한다()
    {
        $parentCategory = Category::factory()->create(['name' => '프로그래밍']);
        $childCategory = Category::factory()->create([
            'name' => 'Laravel',
            'parent_id' => $parentCategory->id,
        ]);

        $this->assertEquals($parentCategory->id, $childCategory->parent_id);
        $this->assertEquals('프로그래밍', $childCategory->parent->name);
        $this->assertInstanceOf(Category::class, $childCategory->parent);
    }

    /** @test */
    public function 자식_카테고리_관계가_올바르게_작동한다()
    {
        $parentCategory = Category::factory()->create(['name' => '프로그래밍']);
        
        $child1 = Category::factory()->create([
            'name' => 'Laravel',
            'parent_id' => $parentCategory->id,
        ]);
        
        $child2 = Category::factory()->create([
            'name' => 'Vue.js',
            'parent_id' => $parentCategory->id,
        ]);

        $this->assertCount(2, $parentCategory->children);
        $this->assertTrue($parentCategory->children->contains('name', 'Laravel'));
        $this->assertTrue($parentCategory->children->contains('name', 'Vue.js'));
    }

    /** @test */
    public function 카테고리의_포스트_관계가_올바르게_작동한다()
    {
        $category = Category::factory()->create(['name' => 'Technology']);
        
        Post::factory()->count(3)->create([
            'category_id' => $category->id,
            'user_id' => $this->user->id,
        ]);

        $this->assertCount(3, $category->posts);
        $this->assertInstanceOf(Post::class, $category->posts->first());
    }

    /** @test */
    public function 카테고리가_활성_상태인지_확인할_수_있다()
    {
        $activeCategory = Category::factory()->create(['is_active' => true]);
        $inactiveCategory = Category::factory()->create(['is_active' => false]);

        $this->assertTrue($activeCategory->isActive());
        $this->assertFalse($inactiveCategory->isActive());
    }

    /** @test */
    public function 카테고리가_루트_카테고리인지_확인할_수_있다()
    {
        $rootCategory = Category::factory()->create(['parent_id' => null]);
        $childCategory = Category::factory()->create([
            'parent_id' => $rootCategory->id,
        ]);

        $this->assertTrue($rootCategory->isRoot());
        $this->assertFalse($childCategory->isRoot());
    }

    /** @test */
    public function 카테고리가_리프_카테고리인지_확인할_수_있다()
    {
        $parentCategory = Category::factory()->create();
        $leafCategory = Category::factory()->create([
            'parent_id' => $parentCategory->id,
        ]);

        $this->assertTrue($leafCategory->isLeaf());
        $this->assertFalse($parentCategory->isLeaf());
    }

    /** @test */
    public function 카테고리의_깊이를_계산할_수_있다()
    {
        $level1 = Category::factory()->create(['name' => 'Level 1']);
        $level2 = Category::factory()->create([
            'name' => 'Level 2',
            'parent_id' => $level1->id,
        ]);
        $level3 = Category::factory()->create([
            'name' => 'Level 3',
            'parent_id' => $level2->id,
        ]);

        $this->assertEquals(0, $level1->getDepth());
        $this->assertEquals(1, $level2->getDepth());
        $this->assertEquals(2, $level3->getDepth());
    }

    /** @test */
    public function 카테고리의_전체_경로를_가져올_수_있다()
    {
        $level1 = Category::factory()->create(['name' => 'Programming']);
        $level2 = Category::factory()->create([
            'name' => 'Web Development',
            'parent_id' => $level1->id,
        ]);
        $level3 = Category::factory()->create([
            'name' => 'Laravel',
            'parent_id' => $level2->id,
        ]);

        $path = $level3->getPath();
        
        $this->assertCount(3, $path);
        $this->assertEquals('Programming', $path[0]->name);
        $this->assertEquals('Web Development', $path[1]->name);
        $this->assertEquals('Laravel', $path[2]->name);
    }

    /** @test */
    public function 카테고리의_조상들을_가져올_수_있다()
    {
        $grandParent = Category::factory()->create(['name' => 'Technology']);
        $parent = Category::factory()->create([
            'name' => 'Programming',
            'parent_id' => $grandParent->id,
        ]);
        $child = Category::factory()->create([
            'name' => 'Laravel',
            'parent_id' => $parent->id,
        ]);

        $ancestors = $child->getAncestors();
        
        $this->assertCount(2, $ancestors);
        $this->assertEquals('Technology', $ancestors[0]->name);
        $this->assertEquals('Programming', $ancestors[1]->name);
    }

    /** @test */
    public function 카테고리의_후손들을_가져올_수_있다()
    {
        $parent = Category::factory()->create(['name' => 'Programming']);
        
        $child1 = Category::factory()->create([
            'name' => 'Web Development',
            'parent_id' => $parent->id,
        ]);
        
        $child2 = Category::factory()->create([
            'name' => 'Mobile Development',
            'parent_id' => $parent->id,
        ]);
        
        $grandChild = Category::factory()->create([
            'name' => 'Laravel',
            'parent_id' => $child1->id,
        ]);

        $descendants = $parent->getDescendants();
        
        $this->assertCount(3, $descendants);
        $this->assertTrue($descendants->contains('name', 'Web Development'));
        $this->assertTrue($descendants->contains('name', 'Mobile Development'));
        $this->assertTrue($descendants->contains('name', 'Laravel'));
    }

    /** @test */
    public function 활성_카테고리만_조회하는_스코프가_작동한다()
    {
        Category::factory()->count(2)->create(['is_active' => true]);
        Category::factory()->count(3)->create(['is_active' => false]);

        $activeCategories = Category::active()->get();
        
        $this->assertCount(2, $activeCategories);
    }

    /** @test */
    public function 루트_카테고리만_조회하는_스코프가_작동한다()
    {
        $rootCategories = Category::factory()->count(2)->create(['parent_id' => null]);
        $parentCategory = $rootCategories->first();
        
        Category::factory()->count(3)->create(['parent_id' => $parentCategory->id]);

        $roots = Category::roots()->get();
        
        $this->assertCount(2, $roots);
    }

    /** @test */
    public function 특정_부모의_자식_카테고리만_조회하는_스코프가_작동한다()
    {
        $parent1 = Category::factory()->create();
        $parent2 = Category::factory()->create();
        
        Category::factory()->count(2)->create(['parent_id' => $parent1->id]);
        Category::factory()->count(3)->create(['parent_id' => $parent2->id]);

        $parent1Children = Category::childrenOf($parent1->id)->get();
        $parent2Children = Category::childrenOf($parent2->id)->get();
        
        $this->assertCount(2, $parent1Children);
        $this->assertCount(3, $parent2Children);
    }

    /** @test */
    public function 카테고리의_포스트_수를_계산할_수_있다()
    {
        $category = Category::factory()->create();
        
        Post::factory()->count(5)->create([
            'category_id' => $category->id,
            'user_id' => $this->user->id,
        ]);

        $this->assertEquals(5, $category->getPostCount());
    }

    /** @test */
    public function 카테고리의_발행된_포스트_수를_계산할_수_있다()
    {
        $category = Category::factory()->create();
        
        Post::factory()->count(3)->create([
            'category_id' => $category->id,
            'user_id' => $this->user->id,
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);
        
        Post::factory()->count(2)->create([
            'category_id' => $category->id,
            'user_id' => $this->user->id,
            'status' => Post::STATUS_DRAFT,
        ]);

        $this->assertEquals(3, $category->getPublishedPostCount());
    }

    /** @test */
    public function 카테고리에_포스트가_있는지_확인할_수_있다()
    {
        $categoryWithPosts = Category::factory()->create();
        $categoryWithoutPosts = Category::factory()->create();
        
        Post::factory()->create([
            'category_id' => $categoryWithPosts->id,
            'user_id' => $this->user->id,
        ]);

        $this->assertTrue($categoryWithPosts->hasPosts());
        $this->assertFalse($categoryWithoutPosts->hasPosts());
    }

    /** @test */
    public function 카테고리를_안전하게_삭제할_수_있다()
    {
        $category = Category::factory()->create();
        
        Post::factory()->create([
            'category_id' => $category->id,
            'user_id' => $this->user->id,
        ]);

        $result = $category->safeDelete();
        
        $this->assertFalse($result); // 포스트가 있으므로 삭제 실패
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    /** @test */
    public function 포스트가_없는_카테고리는_안전하게_삭제할_수_있다()
    {
        $category = Category::factory()->create();

        $result = $category->safeDelete();
        
        $this->assertTrue($result); // 포스트가 없으므로 삭제 성공
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    /** @test */
    public function 카테고리의_URL을_생성할_수_있다()
    {
        $category = Category::factory()->create([
            'slug' => 'laravel-tutorials'
        ]);

        $url = $category->getUrl();
        
        $this->assertStringContainsString('laravel-tutorials', $url);
        $this->assertStringContainsString('category', $url);
    }

    /** @test */
    public function 카테고리의_메타_정보를_가져올_수_있다()
    {
        $category = Category::factory()->create([
            'name' => 'Laravel Tutorials',
            'description' => 'Learn Laravel framework',
            'meta_title' => 'Best Laravel Tutorials',
            'meta_description' => 'Comprehensive Laravel tutorials and guides',
        ]);

        $this->assertEquals('Best Laravel Tutorials', $category->getMetaTitle());
        $this->assertEquals('Comprehensive Laravel tutorials and guides', $category->getMetaDescription());
    }
}
