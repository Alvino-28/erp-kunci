<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\SubCategory;
use App\Models\Supplier;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    public function __construct(protected InventoryService $inventoryService)
    {
    }

    public function index(Request $request): View
    {
        $query = Item::with(['category', 'subCategory', 'supplier', 'inventory'])->latest();

        if ($search = $request->string('search')->toString()) {
            $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('item_code', 'like', "%{$search}%"));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->integer('supplier_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return view('items.index', [
            'items' => $query->paginate(10)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'suppliers' => Supplier::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('items.create', $this->formData());
    }

    public function store(ItemRequest $request): RedirectResponse
    {
        $item = Item::create($request->validated());
        $this->inventoryService->syncFromItem($item);

        return redirect()->route('items.index')->with('success', 'Item berhasil ditambahkan.');
    }

    public function edit(Item $item): View
    {
        return view('items.edit', [
            'item' => $item,
            ...$this->formData(),
        ]);
    }

    public function update(ItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());
        $this->inventoryService->syncFromItem($item);

        return redirect()->route('items.index')->with('success', 'Item berhasil diperbarui.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $usedInPurchase = DB::table('purchase_details')
            ->where('item_id', $item->id)
            ->exists();

        $usedInSale = DB::table('sale_details')
            ->where('item_id', $item->id)
            ->exists();

        $usedInStockMovement = DB::table('stock_movements')
            ->where('item_id', $item->id)
            ->exists();

        if ($usedInPurchase || $usedInSale || $usedInStockMovement) {
            $item->update([
                'status' => 'Nonaktif',
            ]);

            return redirect()
                ->route('items.index')
                ->with('warning', 'Item tidak bisa dihapus karena sudah digunakan dalam transaksi. Item berhasil dinonaktifkan.');
        }

        DB::table('inventories')->where('item_id', $item->id)->delete();

        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', 'Item berhasil dihapus.');
    }

    protected function formData(): array
{
    return [
        'categories' => Category::where('is_active', true)->orderBy('name')->get(),
        'subCategories' => SubCategory::with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(),
        'suppliers' => Supplier::orderBy('name')->get(),
    ];
}
}
