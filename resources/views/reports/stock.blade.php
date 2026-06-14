@php($title = 'Laporan Stok')
@php($subtitle = 'Pantau posisi stok item secara terpisah dengan filter supplier, kategori, dan item.')
@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <section class="toolbar-card">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h3 class="section-title">Filter laporan stok</h3>
                <p class="section-description">Pilih supplier, kategori, atau item untuk mempersempit data stok yang ditampilkan.</p>
            </div>

            <div class="page-actions">
                <a href="{{ route('reports.index') }}" class="btn-secondary">Kembali ke Reports</a>
            </div>
        </div>

        <form method="GET" action="{{ route('reports.stock') }}" class="mt-6 grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            <select name="supplier_id" class="select">
                <option value="">Semua supplier</option>
                @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected(request('supplier_id')==$supplier->id)>
                    {{ $supplier->name }}
                </option>
                @endforeach
            </select>

            <select name="category_id" class="select">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id')==$category->id)>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>

            <select name="item_id" class="select">
                <option value="">Semua item</option>
                @foreach($items as $item)
                <option value="{{ $item->id }}" @selected(request('item_id')==$item->id)>
                    {{ $item->name }}
                </option>
                @endforeach
            </select>

            <button type="submit" class="btn-secondary">Filter Laporan</button>
        </form>

        <div class="mt-6 grid gap-3 md:grid-cols-2">
            <a href="{{ route('reports.export.excel', array_merge(['type' => 'stocks'], request()->query())) }}" class="btn-primary w-full">
                Export Excel Stok
            </a>
            <a href="{{ route('reports.export.pdf', array_merge(['type' => 'stocks'], request()->query())) }}" class="btn-secondary w-full">
                Export PDF Stok
            </a>
        </div>
    </section>

    <section class="table-wrap">
        <div class="section-header">
            <div>
                <h3 class="section-title">Laporan stok</h3>
                <p class="section-description">Ringkasan posisi stok awal dan stok akhir setiap item.</p>
            </div>
            <span class="badge badge-neutral">
                {{ number_format($inventorySummary['total_items'] ?? 0, 0, ',', '.') }} item
            </span>
        </div>

        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Item</th>
                        <th>Nama</th>
                        <th>Supplier</th>
                        <th>Qty / Stok Awal</th>
                        <th>Qty / Stok Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inventoryRows as $row)
                    <tr>
                        <td>{{ $row->item_code }}</td>
                        <td>
                            <p class="table-cell-title">{{ $row->name }}</p>
                        </td>
                        <td>{{ $row->supplier?->name ?? '-' }}</td>
                        <td>{{ number_format($row->inventory?->opening_stock ?? 0, 0, ',', '.') }}</td>
                        <td>{{ number_format($row->inventory?->current_stock ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="table-empty">Belum ada data stok.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Total Halaman Ini</td>
                        <td>
                            {{ number_format(
                                (method_exists($inventoryRows, 'getCollection') ? $inventoryRows->getCollection() : collect($inventoryRows))
                                    ->sum(function ($row) {
                                        return (int) ($row->inventory?->opening_stock ?? 0);
                                    }),
                                0, ',', '.'
                            ) }}
                        </td>
                        <td>
                            {{ number_format(
                                (method_exists($inventoryRows, 'getCollection') ? $inventoryRows->getCollection() : collect($inventoryRows))
                                    ->sum(function ($row) {
                                        return (int) ($row->inventory?->current_stock ?? 0);
                                    }),
                                0, ',', '.'
                            ) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-4">
            {{ $inventoryRows->links() }}
        </div>
    </section>
</div>
@endsection