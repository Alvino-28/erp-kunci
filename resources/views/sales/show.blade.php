@php($title = 'Detail Penjualan')
@php($subtitle = 'Lihat rincian item terjual, customer, dan total transaksi secara lebih terstruktur.')
@extends('layouts.app')

@section('content')
<div class="grid gap-6 xl:grid-cols-[minmax(0,1fr),320px]">
    <section class="table-wrap">
        <div class="section-header">
            <div>
                <h3 class="section-title">{{ $sale->invoice_number }}</h3>
                <p class="section-description">Tanggal {{ $sale->sale_date?->format('d/m/Y') }} • Customer: {{ $sale->customer_name ?? '-' }}</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('sales.print', $sale) }}" class="btn-primary">Cetak Nota</a>
            </div>
        </div>

        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->details as $detail)
                        <tr>
                            <td>
                                <p class="table-cell-title">{{ $detail->item?->name }}</p>
                            </td>
                            <td>{{ number_format($detail->quantity, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                            <td class="font-semibold text-slate-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-right">Total</th>
                        <th>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <aside class="card p-6">
        <h3 class="section-title">Ringkasan transaksi</h3>
        <p class="section-description">Informasi utama transaksi penjualan.</p>

        <div class="mt-5 space-y-4">
            <div class="list-tile">
                <div>
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Invoice</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $sale->invoice_number }}</p>
                </div>
            </div>

            <div class="list-tile">
                <div>
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Tanggal</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $sale->sale_date?->format('d/m/Y') }}</p>
                </div>
            </div>

            <div class="list-tile">
                <div>
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Customer</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $sale->customer_name ?? '-' }}</p>
                </div>
            </div>

            <div class="list-tile">
                <div>
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Total</p>
                    <p class="mt-2 text-xl font-semibold text-slate-900">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        @if(!empty($sale->notes))
            <div class="mt-5 rounded-[22px] border border-slate-200 bg-slate-50/80 p-4">
                <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Catatan</p>
                <p class="mt-2 text-sm leading-7 text-slate-600">{{ $sale->notes }}</p>
            </div>
        @endif
    </aside>
</div>
@endsection
