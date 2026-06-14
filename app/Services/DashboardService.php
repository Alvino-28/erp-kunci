<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\Item;
use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Support\Carbon;

class DashboardService
{
    public function getSummary(): array
    {
        $today = Carbon::today();

        return [
            'totalItems' => Item::count(),
            'totalStock' => Inventory::sum('current_stock'),
            'todaySales' => Sale::whereDate('sale_date', $today)->sum('total_amount'),
            'todayPurchases' => Purchase::whereDate('purchase_date', $today)->sum('total_amount'),
            'lowStocks' => Inventory::with('item')->whereColumn('current_stock', '<=', 'minimum_stock')->latest()->take(8)->get(),
            'latestSales' => Sale::latest()->take(5)->get(),
            'latestPurchases' => Purchase::latest()->take(5)->get(),
            'salesChart' => $this->salesChart(),
            'purchaseChart' => $this->purchaseChart(),
        ];
    }

    protected function salesChart(): array
    {
        $labels = [];
        $values = [];

        foreach (range(6, 0) as $i) {
            $date = now()->subDays($i);
            $labels[] = $date->format('d M');
            $values[] = (float) Sale::whereDate('sale_date', $date)->sum('total_amount');
        }

        return compact('labels', 'values');
    }

    protected function purchaseChart(): array
    {
        $labels = [];
        $values = [];

        foreach (range(6, 0) as $i) {
            $date = now()->subDays($i);
            $labels[] = $date->format('d M');
            $values[] = (float) Purchase::whereDate('purchase_date', $date)->sum('total_amount');
        }

        return compact('labels', 'values');
    }
}
