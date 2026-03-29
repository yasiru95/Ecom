<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['MacBook Pro', 'iPhone 13', 'iPad Air', 'Wireless Mouse']),
            'category_id' => \App\Models\Category::factory(),
            'price' => $this->faker->randomFloat(2, 1, 1000),
        ];
    }
}
