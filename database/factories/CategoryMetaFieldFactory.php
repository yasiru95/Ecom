<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class CategoryMetaFieldFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => \App\Models\Category::factory(),
            'name' => $this->faker->randomElement(['RAM', 'CPU', 'Color', 'Size', 'Storage']),
            'type' => $this->faker->randomElement(['string', 'number', 'boolean']),
        ];
    }
}
