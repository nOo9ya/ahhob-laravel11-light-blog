<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ahhob\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->words(2, true);

        return [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name),
            'description' => $this->faker->optional()->sentence(8),
            'image' => $this->faker->optional()->imageUrl(400, 300, 'abstract'),
            'color' => $this->faker->hexColor(),
            'is_featured' => $this->faker->boolean(30), // 30% 확률로 featured
            'sort_order' => $this->faker->numberBetween(1, 100),
            'meta_title' => $name,
            'meta_description' => $this->faker->sentence(10),
            'meta_keywords' => $this->faker->words(3, true),
            'parent_id' => null, // 기본적으로 최상위 카테고리
        ];
    }

    /**
     * 특성 카테고리
     */
    public function featured()
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    /**
     * 하위 카테고리
     */
    public function child()
    {
        return $this->state(fn (array $attributes) => [
            'parent_id' => \App\Models\Ahhob\Category::factory(),
        ]);
    }
}
