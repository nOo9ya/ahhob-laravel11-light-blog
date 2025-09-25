<?php

namespace Database\Factories\Ahhob;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Ahhob\Theme;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ahhob\Theme>
 */
class ThemeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Theme::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->slug(2),
            'display_name' => $this->faker->words(2, true) . ' 테마',
            'description' => $this->faker->sentence(),
            'version' => $this->faker->semver(),
            'author' => $this->faker->name(),
            'homepage' => $this->faker->optional(0.7)->url(),
            'is_active' => false,
            'settings' => [
                'colors' => [
                    'primary' => $this->faker->hexColor(),
                    'secondary' => $this->faker->hexColor(),
                    'accent' => $this->faker->hexColor(),
                ],
                'typography' => [
                    'font_family' => $this->faker->randomElement(['Inter', 'Roboto', 'Open Sans', 'Lato']),
                    'font_size' => $this->faker->randomElement(['14px', '16px', '18px']),
                ],
                'layout' => [
                    'container_width' => $this->faker->randomElement(['1200px', '1140px', '1024px']),
                    'sidebar_position' => $this->faker->randomElement(['left', 'right', 'none']),
                ],
                'features' => [
                    'dark_mode' => $this->faker->boolean(),
                    'breadcrumbs' => $this->faker->boolean(),
                    'search' => $this->faker->boolean(),
                ],
            ],
        ];
    }

    /**
     * 활성화된 테마
     *
     * @return static
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * 기본 테마
     *
     * @return static
     */
    public function default(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'default',
            'display_name' => '기본 테마',
            'description' => '블로그의 기본 테마입니다.',
            'version' => '1.0.0',
            'author' => 'Ahhob Team',
            'is_active' => true,
            'settings' => [
                'colors' => [
                    'primary' => '#3b82f6',
                    'secondary' => '#6b7280',
                    'accent' => '#f59e0b',
                ],
                'typography' => [
                    'font_family' => 'Inter',
                    'font_size' => '16px',
                ],
                'layout' => [
                    'container_width' => '1200px',
                    'sidebar_position' => 'right',
                ],
                'features' => [
                    'dark_mode' => true,
                    'breadcrumbs' => true,
                    'search' => true,
                ],
            ],
        ]);
    }

    /**
     * Modern 테마
     *
     * @return static
     */
    public function modern(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'modern',
            'display_name' => 'Modern 테마',
            'description' => '현대적이고 깔끔한 디자인의 테마입니다.',
            'version' => '1.0.0',
            'author' => 'Ahhob Team',
            'settings' => [
                'colors' => [
                    'primary' => '#6366f1',
                    'secondary' => '#8b5cf6',
                    'accent' => '#06b6d4',
                ],
                'typography' => [
                    'font_family' => 'Inter',
                    'font_size' => '16px',
                ],
                'layout' => [
                    'container_width' => '1140px',
                    'sidebar_position' => 'none',
                ],
                'features' => [
                    'dark_mode' => true,
                    'breadcrumbs' => false,
                    'search' => true,
                ],
            ],
        ]);
    }

    /**
     * 최소한의 설정을 가진 테마
     *
     * @return static
     */
    public function minimal(): static
    {
        return $this->state(fn (array $attributes) => [
            'settings' => [
                'colors' => [
                    'primary' => '#000000',
                    'secondary' => '#666666',
                ],
                'features' => [
                    'dark_mode' => false,
                    'search' => true,
                ],
            ],
        ]);
    }

    /**
     * 다크 모드 지원 테마
     *
     * @return static
     */
    public function darkMode(): static
    {
        return $this->state(fn (array $attributes) => [
            'settings' => array_merge($attributes['settings'] ?? [], [
                'colors' => [
                    'primary' => '#3b82f6',
                    'secondary' => '#374151',
                    'accent' => '#f59e0b',
                    'background' => '#1f2937',
                    'text' => '#f9fafb',
                ],
                'features' => array_merge($attributes['settings']['features'] ?? [], [
                    'dark_mode' => true,
                ]),
            ]),
        ]);
    }
}