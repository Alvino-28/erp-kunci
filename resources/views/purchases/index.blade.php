@php($title = 'Pembelian')
@php($subtitle = 'Kelola transaksi pembelian dengan daftar yang lebih rapi, fokus, dan mudah dibaca.')
@extends('layouts.app')

@section('content')
<section class="toolbar-card">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h3 class="section-title">Filter pembelian</h3>
            <p class="section-description">Saring berdasarkan supplier dan rentang tanggal agar pencarian transaksi lebih cepat.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('purchases.create') }}" class="btn-primary">Input Pembelian</a>
        </div>
    </div>

    <form method="GET" class="mt-6 grid gap-3 md:grid-cols-2 xl:grid-cols-5">
        <select name="supplier_id" class="select">
            <option value="">Semua supplier</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected(request('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
            @endforeach
        </select>

        <input type="date" name="date_from" class="input" value="{{ request('date_from') }}">
        <input type="date" name="date_to" class="input" value="{{ request('date_to') }}">
        <button class="btn-secondary">Terapkan Filter</button>
        <a href="{{ route('purchases.index') }}" class="btn-secondary text-center">Reset</a>
    </form>
</section>

<section class="table-wrap">
    <div class="section-header">
        <div>
            <h3 class="section-title">Daftar pembelian</h3>
            <p class="section-description">Nomor pembelian, supplier, dan total transaksi ditampilkan lebih jelas.</p>
        </div>
        <span class="badge badge-neutral">{{ $purchases->count() }} transaksi tampil</span>
    </div>

    <div class="table-scroll">
        <table class="table">
            <thead>
                <tr>
                    <th>No Pembelian</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>Total</th>
                    <th class="w-36">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchases as $purchase)
                    <tr>
                        <td>
                            <p class="table-cell-title">{{ $purchase->purchase_number }}</p>
                        </td>
                        <td>{{ $purchase->purchase_date?->format('d/m/Y') }}</td>
                        <td>{{ $purchase->supplier?->name }}</td>
                        <td class="font-semibold text-slate-900">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('purchases.show', $purchase) }}" class="btn-secondary px-3 py-2">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="table-empty">Belum ada pembelian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<div class="mt-4">
    {{ $purchases->links() }}
</div>
@endsection
