<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence();

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => fn (array $attributes) => Str::slug($attributes['title']),
            'content' => fake()->paragraphs(3, true),
            'excerpt' => fake()->paragraph(),
            'status' => 'published',
            'published_at' => now()->subMinute(),
            'is_featured' => fake()->boolean(10),
            'is_popular' => fake()->boolean(10),
            'is_trending' => fake()->boolean(10),
            'display_priority' => fake()->numberBetween(0, 10),
            'views_count' => fake()->numberBetween(0, 10000),
        ];
    }

    /**
     * Indicate that the article is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }

    /**
     * Indicate that the article is archived.
     */
    public function archived(): static
    {
        return $this->state(fn () => [
            'status' => 'archived',
        ]);
    }
}
