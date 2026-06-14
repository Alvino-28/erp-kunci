<?php

namespace App\Exports;

use App\Models\Purchase;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class PurchasesReportExport implements FromCollection, WithHeadings, WithColumnFormatting
{
    public function __construct(protected array $filters = []) {}

    public function headings(): array
    {
        return ['No', 'No Pembelian', 'Tanggal', 'Supplier', 'Qty', 'Total', 'User'];
    }

    public function collection()
    {
        $query = Purchase::with(['user', 'supplier', 'details'])->latest();

        if ($this->filters['date_from'] ?? false) {
            $query->whereDate('purchase_date', '>=', $this->filters['date_from']);
        }

        if ($this->filters['date_to'] ?? false) {
            $query->whereDate('purchase_date', '<=', $this->filters['date_to']);
        }

        if ($this->filters['supplier_id'] ?? false) {
            $query->where('supplier_id', $this->filters['supplier_id']);
        }

        if ($this->filters['item_id'] ?? false) {
            $query->whereHas('details', function ($query) {
                $query->where('item_id', $this->filters['item_id']);
            });
        }

        $purchases = $query->get()->values();

        $rows = $purchases->map(fn($purchase, $index) => [
            $index + 1,
            $purchase->purchase_number,
            optional($purchase->purchase_date)->format('Y-m-d'),
            $purchase->supplier?->name,
            $purchase->details->sum('quantity'),
            $purchase->total_amount,
            $purchase->user?->name,
        ]);

        // Tambahkan baris total pembelian
        $totalQty = $purchases->sum(fn($purchase) => $purchase->details->sum('quantity'));
        $totalAmount = $purchases->sum('total_amount');

        $rows->push([
            '', // No
            'TOTAL', // No Pembelian
            '', // Tanggal
            '', // Supplier
            $totalQty, // Total Qty
            $totalAmount, // Total Pembelian
            '', // User
        ]);

        return $rows;
    }

    public function columnFormats(): array
    {
        return [
            'E' => '#,##0', // Qty
            'F' => '#,##0', // Total
        ];
    }
}
