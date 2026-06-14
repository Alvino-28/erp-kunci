@php($title = 'Pengguna')
@php($subtitle = 'Kelola akun admin dan staff dengan struktur tampilan yang lebih rapi dan profesional.')
@extends('layouts.app')

@section('content')
<section class="toolbar-card">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h3 class="section-title">Filter pengguna</h3>
            <p class="section-description">Cari akun berdasarkan nama atau email untuk menemukan pengguna lebih cepat.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('users.create') }}" class="btn-primary">Tambah User</a>
        </div>
    </div>

    <form method="GET" class="mt-6 grid gap-3 md:grid-cols-[minmax(0,1fr),180px,180px]">
        <input type="text" name="search" class="input" placeholder="Cari nama / email" value="{{ request('search') }}">
        <button class="btn-secondary">Cari</button>
        <a href="{{ route('users.index') }}" class="btn-secondary text-center">Reset</a>
    </form>
</section>

<section class="table-wrap">
    <div class="section-header">
        <div>
            <h3 class="section-title">Daftar pengguna</h3>
            <p class="section-description">Role dan status pengguna ditata agar lebih cepat dipindai saat manajemen akun.</p>
        </div>
        <span class="badge badge-neutral">{{ $users->count() }} user tampil</span>
    </div>

    <div class="table-scroll">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="w-44">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <p class="table-cell-title">{{ $user->name }}</p>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge badge-info">{{ $user->role->value }}</span></td>
                        <td>
                            <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('users.edit', $user) }}" class="btn-secondary px-3 py-2">Edit</a>
                                <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-danger px-3 py-2">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="table-empty">Belum ada user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection
