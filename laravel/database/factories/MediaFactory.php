<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ahhob\Media>
 */
class MediaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fileName = $this->faker->uuid() . '.jpg';
        $type = $this->faker->randomElement(['image', 'document', 'video', 'audio']);
        
        return [
            'filename' => $fileName,
            'original_filename' => $this->faker->word() . '.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => $this->faker->numberBetween(100000, 5000000), // 100KB ~ 5MB
            'file_path' => 'uploads/' . $fileName,
            'type' => $type,
            'title' => $this->faker->sentence(3),
            'alt_text' => $this->faker->sentence(4),
            'caption' => $this->faker->optional()->sentence(6),
            'description' => $this->faker->optional()->paragraph(),
            'thumbnail_path' => $type === 'image' ? 'thumbnails/' . $fileName : null,
            'width' => $type === 'image' ? $this->faker->numberBetween(400, 2000) : null,
            'height' => $type === 'image' ? $this->faker->numberBetween(300, 1500) : null,
            'metadata' => json_encode([
                'camera' => $this->faker->optional()->company(),
                'focal_length' => $this->faker->optional()->randomFloat(1, 10, 200),
                'iso' => $this->faker->optional()->randomElement([100, 200, 400, 800, 1600]),
            ]),
            'user_id' => \App\Models\User::factory(),
        ];
    }

    /**
     * 이미지 타입
     */
    public function image()
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'image',
            'mime_type' => $this->faker->randomElement(['image/jpeg', 'image/png', 'image/gif', 'image/webp']),
            'width' => $this->faker->numberBetween(400, 2000),
            'height' => $this->faker->numberBetween(300, 1500),
            'thumbnail_path' => 'thumbnails/' . $attributes['filename'],
        ]);
    }

    /**
     * 문서 타입
     */
    public function document()
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'document',
            'mime_type' => $this->faker->randomElement(['application/pdf', 'application/msword', 'text/plain']),
            'width' => null,
            'height' => null,
            'thumbnail_path' => null,
        ]);
    }

    /**
     * 큰 파일 (5MB+)
     */
    public function large()
    {
        return $this->state(fn (array $attributes) => [
            'file_size' => $this->faker->numberBetween(5000000, 20000000), // 5MB ~ 20MB
        ]);
    }
}
