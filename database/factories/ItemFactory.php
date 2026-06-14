<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'item_code' => 'ITM-'.fake()->unique()->numerify('####'),
            'name' => fake()->randomElement(['Blank Key', 'Remote Key', 'Shell Key', 'Kunci Mobil', 'Kunci Rumah']).' '.fake()->bothify('??-##'),
            'category_id' => Category::factory(),
            'sub_category_id' => SubCategory::factory(),
            'supplier_id' => Supplier::factory(),
            'item_type' => fake()->randomElement(['Blank Key', 'Remote', 'Aksesoris']),
            'status' => fake()->randomElement(['Aktif', 'Nonaktif']),
            'initial_stock' => fake()->numberBetween(5, 100),
            'unit_price' => fake()->numberBetween(15000, 150000),
            'min_stock' => fake()->numberBetween(3, 10),
            'description' => fake()->sentence(),
        ];
    }
}
