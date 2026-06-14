@php($title = 'Sub Kategori')
@php($subtitle = 'Kelola struktur turunan kategori untuk klasifikasi item yang lebih presisi.')
@extends('layouts.app')

@section('content')
<div class="grid gap-6 xl:grid-cols-[380px,minmax(0,1fr)]" x-data="{ openModal: null }" @keydown.escape.window="openModal = null">
    <section class="card p-6 xl:sticky xl:top-24">
        <div>
            <h3 class="section-title">Tambah sub kategori</h3>
            <p class="section-description">Gunakan sub kategori untuk memecah kelompok item menjadi lebih spesifik.</p>
        </div>

        <form method="POST" action="{{ route('sub-categories.store') }}" class="mt-6 space-y-5">
            @csrf

            <div>
                <label class="form-label">Kategori</label>
                <select name="category_id" class="select" required>
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label">Nama Sub Kategori</label>
                <input type="text" name="name" class="input" value="{{ old('name') }}" placeholder="Contoh: Rumah Tinggal / Mobil / Brankas" required>
            </div>

            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="textarea" placeholder="Tambahkan deskripsi singkat jika diperlukan">{{ old('description') }}</textarea>
            </div>

            <label class="checkbox-label">
                <input type="checkbox" name="is_active" value="1" checked>
                <span>Sub kategori aktif</span>
            </label>

            <div class="page-actions">
                <button class="btn-primary">Simpan Sub Kategori</button>
            </div>
        </form>
    </section>

    <section class="table-wrap">
        <div class="section-header">
            <div>
                <h3 class="section-title">Daftar sub kategori</h3>
                <p class="section-description">Lihat relasi sub kategori terhadap kategori utama dan jumlah item terkait.</p>
            </div>
            <span class="badge badge-neutral">{{ $subCategories->count() }} sub kategori</span>
        </div>

        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Sub Kategori</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Item</th>
                        <th class="w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subCategories as $subCategory)
                        <tr>
                            <td>
                                <p class="table-cell-title">{{ $subCategory->name }}</p>
                            </td>
                            <td>{{ $subCategory->category?->name }}</td>
                            <td>{{ $subCategory->description ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $subCategory->is_active ? 'badge-success' : 'badge-danger' }}">
                                    {{ $subCategory->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>{{ number_format($subCategory->items_count, 0, ',', '.') }}</td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <button type="button" class="btn-secondary px-3 py-2" @click="openModal = 'edit-sub-category-{{ $subCategory->id }}'">Edit</button>

                                    <form method="POST" action="{{ route('sub-categories.destroy', $subCategory) }}" onsubmit="return confirm('Hapus sub kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-danger px-3 py-2">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">Belum ada data sub kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @foreach($subCategories as $subCategory)
        <div
            x-cloak
            x-show="openModal === 'edit-sub-category-{{ $subCategory->id }}'"
            x-transition.opacity
            class="modal-backdrop"
            @click.self="openModal = null">
            <div class="modal-panel max-w-xl">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-semibold text-slate-950">Edit sub kategori</h3>
                        <p class="mt-1 text-sm text-slate-500">Perbarui sub kategori tanpa mengubah flow transaksi yang ada.</p>
                    </div>
                    <button type="button" class="btn-ghost h-11 w-11 rounded-2xl px-0" @click="openModal = null">
                        <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5 stroke-current" stroke-width="2">
                            <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('sub-categories.update', $subCategory) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="select" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected($subCategory->category_id == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Nama Sub Kategori</label>
                        <input type="text" name="name" class="input" value="{{ $subCategory->name }}" required>
                    </div>

                    <div>
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="textarea">{{ $subCategory->description }}</textarea>
                    </div>

                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" value="1" @checked($subCategory->is_active)>
                        <span>Sub kategori aktif</span>
                    </label>

                    <div class="page-actions justify-end">
                        <button type="button" class="btn-secondary" @click="openModal = null">Batal</button>
                        <button class="btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
