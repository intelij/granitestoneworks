<?php

namespace Database\Factories;

use App\Models\PortfolioProject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PortfolioProject>
 */
class PortfolioProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'category' => fake()->randomElement([
                PortfolioProject::CATEGORY_KITCHEN,
                PortfolioProject::CATEGORY_MEMORIAL,
                PortfolioProject::CATEGORY_OTHER,
            ]),
            'style' => fake()->randomElement(['modern', 'classic', 'contemporary', 'traditional']),
            'description' => fake()->sentence(),
            'image' => 'images/portfolio/placeholder.webp',
            'is_inspiration' => true,
            'is_published' => true,
        ];
    }
}
