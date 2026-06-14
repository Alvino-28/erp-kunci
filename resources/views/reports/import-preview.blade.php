@php($title = 'Preview Import')
@extends('layouts.app')

@section('content')
<div class="card p-6">
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h3 class="text-lg font-bold text-slate-900">Preview Import {{ strtoupper($mode) }}</h3>
            <p class="text-sm text-slate-500">Periksa data sebelum menyimpan.</p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    @if($rows->count())
                        @foreach((array) $rows->first() as $key => $value)
                            <th>{{ is_string($key) ? $key : 'Kolom '.($key + 1) }}</th>
                        @endforeach
                    @else
                        <th>Data</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        @foreach((array) $row as $value)
                            <td>{{ is_scalar($value) ? $value : json_encode($value) }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td>Tidak ada data untuk dipreview.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <form method="POST" action="{{ route('reports.import.confirm') }}" class="mt-6 flex gap-3">
        @csrf
        <button class="btn-primary">Konfirmasi Import</button>
        <a href="{{ route('reports.index') }}" class="btn-secondary">Batal</a>
    </form>
</div>
@endsection
