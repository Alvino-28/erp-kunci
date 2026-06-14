<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleRequest;
use App\Models\Item;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Services\InventoryService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function __construct(protected InventoryService $inventoryService)
    {
    }

    public function index(Request $request): View
    {
        $query = Sale::with('user')->latest();

        if ($request->filled('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date('date_to'));
        }

        return view('sales.index', [
            'sales' => $query->paginate(10)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('sales.create', [
            'items' => Item::with('inventory')->orderBy('name')->get(),
        ]);
    }

    public function store(SaleRequest $request): RedirectResponse
    {
        $sale = DB::transaction(function () use ($request) {
            $sale = Sale::create([
                'invoice_number' => 'SAL-'.now()->format('YmdHis'),
                'sale_date' => $request->date('sale_date'),
                'customer_name' => $request->string('customer_name')->toString() ?: null,
                'notes' => $request->string('notes')->toString() ?: null,
                'total_amount' => 0,
                'user_id' => $request->user()->id,
            ]);

            $total = 0;

            foreach ($request->validated('items') as $row) {
                $subtotal = $row['quantity'] * $row['price'];
                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'item_id' => $row['item_id'],
                    'quantity' => $row['quantity'],
                    'price' => $row['price'],
                    'subtotal' => $subtotal,
                ]);
                $total += $subtotal;
            }

            $sale->update(['total_amount' => $total]);
            $sale->load('details.item');
            $this->inventoryService->applySale($sale, $request->user());

            return $sale;
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Penjualan berhasil disimpan.');
    }

    public function show(Sale $sale): View
    {
        $sale->load('details.item', 'user');

        return view('sales.show', compact('sale'));
    }

    public function print(Sale $sale)
    {
        $sale->load('details.item', 'user');

        return Pdf::loadView('sales.print', compact('sale'))
            ->setPaper('a5', 'portrait')
            ->download($sale->invoice_number.'.pdf');
    }
}
