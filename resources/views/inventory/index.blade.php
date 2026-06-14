@extends('layouts.app')

@section('content')
@php
$pageCollection = method_exists($inventories, 'getCollection')
? $inventories->getCollection()
: collect($inventories);

$pageTotalOpening = $pageCollection->sum(function ($inventory) {
return (int) ($inventory->opening_stock ?? 0);
});

$pageTotalReceived = $pageCollection->sum(function ($inventory) {
return (int) ($inventory->received_qty ?? 0);
});

$pageTotalDuplicate = $pageCollection->sum(function ($inventory) {
return (int) ($inventory->duplicate_qty ?? 0);
});

$pageTotalCurrent = $pageCollection->sum(function ($inventory) {
return (int) ($inventory->current_stock ?? 0);
});
@endphp
<div class="space-y-6" x-data="{ openAdjustment: false }">
    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        <article class="stat-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="stat-card__label">Data Inventaris</p>
                    <p class="stat-card__value">{{ number_format($stats['total_items'], 0, ',', '.') }}</p>
                    <p class="stat-card__meta">Jumlah item inventaris yang tampil saat ini.</p>
                </div>
                <div class="stat-card__icon">
                    <svg viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="1.8">
                        <path d="M5 7h14M5 12h14M5 17h8M4 4h16v16H4z" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>
        </article>

        <article class="stat-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="stat-card__label">Stok Menipis</p>
                    <p class="stat-card__value">{{ number_format($stats['low_stock_count'], 0, ',', '.') }}</p>
                    <p class="stat-card__meta">Item yang sudah menyentuh batas minimum stok.</p>
                </div>
                <div class="stat-card__icon">
                    <svg viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="1.8">
                        <path d="M12 9v4m0 4h.01M10.29 3.86l-8 13.86A1 1 0 003.14 19h15.72a1 1 0 00.85-1.5l-8-13.86a1 1 0 00-1.72 0z" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>
        </article>

        <article class="stat-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="stat-card__label">Total Stok Awal</p>
                    <p class="stat-card__value">{{ number_format($stats['total_opening'], 0, ',', '.') }}</p>
                    <p class="stat-card__meta">Akumulasi stok awal berdasarkan data inventaris saat ini.</p>
                </div>
                <div class="stat-card__icon">
                    <svg viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="1.8">
                        <path d="M12 4v16M6 10l6-6 6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>
        </article>

        <article class="stat-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="stat-card__label">Total Stok Akhir</p>
                    <p class="stat-card__value">{{ number_format($stats['total_current'], 0, ',', '.') }}</p>
                    <p class="stat-card__meta">Ringkasan stok saat ini setelah seluruh pergerakan tercatat.</p>
                </div>
                <div class="stat-card__icon">
                    <svg viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="1.8">
                        <path d="M12 20V4m6 10l-6 6-6-6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>
        </article>
    </div>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1.7fr),380px]">
        <section class="space-y-6">
            <div class="toolbar-card">
                <div class="toolbar-card">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <h3 class="section-title">Filter & aksi inventaris</h3>
                            <p class="section-description">
                                Cari item berdasarkan nama, kategori, sub kategori, atau tampilkan stok menipis saja.
                            </p>
                        </div>

                        <div class="page-actions">
                            <button type="button" class="btn-primary" @click="openAdjustment = true">
                                Penyesuaian Stok
                            </button>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('inventory.index') }}" class="mt-6 space-y-4">
                        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
                            <div>
                                <label for="search" class="form-label">Cari nama item</label>
                                <input
                                    type="text"
                                    name="search"
                                    id="search"
                                    value="{{ request('search') }}"
                                    class="input"
                                    placeholder="Masukkan nama item">
                            </div>

                            <div>
                                <label for="category_id" class="form-label">Kategori</label>
                                <select name="category_id" id="category_id" class="select">
                                    <option value="">Semua kategori</option>
                                    @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(request('category_id')==$category->id)>
                                        {{ $category->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="sub_category_id" class="form-label">Sub kategori</label>
                                <select name="sub_category_id" id="sub_category_id" class="select">
                                    <option value="">Semua sub kategori</option>
                                    @foreach ($subCategories as $subCategory)
                                    <option value="{{ $subCategory->id }}" @selected(request('sub_category_id')==$subCategory->id)>
                                        {{ $subCategory->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex items-end">
                                <label class="inline-flex w-full items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm font-medium text-slate-700">
                                    <input
                                        type="checkbox"
                                        name="low_stock"
                                        value="1"
                                        @checked(request('low_stock'))>
                                    <span>Tampilkan stok menipis saja</span>
                                </label>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button type="submit" class="btn-secondary">Terapkan</button>
                            <a href="{{ route('inventory.index') }}" class="btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>

                <section class="table-wrap">
                    <div class="section-header">
                        <div>
                            <h3 class="section-title">Posisi stok item</h3>
                            <p class="section-description">Stok awal, barang diterima, duplikasi, dan stok akhir dalam satu tabel yang lebih mudah dibaca.</p>
                        </div>
                        <span class="badge badge-neutral">{{ number_format($stats['total_items'], 0, ',', '.') }} item tampil</span>
                    </div>

                    <div class="table-scroll">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Stok Awal</th>
                                    <th>Diterima</th>
                                    <th>Duplikat</th>
                                    <th>Stok Akhir</th>
                                    <th>Minimum</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($inventories as $inventory)
                                <tr>
                                    <td>
                                        <p class="table-cell-title">{{ $inventory->item?->name }}</p>
                                        <p class="table-cell-subtitle">{{ $inventory->item?->item_code }}</p>
                                    </td>
                                    <td>{{ number_format($inventory->opening_stock, 0, ',', '.') }}</td>
                                    <td>{{ number_format($inventory->received_qty, 0, ',', '.') }}</td>
                                    <td>{{ number_format($inventory->duplicate_qty, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $inventory->current_stock <= $inventory->minimum_stock ? 'badge-warning' : 'badge-info' }}">
                                            {{ number_format($inventory->current_stock, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($inventory->minimum_stock, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="table-empty">Belum ada inventory.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td>Total Halaman Ini</td>
                                    <td>{{ number_format($pageTotalOpening, 0, ',', '.') }}</td>
                                    <td>{{ number_format($pageTotalReceived, 0, ',', '.') }}</td>
                                    <td>{{ number_format($pageTotalDuplicate, 0, ',', '.') }}</td>
                                    <td>{{ number_format($pageTotalCurrent, 0, ',', '.') }}</td>
                                    <td>-</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </section>

                <div class="mt-4">
                    {{ $inventories->links() }}
                </div>
        </section>

        <aside class="card p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="section-title">Histori pergerakan stok</h3>
                    <p class="section-description">Riwayat in, out, atau adjustment untuk mempermudah pelacakan perubahan stok.</p>
                </div>
                <span class="badge badge-neutral">{{ $movements->count() }} log</span>
            </div>

            <div class="mt-5 space-y-3">
                @forelse($movements as $movement)
                <div class="rounded-[22px] border border-slate-200/80 bg-slate-50/80 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ $movement->item?->name }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $movement->movement_date?->format('d/m/Y H:i') }}</p>
                        </div>
                        <span class="badge {{ $movement->movement_type === 'in' ? 'badge-success' : ($movement->movement_type === 'out' ? 'badge-danger' : 'badge-warning') }}">
                            {{ ucfirst($movement->movement_type) }}
                        </span>
                    </div>

                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ $movement->note }}</p>
                    <p class="mt-3 text-xs text-slate-500">
                        Sebelum: {{ number_format($movement->before_stock, 0, ',', '.') }} • Sesudah: {{ number_format($movement->after_stock, 0, ',', '.') }}
                    </p>
                </div>
                @empty
                <div class="empty-state">
                    <div class="empty-state__icon">
                        <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6 stroke-current" stroke-width="1.8">
                            <path d="M5 12h14M12 5v14" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">Belum ada histori stok</p>
                        <p class="mt-1 text-sm text-slate-500">Pergerakan stok akan muncul di panel ini setelah ada transaksi atau penyesuaian.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </aside>
    </div>

    <div
        x-cloak
        x-show="openAdjustment"
        x-transition.opacity
        class="modal-backdrop"
        @click.self="openAdjustment = false">
        <div class="modal-panel max-w-xl">
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-xl font-semibold text-slate-950">Penyesuaian stok manual</h3>
                    <p class="mt-1 text-sm text-slate-500">Gunakan fitur ini hanya saat perlu koreksi stok di luar flow transaksi normal.</p>
                </div>
                <button type="button" class="btn-ghost h-11 w-11 rounded-2xl px-0" @click="openAdjustment = false">
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5 stroke-current" stroke-width="2">
                        <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('inventory.adjust') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="form-label">Item</label>
                    <select name="item_id" class="select" required>
                        <option value="">Pilih item</option>
                        @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->item_code }} - {{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Stok Baru</label>
                    <input type="number" name="new_stock" class="input" min="0" required>
                </div>

                <div>
                    <label class="form-label">Catatan</label>
                    <textarea name="note" class="textarea" placeholder="Alasan penyesuaian stok"></textarea>
                </div>

                <div class="page-actions justify-end">
                    <button type="button" class="btn-secondary" @click="openAdjustment = false">Batal</button>
                    <button class="btn-primary">Simpan Penyesuaian</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection