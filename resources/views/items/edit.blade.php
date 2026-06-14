@php($title = 'Edit Item')
@php($subtitle = 'Perbarui data item yang sudah ada dengan tampilan form yang lebih nyaman dibaca.')
@extends('layouts.app')

@section('content')
<div class="card p-6 sm:p-7">
    <div class="mb-6">
        <h3 class="section-title">Form edit item</h3>
        <p class="section-description">Perubahan akan tetap mengikuti struktur dan alur data item yang sudah berjalan.</p>
    </div>

    <form method="POST" action="{{ route('items.update', $item) }}">
        @csrf
        @method('PUT')
        @include('items._form')
    </form>
</div>
@endsection
