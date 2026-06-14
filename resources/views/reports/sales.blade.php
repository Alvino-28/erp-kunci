@php($title = 'Laporan Penjualan')
@php($subtitle = 'Pantau transaksi penjualan pada halaman terpisah agar lebih fokus dan mudah dibaca.')
@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <section class="toolbar-card">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h3 class="section-title">Filter laporan penjualan</h3>
                <p class="section-description">Pilih periode dan item untuk mempersempit data penjualan yang ditampilkan.</p>
            </div>

            <div class="page-actions">
                <a href="{{ route('reports.index') }}" class="btn-secondary">Kembali ke Reports</a>
            </div>
        </div>

        <form method="GET" action="{{ route('reports.sales') }}" class="mt-6 grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            <input type="date" name="date_from" class="input" value="{{ request('date_from') }}">
            <input type="date" name="date_to" class="input" value="{{ request('date_to') }}">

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
            <a href="{{ route('reports.export.excel', array_merge(['type' => 'sales'], request()->query())) }}" class="btn-primary w-full">
                Export Excel Penjualan
            </a>
            <a href="{{ route('reports.export.pdf', array_merge(['type' => 'sales'], request()->query())) }}" class="btn-secondary w-full">
                Export PDF Penjualan
            </a>
        </div>
    </section>

    <section class="table-wrap">
        <div class="section-header">
            <div>
                <h3 class="section-title">Laporan penjualan</h3>
                <p class="section-description">Ringkasan invoice, tanggal, jumlah item, dan nilai penjualan.</p>
            </div>
            <span class="badge badge-info">
                {{ number_format($salesSummary['total_transactions'] ?? 0, 0, ',', '.') }} transaksi
            </span>
        </div>

        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salesRows as $row)
                    <tr>
                        <td>
                            <p class="table-cell-title">{{ $row->invoice_number }}</p>
                        </td>
                        <td>{{ $row->sale_date?->format('d/m/Y') }}</td>
                        <td>{{ number_format($row->details->sum('quantity'), 0, ',', '.') }}</td>
                        <td class="font-semibold text-slate-900">
                            Rp {{ number_format($row->total_amount ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="table-empty">Belum ada data penjualan.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2">Total Halaman Ini</td>
                        <td>
                            {{ number_format(
                                (method_exists($salesRows, 'getCollection') ? $salesRows->getCollection() : collect($salesRows))
                                    ->sum(function ($row) {
                                        return $row->details->sum('quantity');
                                    }),
                                0, ',', '.'
                            ) }}
                        </td>
                        <td>
                            Rp {{ number_format(
                                (method_exists($salesRows, 'getCollection') ? $salesRows->getCollection() : collect($salesRows))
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
            {{ $salesRows->links() }}
        </div>
    </section>
</div>
@endsection