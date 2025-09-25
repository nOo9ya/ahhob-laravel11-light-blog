<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ahhob\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'content' => $this->faker->paragraphs(2, true),
            'author_name' => $this->faker->name(),
            'author_email' => $this->faker->safeEmail(),
            'author_ip' => $this->faker->ipv4(),
            'status' => $this->faker->randomElement(['pending', 'approved', 'spam', 'trash']),
            'user_agent' => $this->faker->userAgent(),
            'is_anonymous' => $this->faker->boolean(60), // 60% 익명 댓글
            'spam_score' => $this->faker->numberBetween(0, 100),
            'approved_at' => $this->faker->optional(0.7)->dateTimeBetween('-1 year', 'now'),
            'post_id' => \App\Models\Ahhob\Post::factory(),
            'user_id' => $this->faker->optional(0.4)->randomElement([\App\Models\User::factory()]), // 40% 등록 사용자
            'parent_id' => null, // 기본적으로 최상위 댓글
        ];
    }

    /**
     * 승인된 댓글
     */
    public function approved()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
            'approved_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    /**
     * 대댓글
     */
    public function reply()
    {
        return $this->state(fn (array $attributes) => [
            'parent_id' => \App\Models\Ahhob\Comment::factory(),
        ]);
    }

    /**
     * 스팸 댓글
     */
    public function spam()
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'spam',
            'spam_score' => $this->faker->numberBetween(70, 100),
            'approved_at' => null,
        ]);
    }

    /**
     * 등록 사용자 댓글
     */
    public function authenticated()
    {
        return $this->state(fn (array $attributes) => [
            'is_anonymous' => false,
            'user_id' => \App\Models\User::factory(),
            'author_name' => null, // 사용자 모델에서 가져옴
            'author_email' => null, // 사용자 모델에서 가져옴
        ]);
    }
}
