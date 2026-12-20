@extends('layouts.app')

@section('title', 'Koreksi Pemeriksaan')

@section('content')
    <h1 class="mb-5 text-2xl font-bold tracking-tight text-slate-900">Koreksi Data Pemeriksaan Bulanan</h1>

    <form method="POST" action="{{ route('kader.pemeriksaan.update', $pemeriksaan) }}" class="max-w-xl rounded-xl border border-slate-200 bg-white shadow-sm p-4">
        @csrf
        @method('PUT')

        @include('kader.pemeriksaan._form', ['pemeriksaan' => $pemeriksaan])

        <div class="mt-6 flex gap-2">
            <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                Simpan Koreksi
            </button>
            <a href="{{ route('kader.pemeriksaan.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
@endsection
