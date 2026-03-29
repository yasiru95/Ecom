<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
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
        return [
            'name' => $this->faker->randomElement(['Laptops', 'Smartphones', 'Tablets', 'Accessories']),
            'description' => $this->faker->randomElement(['All kinds of laptops', 'Latest smartphones', 'Variety of tablets', 'Gadgets and accessories']),
        ];
    }
}
