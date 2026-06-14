@php($title = 'Input Pembelian')
@php($subtitle = 'Catat pembelian barang masuk dengan form yang lebih rapi dan nyaman digunakan.')
@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="purchaseForm(@js($items->map(fn($i) => [
    'id' => $i->id,
    'name' => $i->name,
    'price' => (float) $i->purchase_price
])))">
    <section class="card p-6 sm:p-7">
        <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h3 class="section-title">Informasi pembelian</h3>
                <p class="section-description">Isi tanggal, supplier, lampiran, dan item yang diterima pada transaksi pembelian.</p>
            </div>

            <div class="total-card min-w-[220px]">
                <p class="text-xs uppercase tracking-[0.18em] text-indigo-100">Total pembelian</p>
                <p class="mt-3 text-3xl font-semibold text-white" x-text="currency(total)"></p>
                <p class="mt-2 text-sm text-indigo-100/90">Nilai total akan mengikuti detail item yang diinput.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('purchases.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <section class="form-section">
                <div class="form-grid-3">
                    <div>
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="purchase_date" class="input" value="{{ old('purchase_date', now()->toDateString()) }}" required>
                    </div>

                    <div>
                        <label class="form-label">Supplier</label>
                        <select name="supplier_id" class="select" required>
                            <option value="">Pilih supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Lampiran PDF</label>
                        <input type="file" name="attachment" accept="application/pdf" class="input">
                    </div>
                </div>
            </section>

            <div class="space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h4 class="text-base font-semibold text-slate-900">Detail item</h4>
                        <p class="text-sm text-slate-500">Tambahkan item yang diterima beserta jumlah dan harga beli.</p>
                    </div>

                    <button type="button" class="btn-secondary" @click="add()">Tambah Item</button>
                </div>

                <template x-for="(row, index) in rows" :key="index">
                    <div class="line-item-card">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Baris Item <span x-text="index + 1"></span></p>
                                <p class="text-xs text-slate-500">Masukkan item yang diterima dari supplier.</p>
                            </div>
                            <button type="button" class="btn-danger px-3 py-2" @click="remove(index)">Hapus</button>
                        </div>

                        <div class="grid gap-4 md:grid-cols-4">
                            <div>
                                <label class="form-label">Item</label>
                                <select class="select" :name="`items[${index}][item_id]`" x-model="row.item_id" @change="applyPrice(index)" required>
                                    <option value="">Pilih item</option>
                                    <template x-for="item in items" :key="item.id">
                                        <option :value="item.id" x-text="item.name"></option>
                                    </template>
                                </select>
                            </div>

                            <div>
                                <label class="form-label">Jumlah Diterima</label>
                                <input type="number" class="input" min="1" :name="`items[${index}][quantity]`" x-model="row.quantity" @input="calculate()" required>
                            </div>

                            <div>
                                <label class="form-label">Harga Beli</label>
                                <input type="number" class="input" step="0.01" :name="`items[${index}][purchase_price]`" x-model="row.purchase_price" @input="calculate()" required>
                            </div>

                            <div>
                                <label class="form-label">Subtotal</label>
                                <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Nilai</p>
                                    <p class="mt-2 text-lg font-semibold text-slate-900" x-text="currency((row.quantity || 0) * (row.purchase_price || 0))"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <section class="form-section">
                <div>
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="textarea" placeholder="Catatan tambahan pembelian">{{ old('notes') }}</textarea>
                </div>
            </section>

            <div class="page-actions">
                <button class="btn-primary">Simpan Pembelian</button>
                <a href="{{ route('purchases.index') }}" class="btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
</div>

@push('scripts')
<script>
function purchaseForm(items) {
    return {
        items,
        rows: [{ item_id: '', quantity: 1, purchase_price: 0 }],
        total: 0,
        add() {
            this.rows.push({ item_id: '', quantity: 1, purchase_price: 0 });
        },
        remove(index) {
            this.rows.splice(index, 1);
            this.calculate();

            if (!this.rows.length) {
                this.add();
            }
        },
        applyPrice(index) {
            const item = this.items.find(i => i.id == this.rows[index].item_id);

            if (item) {
                this.rows[index].purchase_price = item.price;
            }

            this.calculate();
        },
        calculate() {
            this.total = this.rows.reduce((sum, row) => sum + ((parseFloat(row.quantity) || 0) * (parseFloat(row.purchase_price) || 0)), 0);
        },
        currency(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(value || 0);
        }
    }
}
</script>
@endpush
@endsection
