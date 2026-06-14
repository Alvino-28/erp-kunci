@php($title = 'Tambah User')
@php($subtitle = 'Tambahkan akun baru untuk admin atau staff.')
@extends('layouts.app')

@section('content')
<div class="card p-6 sm:p-7">
    <div class="mb-6">
        <h3 class="section-title">Form tambah user</h3>
        <p class="section-description">Pastikan role dan status user sesuai kebutuhan akses operasional.</p>
    </div>

    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        @include('users._form')
    </form>
</div>
@endsection
