<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ahhob\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(4);

        return [
            'title' => $title,
            'slug' => \Illuminate\Support\Str::slug($title),
            'excerpt' => $this->faker->paragraph(2),
            'content' => $this->faker->paragraphs(8, true),
            'featured_image' => $this->faker->optional()->imageUrl(800, 600, 'business'),
            'status' => $this->faker->randomElement(['draft', 'published', 'scheduled']),
            'published_at' => $this->faker->optional(0.8)->dateTimeBetween('-1 year', 'now'),
            'view_count' => $this->faker->numberBetween(0, 1000),
            'is_featured' => $this->faker->boolean(20), // 20% 확률로 featured
            'meta_keywords' => $this->faker->words(5, true),
            'meta_description' => $this->faker->sentence(10),
            'og_title' => $title,
            'og_description' => $this->faker->sentence(8),
            'og_image' => $this->faker->optional()->imageUrl(1200, 630, 'business'),
            'twitter_title' => $title,
            'twitter_description' => $this->faker->sentence(8),
            'twitter_image' => $this->faker->optional()->imageUrl(1200, 630, 'business'),
            'category_id' => \App\Models\Ahhob\Category::factory(),
            'user_id' => \App\Models\User::factory(),
        ];
    }

    /**
     * 발행된 포스트 상태
     */
    public function published()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    /**
     * 특성 포스트
     */
    public function featured()
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
