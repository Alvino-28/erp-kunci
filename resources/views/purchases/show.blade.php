@php($title = 'Detail Pembelian')
@php($subtitle = 'Lihat rincian pembelian, item diterima, dan lampiran transaksi secara lebih terstruktur.')
@extends('layouts.app')

@section('content')
<div class="grid gap-6 xl:grid-cols-[minmax(0,1fr),340px]">
    <section class="table-wrap">
        <div class="section-header">
            <div>
                <h3 class="section-title">{{ $purchase->purchase_number }}</h3>
                <p class="section-description">Tanggal {{ $purchase->purchase_date?->format('d/m/Y') }} • Supplier: {{ $purchase->supplier?->name }}</p>
            </div>
        </div>

        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Harga Beli</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchase->details as $detail)
                        <tr>
                            <td>
                                <p class="table-cell-title">{{ $detail->item?->name }}</p>
                            </td>
                            <td>{{ number_format($detail->quantity, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($detail->purchase_price, 0, ',', '.') }}</td>
                            <td class="font-semibold text-slate-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-right">Total</th>
                        <th>Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <aside class="space-y-6">
        <section class="card p-6">
            <h3 class="section-title">Ringkasan pembelian</h3>
            <p class="section-description">Informasi utama transaksi pembelian.</p>

            <div class="mt-5 space-y-4">
                <div class="list-tile">
                    <div>
                        <p class="text-xs uppercase tracking-[0.18em] text-slate-400">No Pembelian</p>
                        <p class="mt-2 font-semibold text-slate-900">{{ $purchase->purchase_number }}</p>
                    </div>
                </div>

                <div class="list-tile">
                    <div>
                        <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Tanggal</p>
                        <p class="mt-2 font-semibold text-slate-900">{{ $purchase->purchase_date?->format('d/m/Y') }}</p>
                    </div>
                </div>

                <div class="list-tile">
                    <div>
                        <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Supplier</p>
                        <p class="mt-2 font-semibold text-slate-900">{{ $purchase->supplier?->name }}</p>
                    </div>
                </div>

                <div class="list-tile">
                    <div>
                        <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Total</p>
                        <p class="mt-2 text-xl font-semibold text-slate-900">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            @if(!empty($purchase->notes))
                <div class="mt-5 rounded-[22px] border border-slate-200 bg-slate-50/80 p-4">
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Catatan</p>
                    <p class="mt-2 text-sm leading-7 text-slate-600">{{ $purchase->notes }}</p>
                </div>
            @endif
        </section>

        @if($purchase->attachment_path)
            <section class="card p-6">
                <h3 class="section-title">Lampiran PDF</h3>
                <p class="section-description">File lampiran tersimpan pada lokasi berikut.</p>
                <div class="mt-4 rounded-[22px] border border-slate-200 bg-slate-50/80 p-4 text-sm text-slate-600">
                    storage/{{ $purchase->attachment_path }}
                </div>
            </section>
        @endif

        @if($purchase->attachment_text)
            <section class="card p-6">
                <h3 class="section-title">Preview teks PDF</h3>
                <p class="section-description">Cuplikan isi lampiran untuk verifikasi cepat.</p>
                <div class="mt-4 rounded-[22px] border border-slate-200 bg-slate-50/80 p-4 text-sm leading-7 text-slate-600 whitespace-pre-line">
                    {{ \Illuminate\Support\Str::limit($purchase->attachment_text, 1200) }}
                </div>
            </section>
        @endif
    </aside>
</div>
@endsection
