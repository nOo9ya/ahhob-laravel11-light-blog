<?php

namespace Database\Factories\Ahhob;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Ahhob\Page;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ahhob\Page>
 */
class PageFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Page::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(3, false);
        $slug = Str::slug($title) . '-' . $this->faker->unique()->numberBetween(1, 9999);

        return [
            'title' => $title,
            'slug' => $slug,
            'content' => $this->faker->paragraphs(5, true),
            'content_html' => '<p>' . implode('</p><p>', $this->faker->paragraphs(5)) . '</p>',
            'template' => $this->faker->randomElement(['default', 'about', 'contact', 'privacy', 'terms']),
            'status' => $this->faker->randomElement(['draft', 'published', 'archived']),
            'meta_title' => $this->faker->optional(0.3)->sentence(4, false),
            'meta_description' => $this->faker->optional(0.5)->paragraph(1),
            'sort_order' => $this->faker->numberBetween(0, 100),
            'is_featured' => $this->faker->boolean(20), // 20% 확률로 특별 페이지
        ];
    }

    /**
     * 게시된 페이지 상태
     *
     * @return static
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
        ]);
    }

    /**
     * 초안 페이지 상태
     *
     * @return static
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
        ]);
    }

    /**
     * 보관된 페이지 상태
     *
     * @return static
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'archived',
        ]);
    }

    /**
     * 특별 페이지
     *
     * @return static
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
            'sort_order' => $this->faker->numberBetween(1, 10),
        ]);
    }

    /**
     * 소개 템플릿 페이지
     *
     * @return static
     */
    public function aboutTemplate(): static
    {
        return $this->state(fn (array $attributes) => [
            'template' => 'about',
            'title' => '회사 소개',
            'slug' => 'about',
            'content' => '우리 회사는 혁신적인 기술로 세상을 변화시키고 있습니다.',
        ]);
    }

    /**
     * 연락처 템플릿 페이지
     *
     * @return static
     */
    public function contactTemplate(): static
    {
        return $this->state(fn (array $attributes) => [
            'template' => 'contact',
            'title' => '연락처',
            'slug' => 'contact',
            'content' => '언제든지 연락주세요. 성심껏 도와드리겠습니다.',
        ]);
    }

    /**
     * 개인정보처리방침 템플릿 페이지
     *
     * @return static
     */
    public function privacyTemplate(): static
    {
        return $this->state(fn (array $attributes) => [
            'template' => 'privacy',
            'title' => '개인정보처리방침',
            'slug' => 'privacy',
            'content' => '본 개인정보처리방침은 고객의 개인정보를 안전하게 보호하기 위해 제정되었습니다.',
        ]);
    }

    /**
     * 이용약관 템플릿 페이지
     *
     * @return static
     */
    public function termsTemplate(): static
    {
        return $this->state(fn (array $attributes) => [
            'template' => 'terms',
            'title' => '이용약관',
            'slug' => 'terms',
            'content' => '본 이용약관은 서비스 이용에 관한 조건과 절차를 규정합니다.',
        ]);
    }

    /**
     * SEO 최적화된 페이지
     *
     * @return static
     */
    public function seoOptimized(): static
    {
        return $this->state(function (array $attributes) {
            $title = $attributes['title'] ?? $this->faker->sentence(3, false);
            return [
                'meta_title' => $title . ' - ' . $this->faker->words(2, true),
                'meta_description' => $this->faker->sentence(12),
            ];
        });
    }

    /**
     * 긴 콘텐츠를 가진 페이지
     *
     * @return static
     */
    public function longContent(): static
    {
        return $this->state(fn (array $attributes) => [
            'content' => $this->faker->paragraphs(20, true),
            'content_html' => '<p>' . implode('</p><p>', $this->faker->paragraphs(20)) . '</p>',
        ]);
    }

    /**
     * 최소 콘텐츠 페이지
     *
     * @return static
     */
    public function minimalContent(): static
    {
        return $this->state(fn (array $attributes) => [
            'content' => $this->faker->sentence(10),
            'content_html' => '<p>' . $this->faker->sentence(10) . '</p>',
        ]);
    }
}