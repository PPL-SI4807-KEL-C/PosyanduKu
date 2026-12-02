@extends('layouts.app')

@section('title', 'Ubah Alat')

@section('content')
    <h1 class="text-xl font-semibold">Ubah Alat</h1>
    <p class="mb-4 text-sm text-slate-500">{{ $posyandu->nama }}</p>

    <form method="POST" action="{{ route('kader.inventaris.update', $alat) }}" class="max-w-xl rounded border border-slate-200 bg-white p-4">
        @csrf
        @method('PUT')

        @include('kader.inventaris._form')

        <div class="mt-6 flex gap-2">
            <button type="submit" class="rounded bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('kader.inventaris.index') }}" class="rounded border border-slate-300 px-4 py-2 text-sm hover:bg-slate-100">
                Batal
            </a>
        </div>
    </form>
@endsection
