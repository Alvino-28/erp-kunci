<?php

namespace App\Exports;

use App\Models\Item;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class InventoryReportExport implements FromCollection, WithHeadings, WithColumnFormatting
{
    public function __construct(protected array $filters = []) {}

    public function headings(): array
    {
        return [
            'No',
            'ID Item',
            'Kategori',
            'Sub Kategori',
            'Jenis Barang',
            'Supplier',
            'Status',
            'Stok Awal',
            'Jumlah Diterima',
            'Jumlah Duplikat',
            'Stok Akhir',
            'Harga per Unit',
            'Total Harga Unit',
            'Hasil dari Perkalian Stok Awal',
            'Hasil dari Perkalian Stok Terpakai',
            'Hasil dari Perkalian Stok Akhir',
        ];
    }

    public function collection(): Collection
    {
        $query = Item::with(['category', 'subCategory', 'supplier', 'inventory']);

        if ($categoryId = $this->filters['category_id'] ?? null) {
            $query->where('category_id', $categoryId);
        }

        if ($supplierId = $this->filters['supplier_id'] ?? null) {
            $query->where('supplier_id', $supplierId);
        }

        if ($itemId = $this->filters['item_id'] ?? null) {
            $query->where('id', $itemId);
        }

        $items = $query->get();

        $rows = $items->values()->map(function ($item, $index) {
            $inventory = $item->inventory;

            $opening = (int) ($inventory->opening_stock ?? $item->initial_stock);
            $received = (int) ($inventory->received_qty ?? 0);
            $duplicate = (int) ($inventory->duplicate_qty ?? 0);
            $ending = $opening + $received - $duplicate;
            $price = (float) $item->purchase_price;

            $totalStockInitial = ($opening + $received) * $price; // <-- logika baru


            return [
                $index + 1,
                $item->item_code,
                $item->category?->name,
                $item->subCategory?->name,
                $item->item_type,
                $item->supplier?->name,
                $item->status,
                $opening,
                $received,
                $duplicate,
                $ending,
                $price,
                $price * $received,
                $totalStockInitial,
                $price * $duplicate,
                $price * $ending,
            ];
        });

        $totalOpening = $items->sum(function ($item) {
            return (int) ($item->inventory?->opening_stock ?? $item->initial_stock);
        });

        $totalReceived = $items->sum(function ($item) {
            return (int) ($item->inventory?->received_qty ?? 0);
        });

        $totalDuplicate = $items->sum(function ($item) {
            return (int) ($item->inventory?->duplicate_qty ?? 0);
        });

        $totalEnding = $items->sum(function ($item) {
            $opening = (int) ($item->inventory?->opening_stock ?? $item->initial_stock);
            $received = (int) ($item->inventory?->received_qty ?? 0);
            $duplicate = (int) ($item->inventory?->duplicate_qty ?? 0);

            return $opening + $received - $duplicate;
        });


        $totalReceivedValue = $items->sum(function ($item) {
            $price = (float) $item->purchase_price;
            $received = (int) ($item->inventory?->received_qty ?? 0);

            return $price * $received;
        });

        $totalOpeningValue = $items->sum(function ($item) {
            $price = (float) $item->purchase_price; // gunakan harga beli
            $opening = (int) ($item->inventory?->opening_stock ?? $item->initial_stock);
            $received = (int) ($item->inventory?->received_qty ?? 0);

            // logika baru: (Stok Awal + Jumlah Diterima) * Harga per Unit
            return ($opening + $received) * $price;
        });

        $totalDuplicateValue = $items->sum(function ($item) {
            $price = (float) $item->purchase_price;
            $duplicate = (int) ($item->inventory?->duplicate_qty ?? 0);

            return $price * $duplicate;
        });

        $totalEndingValue = $items->sum(function ($item) {
            $price = (float) $item->purchase_price;
            $opening = (int) ($item->inventory?->opening_stock ?? $item->initial_stock);
            $received = (int) ($item->inventory?->received_qty ?? 0);
            $duplicate = (int) ($item->inventory?->duplicate_qty ?? 0);
            $ending = $opening + $received - $duplicate;

            return $price * $ending;
        });

        $rows->push([
            '',
            'TOTAL ITEM: ' . $items->count(),
            '',
            '',
            '',
            '',
            'TOTAL',
            $totalOpening,
            $totalReceived,
            $totalDuplicate,
            $totalEnding,
            '',
            $totalReceivedValue,
            $totalOpeningValue,
            $totalDuplicateValue,
            $totalEndingValue,
        ]);

        return $rows;
    }
    public function columnFormats(): array
    {
        return [
            'H' => '#,##0', // Stok Awal
            'I' => '#,##0', // Jumlah Diterima
            'J' => '#,##0', // Jumlah Duplikat
            'K' => '#,##0', // Stok Akhir
            'L' => '#,##0', // Harga per Unit
            'M' => '#,##0', // Total Harga Unit
            'N' => '#,##0', // Nilai Stok Awal
            'O' => '#,##0', // Nilai Stok Terpakai
            'P' => '#,##0', // Nilai Stok Akhir
        ];
    }
}
