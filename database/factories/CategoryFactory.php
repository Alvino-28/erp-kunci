<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(['Blank Key', 'Remote', 'Silinder', 'Aksesoris']).' '.fake()->numberBetween(1, 99),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
