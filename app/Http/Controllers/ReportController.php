<?php

namespace App\Http\Controllers;

use App\Exports\InventoryReportExport;
use App\Exports\PurchasesReportExport;
use App\Exports\SalesReportExport;
use App\Http\Requests\ReportImportRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use App\Services\InventoryService;
use App\Services\PdfImportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ReportController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected PdfImportService $pdfImportService
    ) {}

    public function index(): View
    {
        return view('reports.index');
    }

    public function stock(Request $request): View
    {
        $inventoryQuery = $this->stockReportQuery($request);

        $inventorySummaryRows = (clone $inventoryQuery)->get();

        $inventorySummary = [
            'total_items' => $inventorySummaryRows->count(),
            'total_opening' => $inventorySummaryRows->sum(
                fn($item) => (int) ($item->inventory?->opening_stock ?? 0)
            ),
            'total_received' => $inventorySummaryRows->sum(
                fn($item) => (int) ($item->inventory?->received_qty ?? 0)
            ),
            'total_duplicate' => $inventorySummaryRows->sum(
                fn($item) => (int) ($item->inventory?->duplicate_qty ?? 0)
            ),
            'total_current' => $inventorySummaryRows->sum(
                fn($item) => (int) ($item->inventory?->current_stock ?? 0)
            ),
        ];

        return view('reports.stock', [
            'inventoryRows' => $inventoryQuery
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'inventorySummary' => $inventorySummary,
            'categories' => Category::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
            'items' => Item::orderBy('name')->get(),
        ]);
    }

    public function sales(Request $request): View
    {
        $salesQuery = $this->salesReportQuery($request);

        $salesSummaryRows = (clone $salesQuery)->get();

        $salesSummary = [
            'total_transactions' => $salesSummaryRows->count(),
            'total_qty' => $salesSummaryRows->sum(
                fn($sale) => $sale->details->sum('quantity')
            ),
            'total_amount' => $salesSummaryRows->sum(
                fn($sale) => (int) ($sale->total_amount ?? 0)
            ),
        ];

        return view('reports.sales', [
            'salesRows' => $salesQuery
                ->paginate(10)
                ->withQueryString(),
            'salesSummary' => $salesSummary,
            'items' => Item::orderBy('name')->get(),
        ]);
    }

    public function purchases(Request $request): View
    {
        $purchasesQuery = $this->purchasesReportQuery($request);

        $purchaseSummaryRows = (clone $purchasesQuery)->get();

        $purchaseSummary = [
            'total_transactions' => $purchaseSummaryRows->count(),
            'total_qty' => $purchaseSummaryRows->sum(
                fn($purchase) => $purchase->details->sum('quantity')
            ),
            'total_amount' => $purchaseSummaryRows->sum(
                fn($purchase) => (int) ($purchase->total_amount ?? 0)
            ),
        ];

        return view('reports.purchases', [
            'purchaseRows' => $purchasesQuery
                ->paginate(10)
                ->withQueryString(),
            'purchaseSummary' => $purchaseSummary,
            'suppliers' => Supplier::orderBy('name')->get(),
            'items' => Item::orderBy('name')->get(),
        ]);
    }

    public function exportExcel(Request $request, string $type)
    {
        $filters = $request->query();

        return match ($type) {
            'stocks' => Excel::download(
                new InventoryReportExport($filters),
                'laporan-stok.xlsx'
            ),
            'sales' => Excel::download(
                new SalesReportExport($filters),
                'laporan-penjualan.xlsx'
            ),
            'purchases' => Excel::download(
                new PurchasesReportExport($filters),
                'laporan-pembelian.xlsx'
            ),
            default => abort(404),
        };
    }

    public function exportPdf(Request $request, string $type)
    {
        if ($type === 'stocks') {
            $items = $this->stockReportQuery($request)
                ->latest()
                ->get();

            return Pdf::loadView('reports.pdf', compact('items'))
                ->setPaper('a4', 'landscape')
                ->download('inventory-report.pdf');
        }

        if ($type === 'sales') {
            $sales = $this->salesReportQuery($request)->get();

            return Pdf::loadView('reports.pdf-sales', compact('sales'))
                ->setPaper('a4', 'landscape')
                ->download('sales-report.pdf');
        }

        if ($type === 'purchases') {
            $purchases = $this->purchasesReportQuery($request)->get();

            return Pdf::loadView('reports.pdf-purchases', compact('purchases'))
                ->setPaper('a4', 'landscape')
                ->download('purchases-report.pdf');
        }

        abort(404);
    }

    private function stockReportQuery(Request $request)
    {
        $query = Item::with(['category', 'subCategory', 'supplier', 'inventory']);

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->integer('supplier_id'));
        }

        if ($request->filled('item_id')) {
            $query->where('id', $request->integer('item_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        return $query;
    }

    private function salesReportQuery(Request $request)
    {
        $query = Sale::with(['user', 'details'])->latest();

        if ($request->filled('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date('date_to'));
        }

        if ($request->filled('item_id')) {
            $itemId = $request->integer('item_id');

            $query->whereHas('details', function ($detailQuery) use ($itemId) {
                $detailQuery->where('item_id', $itemId);
            });
        }

        return $query;
    }

    private function purchasesReportQuery(Request $request)
    {
        $query = Purchase::with(['supplier', 'details'])->latest();

        if ($request->filled('date_from')) {
            $query->whereDate('purchase_date', '>=', $request->date('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('purchase_date', '<=', $request->date('date_to'));
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->integer('supplier_id'));
        }

        if ($request->filled('item_id')) {
            $itemId = $request->integer('item_id');

            $query->whereHas('details', function ($detailQuery) use ($itemId) {
                $detailQuery->where('item_id', $itemId);
            });
        }

        return $query;
    }

    // Tempelkan method previewImport() dan confirmImport() lama Anda di bawah sini jika masih dipakai.
}
