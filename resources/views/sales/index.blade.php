@php($title = 'Penjualan')
@php($subtitle = 'Kelola transaksi penjualan dengan tampilan daftar yang lebih rapi dan mudah dipindai.')
@extends('layouts.app')

@section('content')
<section class="toolbar-card">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h3 class="section-title">Filter penjualan</h3>
            <p class="section-description">Saring data berdasarkan rentang tanggal untuk memudahkan monitoring transaksi.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('sales.create') }}" class="btn-primary">Input Penjualan</a>
        </div>
    </div>

    <form method="GET" class="mt-6 grid gap-3 md:grid-cols-2 xl:grid-cols-4">
        <input type="date" name="date_from" class="input" value="{{ request('date_from') }}">
        <input type="date" name="date_to" class="input" value="{{ request('date_to') }}">
        <button class="btn-secondary">Terapkan Filter</button>
        <a href="{{ route('sales.index') }}" class="btn-secondary text-center">Reset</a>
    </form>
</section>

<section class="table-wrap">
    <div class="section-header">
        <div>
            <h3 class="section-title">Daftar penjualan</h3>
            <p class="section-description">Invoice, pelanggan, dan total transaksi dibuat lebih readable untuk aktivitas harian.</p>
        </div>
        <span class="badge badge-neutral">{{ $sales->count() }} transaksi tampil</span>
    </div>

    <div class="table-scroll">
        <table class="table">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th class="w-44">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                    <tr>
                        <td>
                            <p class="table-cell-title">{{ $sale->invoice_number }}</p>
                        </td>
                        <td>{{ $sale->sale_date?->format('d/m/Y') }}</td>
                        <td>{{ $sale->customer_name ?? '-' }}</td>
                        <td class="font-semibold text-slate-900">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                        <td>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('sales.show', $sale) }}" class="btn-secondary px-3 py-2">Detail</a>
                                <a href="{{ route('sales.print', $sale) }}" class="btn-primary px-3 py-2">Cetak Nota</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="table-empty">Belum ada penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<div class="mt-4">
    {{ $sales->links() }}
</div>
@endsection
