@php($title = 'Edit User')
@php($subtitle = 'Perbarui akun user yang sudah terdaftar dengan form yang lebih rapi.')
@extends('layouts.app')

@section('content')
<div class="card p-6 sm:p-7">
    <div class="mb-6">
        <h3 class="section-title">Form edit user</h3>
        <p class="section-description">Perubahan akun akan tetap mengikuti role dan flow user management yang sudah ada.</p>
    </div>

    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')
        @include('users._form')
    </form>
</div>
@endsection
