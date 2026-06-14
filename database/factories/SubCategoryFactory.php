<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubCategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => fake()->randomElement(['Yale', 'Honda', 'Toyota', 'Motor', 'Rumah']).' '.fake()->numberBetween(1, 99),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
