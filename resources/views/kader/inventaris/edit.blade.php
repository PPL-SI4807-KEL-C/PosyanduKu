@extends('layouts.app')

@section('title', 'Ubah Alat')

@section('content')
    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Ubah Alat</h1>
    <p class="mb-4 text-sm text-slate-500">{{ $posyandu->nama }}</p>

    <form method="POST" action="{{ route('kader.inventaris.update', $alat) }}" class="max-w-xl rounded-xl border border-slate-200 bg-white shadow-sm p-4">
        @csrf
        @method('PUT')

        @include('kader.inventaris._form')

        <div class="mt-6 flex gap-2">
            <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('kader.inventaris.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
@endsection
