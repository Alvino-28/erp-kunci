@php($title = 'Tambah Item')
@php($subtitle = 'Tambahkan item baru ke master data tanpa mengubah flow backend yang sudah ada.')
@extends('layouts.app')

@section('content')
<div class="card p-6 sm:p-7">
    <div class="mb-6">
        <h3 class="section-title">Form tambah item</h3>
        <p class="section-description">Isi data item dengan lengkap agar stok, harga, dan pelaporan tetap akurat.</p>
    </div>

    <form method="POST" action="{{ route('items.store') }}">
        @csrf
        @include('items._form')
    </form>
</div>
@endsection
