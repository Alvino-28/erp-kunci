@php($title = 'Laporan Pembelian')
@php($subtitle = 'Pantau transaksi pembelian pada halaman terpisah agar lebih rapi dan mudah ditinjau.')
@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <section class="toolbar-card">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h3 class="section-title">Filter laporan pembelian</h3>
                <p class="section-description">Pilih periode, supplier, atau item untuk mempersempit data pembelian yang ditampilkan.</p>
            </div>

            <div class="page-actions">
                <a href="{{ route('reports.index') }}" class="btn-secondary">Kembali ke Reports</a>
            </div>
        </div>

        <form method="GET" action="{{ route('reports.purchases') }}" class="mt-6 grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            <input type="date" name="date_from" class="input" value="{{ request('date_from') }}">
            <input type="date" name="date_to" class="input" value="{{ request('date_to') }}">

            <select name="supplier_id" class="select">
                <option value="">Semua supplier</option>
                @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected(request('supplier_id')==$supplier->id)>
                    {{ $supplier->name }}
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
            <a href="{{ route('reports.export.excel', array_merge(['type' => 'purchases'], request()->query())) }}" class="btn-primary w-full">
                Export Excel Pembelian
            </a>
            <a href="{{ route('reports.export.pdf', array_merge(['type' => 'purchases'], request()->query())) }}" class="btn-secondary w-full">
                Export PDF Pembelian
            </a>
        </div>
    </section>

    <section class="table-wrap">
        <div class="section-header">
            <div>
                <h3 class="section-title">Laporan pembelian</h3>
                <p class="section-description">Ringkasan nomor pembelian, tanggal, jumlah item, dan total pembelian.</p>
            </div>
            <span class="badge badge-success">
                {{ number_format($purchaseSummary['total_transactions'] ?? 0, 0, ',', '.') }} transaksi
            </span>
        </div>

        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>No Pembelian</th>
                        <th>Tanggal</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchaseRows as $row)
                    <tr>
                        <td>
                            <p class="table-cell-title">{{ $row->purchase_number }}</p>
                        </td>
                        <td>{{ $row->purchase_date?->format('d/m/Y') }}</td>
                        <td>{{ number_format($row->details->sum('quantity'), 0, ',', '.') }}</td>
                        <td class="font-semibold text-slate-900">
                            Rp {{ number_format($row->total_amount ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="table-empty">Belum ada data pembelian.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2">Total Halaman Ini</td>
                        <td>
                            {{ number_format(
                                (method_exists($purchaseRows, 'getCollection') ? $purchaseRows->getCollection() : collect($purchaseRows))
                                    ->sum(function ($row) {
                                        return $row->details->sum('quantity');
                                    }),
                                0, ',', '.'
                            ) }}
                        </td>
                        <td>
                            Rp {{ number_format(
                                (method_exists($purchaseRows, 'getCollection') ? $purchaseRows->getCollection() : collect($purchaseRows))
                                    ->sum(function ($row) {
                                        return (int) ($row->total_amount ?? 0);
                                    }),
                                0, ',', '.'
                            ) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-4">
            {{ $purchaseRows->links() }}
        </div>
    </section>
</div>
@endsection