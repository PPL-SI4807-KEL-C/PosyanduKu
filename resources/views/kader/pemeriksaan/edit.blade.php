@extends('layouts.app')

@section('title', 'Koreksi Pemeriksaan')

@section('content')
    <h1 class="mb-4 text-xl font-semibold">Koreksi Data Pemeriksaan Bulanan</h1>

    <form method="POST" action="{{ route('kader.pemeriksaan.update', $pemeriksaan) }}" class="max-w-xl rounded border border-slate-200 bg-white p-4">
        @csrf
        @method('PUT')

        @include('kader.pemeriksaan._form', ['pemeriksaan' => $pemeriksaan])

        <div class="mt-6 flex gap-2">
            <button type="submit" class="rounded bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                Simpan Koreksi
            </button>
            <a href="{{ route('kader.pemeriksaan.index') }}" class="rounded border border-slate-300 px-4 py-2 text-sm hover:bg-slate-100">
                Batal
            </a>
        </div>
    </form>
@endsection
