<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\SubCategory;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = Supplier::all();

        foreach (Category::all() as $category) {
            foreach ($category->subCategories as $subCategory) {
                Item::factory()->count(3)->create([
                    'category_id' => $category->id,
                    'sub_category_id' => $subCategory->id,
                    'supplier_id' => $suppliers->random()->id,
                    'status' => 'Aktif',
                ])->each(function ($item) {
                    Inventory::create([
                        'item_id' => $item->id,
                        'opening_stock' => $item->initial_stock,
                        'received_qty' => 0,
                        'duplicate_qty' => 0,
                        'current_stock' => $item->initial_stock,
                        'minimum_stock' => $item->min_stock,
                    ]);
                });
            }
        }
    }
}
