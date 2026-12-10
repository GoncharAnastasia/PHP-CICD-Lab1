<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => fake()->words(3, true),
            'sku' => fake()->unique()->bothify('PRD-####-??'),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 100, 60000),
            'stock' => fake()->numberBetween(0, 100),
            'is_active' => true,
        ];
    }
}
