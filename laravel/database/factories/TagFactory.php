<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ahhob\Tag>
 */
class TagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->word();

        return [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name),
            'description' => $this->faker->optional()->sentence(6),
            'color' => $this->faker->hexColor(),
            'is_featured' => $this->faker->boolean(20), // 20% 확률로 featured
            'sort_order' => $this->faker->numberBetween(1, 100),
            'meta_title' => $name,
            'meta_description' => $this->faker->sentence(8),
            'meta_keywords' => $this->faker->words(3, true),
        ];
    }

    /**
     * 특성 태그
     */
    public function featured()
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    /**
     * 기술 관련 태그
     */
    public function tech()
    {
        $techWords = ['PHP', 'Laravel', 'JavaScript', 'Vue.js', 'React', 'Docker', 'MySQL', 'Redis', 'AWS', 'Git'];
        
        return $this->state(fn (array $attributes) => [
            'name' => $this->faker->randomElement($techWords),
            'color' => $this->faker->randomElement(['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6']),
        ]);
    }
}
