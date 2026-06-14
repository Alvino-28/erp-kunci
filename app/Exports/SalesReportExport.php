<?php

namespace App\Exports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class SalesReportExport implements FromCollection, WithHeadings, WithColumnFormatting
{
    public function __construct(protected array $filters = []) {}

    public function headings(): array
    {
        return ['No', 'Invoice', 'Tanggal', 'Customer', 'Qty', 'Total', 'User'];
    }

    public function collection()
    {
        $query = Sale::with(['user', 'details'])->latest();

        if ($this->filters['date_from'] ?? false) {
            $query->whereDate('sale_date', '>=', $this->filters['date_from']);
        }

        if ($this->filters['date_to'] ?? false) {
            $query->whereDate('sale_date', '<=', $this->filters['date_to']);
        }

        if ($this->filters['item_id'] ?? false) {
            $query->whereHas('details', function ($query) {
                $query->where('item_id', $this->filters['item_id']);
            });
        }

        $sales = $query->get()->values();

        $rows = $sales->map(fn($sale, $index) => [
            $index + 1,
            $sale->invoice_number,
            optional($sale->sale_date)->format('Y-m-d'),
            $sale->customer_name,
            $sale->details->sum('quantity'),
            $sale->total_amount,
            $sale->user?->name,
        ]);

        // Tambahkan baris total transaksi
        $totalQty = $sales->sum(fn($sale) => $sale->details->sum('quantity'));
        $totalAmount = $sales->sum('total_amount');

        $rows->push([
            '',          // No
            'TOTAL',     // Invoice
            '',          // Tanggal
            '',          // Customer
            $totalQty,   // Total Qty
            $totalAmount, // Total transaksi
            '',          // User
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
