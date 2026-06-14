@php($title = 'Data Item')
@php($subtitle = 'Kelola master item, harga, supplier, dan status stok dengan tampilan yang lebih terstruktur.')
@extends('layouts.app')

@section('content')
<section class="toolbar-card">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h3 class="section-title">Filter data item</h3>
            <p class="section-description">Gunakan kombinasi pencarian, kategori, supplier, dan status untuk menemukan item lebih cepat.</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('items.create') }}" class="btn-primary">Tambah Item</a>
        </div>
    </div>

    <form method="GET" class="mt-6 grid gap-3 md:grid-cols-2 xl:grid-cols-5">
        <input type="text" name="search" class="input" placeholder="Cari nama item / kode item" value="{{ request('search') }}">

        <select name="category_id" class="select">
            <option value="">Semua kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>

        <select name="supplier_id" class="select">
            <option value="">Semua supplier</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected(request('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
            @endforeach
        </select>

        <select name="status" class="select">
            <option value="">Semua status</option>
            @foreach(['Aktif', 'Nonaktif'] as $status)
                <option value="{{ $status }}" @selected(request('status') == $status)>{{ $status }}</option>
            @endforeach
        </select>

        <div class="action-group">
            <button class="btn-secondary w-full">Terapkan Filter</button>
            <a href="{{ route('items.index') }}" class="btn-secondary w-full text-center">Reset</a>
        </div>
    </form>
</section>

<section class="table-wrap">
    <div class="section-header">
        <div>
            <h3 class="section-title">Daftar item</h3>
            <p class="section-description">Informasi item disusun agar kode, kategori, status, dan stok lebih cepat dibaca.</p>
        </div>
        <span class="badge badge-neutral">{{ $items->count() }} item tampil</span>
    </div>

    <div class="table-scroll">
        <table class="table">
            <thead>
                <tr>
                    <th>ID Item</th>
                    <th>Nama & Detail</th>
                    <th>Kategori</th>
                    <th>Supplier</th>
                    <th>Status</th>
                    <th>Stok</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th class="w-44">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>
                            <p class="table-cell-title">{{ $item->item_code }}</p>
                        </td>
                        <td>
                            <p class="table-cell-title">{{ $item->name }}</p>
                            <p class="table-cell-subtitle">{{ $item->subCategory?->name ?? '-' }} • {{ $item->item_type }}</p>
                        </td>
                        <td>{{ $item->category?->name }}</td>
                        <td>{{ $item->supplier?->name ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $item->status === 'Aktif' ? 'badge-success' : 'badge-danger' }}">{{ $item->status }}</span>
                        </td>
                        <td>
                            <span class="badge {{ ($item->inventory?->current_stock ?? 0) <= ($item->inventory?->minimum_stock ?? $item->min_stock) ? 'badge-warning' : 'badge-info' }}">
                                {{ number_format($item->inventory?->current_stock ?? $item->initial_stock, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="font-medium text-slate-900">Rp {{ number_format($item->purchase_price, 0, ',', '.') }}</td>
                        <td class="font-medium text-slate-900">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('items.edit', $item) }}" class="btn-secondary px-3 py-2">Edit</a>
                                <form method="POST" action="{{ route('items.destroy', $item) }}" onsubmit="return confirm('Hapus item ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-danger px-3 py-2">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="table-empty">Belum ada data item.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<div class="mt-4">
    {{ $items->links() }}
</div>
@endsection
