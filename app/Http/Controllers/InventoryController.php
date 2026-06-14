<?php

namespace App\Http\Controllers;

use App\Http\Requests\InventoryAdjustmentRequest;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\SubCategory;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function index(Request $request): View
    {
        $inventoryQuery = Inventory::query()
            ->with('item.category', 'item.subCategory');

        $inventoryQuery->whereHas('item', function ($query) use ($request) {
            if ($request->filled('search')) {
                $query->where('name', 'like', '%' . $request->string('search')->toString() . '%');
            }

            if ($request->filled('category_id')) {
                $query->where('category_id', $request->integer('category_id'));
            }

            if ($request->filled('sub_category_id')) {
                $query->where('sub_category_id', $request->integer('sub_category_id'));
            }
        });

        if ($request->filled('low_stock')) {
            $inventoryQuery->whereColumn('current_stock', '<=', 'minimum_stock');
        }

        $statsBaseQuery = clone $inventoryQuery;

        $stats = [
            'total_items' => (clone $statsBaseQuery)->count(),
            'low_stock_count' => (clone $statsBaseQuery)
                ->whereColumn('current_stock', '<=', 'minimum_stock')
                ->count(),
            'total_opening' => (clone $statsBaseQuery)->sum('opening_stock'),
            'total_received' => (clone $statsBaseQuery)->sum('received_qty'),
            'total_duplicate' => (clone $statsBaseQuery)->sum('duplicate_qty'),
            'total_current' => (clone $statsBaseQuery)->sum('current_stock'),
        ];

        $inventories = $inventoryQuery
            ->latest()
            ->paginate(5, ['*'], 'inventory_page')
            ->withQueryString();

        $movements = StockMovement::with(['item', 'user'])
            ->latest('movement_date')
            ->paginate(10, ['*'], 'movement_page')
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        $subCategories = SubCategory::query()
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->integer('category_id'));
            })
            ->orderBy('name')
            ->get();

        return view('inventory.index', [
            'inventories' => $inventories,
            'movements' => $movements,
            'items' => Item::orderBy('name')->get(),
            'categories' => $categories,
            'subCategories' => $subCategories,
            'stats' => $stats,
        ]);
    }

    public function adjust(InventoryAdjustmentRequest $request): RedirectResponse
    {
        $item = Item::findOrFail($request->integer('item_id'));

        $this->inventoryService->adjust(
            $item,
            $request->integer('new_stock'),
            $request->string('note')->toString() ?: null,
            $request->user()
        );

        return redirect()->route('inventory.index')->with('success', 'Stok berhasil disesuaikan.');
    }
}
