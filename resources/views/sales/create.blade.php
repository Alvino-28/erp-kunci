@php($title = 'Input Penjualan')
@php($subtitle = 'Catat transaksi penjualan dengan form yang lebih rapi, cepat, dan nyaman digunakan.')
@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="saleForm(@js($items->map(fn($i) => ['id' => $i->id, 'name' => $i->name, 'price' => (float) $i->unit_price, 'stock' => (int) ($i->inventory?->current_stock ?? $i->initial_stock)])))">
    <section class="card p-6 sm:p-7">
        <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h3 class="section-title">Informasi penjualan</h3>
                <p class="section-description">Isi tanggal transaksi, nama customer, dan item yang dijual pada form di bawah.</p>
            </div>

            <div class="total-card min-w-[220px]">
                <p class="text-xs uppercase tracking-[0.18em] text-indigo-100">Total transaksi</p>
                <p class="mt-3 text-3xl font-semibold text-white" x-text="currency(total)"></p>
                <p class="mt-2 text-sm text-indigo-100/90">Nilai total otomatis dihitung dari seluruh item.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('sales.store') }}" class="space-y-6">
            @csrf

            <section class="form-section">
                <div class="form-grid">
                    <div>
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="sale_date" class="input" value="{{ old('sale_date', now()->toDateString()) }}" required>
                    </div>

                    <div>
                        <label class="form-label">Customer</label>
                        <input type="text" name="customer_name" class="input" value="{{ old('customer_name') }}" placeholder="Nama customer">
                    </div>
                </div>
            </section>

            <div class="space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h4 class="text-base font-semibold text-slate-900">Detail item</h4>
                        <p class="text-sm text-slate-500">Tambahkan item yang dijual, jumlah duplikat, dan harga jual.</p>
                    </div>

                    <button type="button" class="btn-secondary" @click="add()">Tambah Item</button>
                </div>

                <template x-for="(row, index) in rows" :key="index">
                    <div class="line-item-card">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Baris Item <span x-text="index + 1"></span></p>
                                <p class="text-xs text-slate-500">Pilih item dan masukkan jumlah duplikat yang terjual.</p>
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
                                <p class="form-hint" x-text="stockLabel(row.item_id)"></p>
                            </div>

                            <div>
                                <label class="form-label">Jumlah Duplikat</label>
                                <input type="number" class="input" min="1" :name="`items[${index}][quantity]`" x-model="row.quantity" @input="calculate()" required>
                            </div>

                            <div>
                                <label class="form-label">Harga Jual</label>
                                <input type="number" class="input" step="0.01" :name="`items[${index}][price]`" x-model="row.price" @input="calculate()" required>
                            </div>

                            <div>
                                <label class="form-label">Subtotal</label>
                                <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Nilai</p>
                                    <p class="mt-2 text-lg font-semibold text-slate-900" x-text="currency((row.quantity || 0) * (row.price || 0))"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <section class="form-section">
                <div>
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="textarea" placeholder="Catatan tambahan transaksi">{{ old('notes') }}</textarea>
                </div>
            </section>

            <div class="page-actions">
                <button class="btn-primary">Simpan Penjualan</button>
                <a href="{{ route('sales.index') }}" class="btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
</div>

@push('scripts')
<script>
function saleForm(items) {
    return {
        items,
        rows: [{ item_id: '', quantity: 1, price: 0 }],
        total: 0,
        add() {
            this.rows.push({ item_id: '', quantity: 1, price: 0 });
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
                this.rows[index].price = item.price;
            }

            this.calculate();
        },
        calculate() {
            this.total = this.rows.reduce((sum, row) => sum + ((parseFloat(row.quantity) || 0) * (parseFloat(row.price) || 0)), 0);
        },
        currency(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(value || 0);
        },
        stockLabel(itemId) {
            const item = this.items.find(i => String(i.id) === String(itemId));

            if (!itemId || !item) {
                return 'Pilih item untuk melihat stok tersedia.';
            }

            return 'Stok tersedia: ' + new Intl.NumberFormat('id-ID').format(item.stock || 0);
        }
    }
}
</script>
@endpush
@endsection
