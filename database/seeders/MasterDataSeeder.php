<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Kunci Rumah' => ['Yale', 'Silinder', 'Padlock'],
            'Kunci Mobil' => ['Toyota', 'Honda', 'Daihatsu'],
            'Kunci Motor' => ['Yamaha', 'Honda', 'Suzuki'],
            'Remote' => ['Smart Key', 'Remote Shell', 'Baterai'],
        ];

        foreach ($categories as $categoryName => $subs) {
            $category = Category::create([
                'name' => $categoryName,
                'description' => 'Kategori '.$categoryName,
                'is_active' => true,
            ]);

            foreach ($subs as $sub) {
                SubCategory::create([
                    'category_id' => $category->id,
                    'name' => $sub,
                    'description' => 'Sub kategori '.$sub,
                    'is_active' => true,
                ]);
            }
        }

        Supplier::factory()->count(6)->create();
    }
}
