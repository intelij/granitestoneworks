<?php

namespace Database\Factories;

use App\Models\Stone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Stone>
 */
class StoneFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'colour' => fake()->randomElement(['black', 'white', 'grey', 'brown', 'cream', 'multi-colour']),
            'finish' => fake()->randomElement(['polished', 'honed', 'flamed', 'leathered']),
            'pattern' => fake()->randomElement(['veined', 'speckled', 'solid']),
            'description' => fake()->sentence(),
            'image' => 'images/stones/placeholder.webp',
            'is_published' => true,
        ];
    }
}
