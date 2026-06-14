<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Supplier;
use App\Models\User;
use App\Services\InventoryService;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $supplier = Supplier::first();
        $items = Item::with('inventory')->take(4)->get();
        $inventoryService = app(InventoryService::class);

        $purchase = Purchase::create([
            'purchase_number' => 'PUR-DEMO-001',
            'purchase_date' => now()->subDay()->toDateString(),
            'supplier_id' => $supplier->id,
            'total_amount' => 0,
            'user_id' => $user->id,
            'notes' => 'Seed pembelian demo',
        ]);

        $purchaseTotal = 0;
        foreach ($items as $item) {
            $qty = rand(3, 10);
            $subtotal = $qty * $item->unit_price;
            PurchaseDetail::create([
                'purchase_id' => $purchase->id,
                'item_id' => $item->id,
                'quantity' => $qty,
                'purchase_price' => $item->unit_price,
                'subtotal' => $subtotal,
            ]);
            $purchaseTotal += $subtotal;
        }
        $purchase->update(['total_amount' => $purchaseTotal]);
        $purchase->load('details.item');
        $inventoryService->applyPurchase($purchase, $user);

        $sale = Sale::create([
            'invoice_number' => 'SAL-DEMO-001',
            'sale_date' => now()->toDateString(),
            'customer_name' => 'Customer Demo',
            'total_amount' => 0,
            'user_id' => $user->id,
            'notes' => 'Seed penjualan demo',
        ]);

        $saleTotal = 0;
        foreach ($items as $item) {
            $qty = rand(1, 2);
            $subtotal = $qty * $item->unit_price;
            SaleDetail::create([
                'sale_id' => $sale->id,
                'item_id' => $item->id,
                'quantity' => $qty,
                'price' => $item->unit_price,
                'subtotal' => $subtotal,
            ]);
            $saleTotal += $subtotal;
        }
        $sale->update(['total_amount' => $saleTotal]);
        $sale->load('details.item');
        $inventoryService->applySale($sale, $user);
    }
}
