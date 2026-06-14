<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseRequest;
use App\Models\Item;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Supplier;
use App\Services\InventoryService;
use App\Services\PdfImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected PdfImportService $pdfImportService
    ) {}

    public function index(Request $request): View
    {
        $query = Purchase::with(['supplier', 'user'])->latest();

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->integer('supplier_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('purchase_date', '>=', $request->date('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('purchase_date', '<=', $request->date('date_to'));
        }

        return view('purchases.index', [
            'purchases' => $query->paginate(10)->withQueryString(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('purchases.create', [
            'items' => Item::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function store(PurchaseRequest $request): RedirectResponse
    {
        $attachmentPath = null;
        $attachmentText = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('archives', 'public');
            $fullPath = Storage::disk('public')->path($attachmentPath);
            $parsed = $this->pdfImportService->extractBasicData($fullPath);
            $attachmentText = $parsed['text'] ?? null;
        }

        $purchase = DB::transaction(function () use ($request, $attachmentPath, $attachmentText) {
            $purchase = Purchase::create([
                'purchase_number' => 'PUR-' . now()->format('YmdHis'),
                'purchase_date' => $request->date('purchase_date'),
                'supplier_id' => $request->integer('supplier_id'),
                'notes' => $request->string('notes')->toString() ?: null,
                'attachment_path' => $attachmentPath,
                'attachment_text' => $attachmentText,
                'total_amount' => 0,
                'user_id' => $request->user()->id,
            ]);

            $total = 0;

            foreach ($request->validated('items') as $row) {
                $subtotal = $row['quantity'] * $row['purchase_price'];

                Item::where('id', $row['item_id'])->update([
                    'purchase_price' => $row['purchase_price'],
                ]);

                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'item_id' => $row['item_id'],
                    'quantity' => $row['quantity'],
                    'purchase_price' => $row['purchase_price'],
                    'subtotal' => $subtotal,
                ]);
                $total += $subtotal;
            }

            $purchase->update(['total_amount' => $total]);
            $purchase->load('details.item');
            $this->inventoryService->applyPurchase($purchase, $request->user());

            return $purchase;
        });

        return redirect()->route('purchases.show', $purchase)->with('success', 'Pembelian berhasil disimpan.');
    }

    public function show(Purchase $purchase): View
    {
        $purchase->load(['details.item', 'supplier', 'user']);

        return view('purchases.show', compact('purchase'));
    }
}
