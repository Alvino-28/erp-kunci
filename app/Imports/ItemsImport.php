<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Item;
use App\Models\SubCategory;
use App\Models\Supplier;
use App\Services\InventoryService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ItemsImport implements ToCollection, WithHeadingRow
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $category = Category::firstOrCreate(['name' => $row['kategori'] ?? 'Umum']);
            $subCategory = SubCategory::firstOrCreate([
                'category_id' => $category->id,
                'name' => $row['sub_kategori'] ?? 'Umum',
            ]);
            $supplier = ! empty($row['supplier'])
                ? Supplier::firstOrCreate(['name' => $row['supplier']])
                : null;

            $item = Item::updateOrCreate(
                ['item_code' => $row['id_item']],
                [
                    'name' => $row['nama_item'],
                    'category_id' => $category->id,
                    'sub_category_id' => $subCategory->id,
                    'supplier_id' => $supplier?->id,
                    'item_type' => $row['jenis_barang'] ?? 'Blank Key',
                    'status' => $row['status'] ?? 'Aktif',
                    'initial_stock' => (int) ($row['stok_awal'] ?? 0),
                    'unit_price' => (float) ($row['harga_per_unit'] ?? 0),
                    'min_stock' => (int) ($row['stok_minimum'] ?? 5),
                    'description' => $row['deskripsi'] ?? null,
                ]
            );

            $this->inventoryService->syncFromItem($item);
        }
    }
}
