@extends('layouts.app')

@section('title', 'Tambah Jadwal Kegiatan')

@section('content')
    <div class="mb-4">
        <nav class="mb-2 text-xs text-slate-500">
            <a href="{{ route('kader.jadwal.index') }}" class="hover:text-emerald-700 hover:underline">Jadwal Kegiatan</a>
            <span class="mx-1">/</span>
            <span>Tambah</span>
        </nav>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Tambah Jadwal Kegiatan</h1>
        <p class="text-sm text-slate-600">Jadwalkan agenda posyandu baru untuk kader dan warga terdaftar.</p>
    </div>

    <form method="POST" action="{{ route('kader.jadwal.store') }}" class="max-w-2xl rounded-xl border border-slate-200 bg-white shadow-sm p-5 shadow-sm">
        @csrf

        @include('kader.jadwal._form')

        <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
            <x-tombol type="submit">
                Simpan Jadwal
            </x-tombol>
            <x-tombol :href="route('kader.jadwal.index')" varian="sekunder">
                Batal
            </x-tombol>
        </div>
    </form>
@endsection

