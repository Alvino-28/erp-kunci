@php($title = 'Kategori')
@php($subtitle = 'Kelola kategori item agar data master lebih rapi dan mudah ditelusuri.')
@extends('layouts.app')

@section('content')
<div class="grid gap-6 xl:grid-cols-[360px,minmax(0,1fr)]" x-data="{ openModal: null }" @keydown.escape.window="openModal = null">
    <section class="card p-6 xl:sticky xl:top-24">
        <div>
            <h3 class="section-title">Tambah kategori</h3>
            <p class="section-description">Gunakan kategori yang konsisten agar pencarian dan pelaporan lebih terstruktur.</p>
        </div>

        <form method="POST" action="{{ route('categories.store') }}" class="mt-6 space-y-5">
            @csrf

            <div>
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="name" class="input" value="{{ old('name') }}" placeholder="Contoh: Rumah, Motor, Brankas" required>
            </div>

            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="textarea" placeholder="Tambahkan deskripsi singkat kategori">{{ old('description') }}</textarea>
            </div>

            <label class="checkbox-label">
                <input type="checkbox" name="is_active" value="1" checked>
                <span>Kategori aktif</span>
            </label>

            <div class="page-actions">
                <button class="btn-primary">Simpan Kategori</button>
            </div>
        </form>
    </section>

    <section class="table-wrap">
        <div class="section-header">
            <div>
                <h3 class="section-title">Daftar kategori</h3>
                <p class="section-description">Pantau jumlah sub kategori, item, dan status setiap kategori.</p>
            </div>
            <span class="badge badge-neutral">{{ $categories->count() }} kategori</span>
        </div>

        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Sub Kategori</th>
                        <th>Item</th>
                        <th class="w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>
                                <p class="table-cell-title">{{ $category->name }}</p>
                            </td>
                            <td>{{ $category->description ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $category->is_active ? 'badge-success' : 'badge-danger' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>{{ number_format($category->sub_categories_count, 0, ',', '.') }}</td>
                            <td>{{ number_format($category->items_count, 0, ',', '.') }}</td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <button type="button" class="btn-secondary px-3 py-2" @click="openModal = 'edit-category-{{ $category->id }}'">Edit</button>

                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-danger px-3 py-2">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">Belum ada data kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @foreach($categories as $category)
        <div
            x-cloak
            x-show="openModal === 'edit-category-{{ $category->id }}'"
            x-transition.opacity
            class="modal-backdrop"
            @click.self="openModal = null">
            <div class="modal-panel max-w-xl">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-semibold text-slate-950">Edit kategori</h3>
                        <p class="mt-1 text-sm text-slate-500">Perbarui informasi kategori tanpa mengubah alur data yang sudah ada.</p>
                    </div>
                    <button type="button" class="btn-ghost h-11 w-11 rounded-2xl px-0" @click="openModal = null">
                        <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5 stroke-current" stroke-width="2">
                            <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="name" class="input" value="{{ $category->name }}" required>
                    </div>

                    <div>
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="textarea">{{ $category->description }}</textarea>
                    </div>

                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" value="1" @checked($category->is_active)>
                        <span>Kategori aktif</span>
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
