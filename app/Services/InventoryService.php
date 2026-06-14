<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\Item;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function ensureInventory(Item $item): Inventory
    {
        return Inventory::firstOrCreate(
            ['item_id' => $item->id],
            [
                'opening_stock' => $item->initial_stock,
                'received_qty' => 0,
                'duplicate_qty' => 0,
                'current_stock' => $item->initial_stock,
                'minimum_stock' => $item->min_stock,
            ]
        );
    }

    public function syncFromItem(Item $item): void
    {
        $inventory = $this->ensureInventory($item);
        $inventory->update([
            'opening_stock' => $item->initial_stock,
            'minimum_stock' => $item->min_stock,
            'current_stock' => $inventory->current_stock === 0 ? $item->initial_stock : $inventory->current_stock,
        ]);
    }

    public function applyPurchase(Purchase $purchase, User $user): void
    {
        DB::transaction(function () use ($purchase, $user) {
            foreach ($purchase->details as $detail) {
                $inventory = $this->ensureInventory($detail->item);
                $before = $inventory->current_stock;

                $inventory->update([
                    'received_qty' => $inventory->received_qty + $detail->quantity,
                    'current_stock' => $inventory->current_stock + $detail->quantity,
                ]);

                StockMovement::create([
                    'item_id' => $detail->item_id,
                    'reference_type' => Purchase::class,
                    'reference_id' => $purchase->id,
                    'movement_type' => 'in',
                    'quantity' => $detail->quantity,
                    'before_stock' => $before,
                    'after_stock' => $before + $detail->quantity,
                    'movement_date' => now(),
                    'note' => 'Stok masuk dari pembelian '.$purchase->purchase_number,
                    'user_id' => $user->id,
                ]);
            }
        });
    }

    public function applySale(Sale $sale, User $user): void
    {
        DB::transaction(function () use ($sale, $user) {
            foreach ($sale->details as $detail) {
                $inventory = $this->ensureInventory($detail->item);
                if ($inventory->current_stock < $detail->quantity) {
                    throw new \RuntimeException("Stok item {$detail->item->name} tidak mencukupi.");
                }

                $before = $inventory->current_stock;

                $inventory->update([
                    'duplicate_qty' => $inventory->duplicate_qty + $detail->quantity,
                    'current_stock' => $inventory->current_stock - $detail->quantity,
                ]);

                StockMovement::create([
                    'item_id' => $detail->item_id,
                    'reference_type' => Sale::class,
                    'reference_id' => $sale->id,
                    'movement_type' => 'out',
                    'quantity' => $detail->quantity,
                    'before_stock' => $before,
                    'after_stock' => $before - $detail->quantity,
                    'movement_date' => now(),
                    'note' => 'Stok keluar dari penjualan '.$sale->invoice_number,
                    'user_id' => $user->id,
                ]);
            }
        });
    }

    public function adjust(Item $item, int $newStock, ?string $note, User $user): void
    {
        DB::transaction(function () use ($item, $newStock, $note, $user) {
            $inventory = $this->ensureInventory($item);
            $before = $inventory->current_stock;
            $diff = $newStock - $before;

            $inventory->update([
                'current_stock' => $newStock,
                'last_adjusted_at' => now(),
                'notes' => $note,
            ]);

            StockMovement::create([
                'item_id' => $item->id,
                'reference_type' => 'manual-adjustment',
                'reference_id' => null,
                'movement_type' => 'adjustment',
                'quantity' => abs($diff),
                'before_stock' => $before,
                'after_stock' => $newStock,
                'movement_date' => now(),
                'note' => $note ?: 'Penyesuaian stok manual',
                'user_id' => $user->id,
            ]);
        });
    }
}
