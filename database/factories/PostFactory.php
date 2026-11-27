<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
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
        return [
            'title' => fake()->sentence(6),
            'category' => fake()->randomElement(['kitchens', 'memorials', 'guides']),
            'excerpt' => fake()->sentence(),
            'body' => fake()->paragraphs(5, true),
            'is_published' => true,
            'published_at' => now(),
        ];
    }

    /**
     * Mark the post as unpublished.
     */
    public function unpublished(): static
    {
        return $this->state(fn () => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
