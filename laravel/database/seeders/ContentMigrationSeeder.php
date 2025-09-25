<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Post;

/**
 * 기존 콘텐츠를 새로운 카테고리 구조로 재분류하는 시더
 *
 * 기존 카테고리 구조에서 새로운 개인 블로그 구조로 마이그레이션
 * - 재테크 관련 → 금융
 * - 과학 관련 → 과학
 * - AI/기술 관련 → IT
 * - 새로 추가: 부동산
 */
class ContentMigrationSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🔄 콘텐츠 재분류 마이그레이션 시작...');

        // 카테고리 매핑 정의
        $categoryMapping = $this->getCategoryMapping();

        // 기존 포스트들을 새로운 카테고리로 재분류
        $this->migratePostCategories($categoryMapping);

        // 사용하지 않는 구 카테고리 비활성화
        $this->deactivateOldCategories();

        $this->command->info('✅ 콘텐츠 재분류 마이그레이션 완료!');
        $this->printMigrationSummary();
    }

    /**
     * 기존 카테고리에서 새로운 카테고리로의 매핑 정의
     */
    private function getCategoryMapping(): array
    {
        return [
            // 재테크/투자 관련 → 금융
            'investment-finance' => 'finance',
            'personal-finance' => 'personal-finance',
            'stocks' => 'investment-info',
            'cryptocurrency' => 'investment-info',

            // 과학 관련 → 과학
            'science-research' => 'science',
            'life-sciences' => 'basic-science',
            'physics-chemistry' => 'basic-science',
            'space-science' => 'basic-science',
            'environmental-science' => 'applied-science',
            'materials-science' => 'applied-science',

            // AI/기술 관련 → IT
            'artificial-intelligence' => 'artificial-intelligence',
            'machine-learning' => 'artificial-intelligence',
            'quantum-computing' => 'quantum-computing',
            'ai-development' => 'software',
            'computer-vision' => 'artificial-intelligence',
            'chatgpt-analysis' => 'artificial-intelligence',

            // 기타 기술 → IT
            'tech-innovation' => 'tech-innovation',
            'software' => 'software',
            'hardware' => 'hardware',
            'cloud' => 'cloud',
        ];
    }

    /**
     * 포스트들을 새로운 카테고리로 재분류
     */
    private function migratePostCategories(array $mapping): void
    {
        $migratedCount = 0;

        foreach ($mapping as $oldSlug => $newSlug) {
            // 기존 카테고리 찾기
            $oldCategory = Category::where('slug', $oldSlug)->first();
            if (!$oldCategory) {
                $this->command->warn("⚠️  기존 카테고리를 찾을 수 없음: {$oldSlug}");
                continue;
            }

            // 새로운 카테고리 찾기
            $newCategory = Category::where('slug', $newSlug)->first();
            if (!$newCategory) {
                $this->command->warn("⚠️  새로운 카테고리를 찾을 수 없음: {$newSlug}");
                continue;
            }

            // 해당 카테고리의 포스트들 이동
            $posts = Post::where('category_id', $oldCategory->id)->get();
            foreach ($posts as $post) {
                $post->update(['category_id' => $newCategory->id]);
                $migratedCount++;

                $this->command->line("📝 포스트 이동: '{$post->title}' → {$newCategory->name}");
            }
        }

        $this->command->info("✅ 총 {$migratedCount}개 포스트가 재분류되었습니다.");
    }

    /**
     * 사용하지 않는 구 카테고리들 비활성화
     */
    private function deactivateOldCategories(): void
    {
        $oldSlugs = [
            'investment-finance', 'stocks', 'cryptocurrency',
            'life-sciences', 'physics-chemistry', 'space-science',
            'environmental-science', 'materials-science',
            'machine-learning', 'ai-development', 'computer-vision',
            'chatgpt-analysis'
        ];

        $deactivatedCount = 0;

        foreach ($oldSlugs as $slug) {
            $category = Category::where('slug', $slug)->first();
            if ($category && $category->posts()->count() === 0) {
                $category->update(['is_active' => false]);
                $deactivatedCount++;
                $this->command->line("🔒 비활성화: {$category->name}");
            }
        }

        $this->command->info("✅ {$deactivatedCount}개 빈 카테고리가 비활성화되었습니다.");
    }

    /**
     * 마이그레이션 결과 요약 출력
     */
    private function printMigrationSummary(): void
    {
        $this->command->info('');
        $this->command->info('📊 마이그레이션 결과 요약:');
        $this->command->info('=====================================');

        // 메인 카테고리별 포스트 수 출력
        $mainCategories = ['finance', 'real-estate', 'it', 'science'];

        foreach ($mainCategories as $slug) {
            $category = Category::where('slug', $slug)->first();
            if ($category) {
                $postCount = $this->getPostCountForCategoryTree($category);
                $this->command->info("📁 {$category->name}: {$postCount}개 포스트");
            }
        }

        $totalPosts = Post::count();
        $this->command->info("📝 전체 포스트: {$totalPosts}개");
        $this->command->info('');
    }

    /**
     * 카테고리와 하위 카테고리의 전체 포스트 수 계산
     */
    private function getPostCountForCategoryTree(Category $category): int
    {
        $count = $category->posts()->count();

        // 하위 카테고리들의 포스트도 포함
        foreach ($category->children as $child) {
            $count += $this->getPostCountForCategoryTree($child);
        }

        return $count;
    }
}