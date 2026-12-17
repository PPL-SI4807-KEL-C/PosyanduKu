@extends('layouts.app')

@section('title', 'Jadwalkan Ulang / Edit Kegiatan')

@section('content')
    <div class="mb-4">
        <nav class="mb-2 text-xs text-slate-500">
            <a href="{{ route('kader.jadwal.index') }}" class="hover:text-emerald-700 hover:underline">Jadwal Kegiatan</a>
            <span class="mx-1">/</span>
            <span>Ubah</span>
        </nav>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Jadwalkan Ulang / Edit Kegiatan</h1>
        <p class="text-sm text-slate-600">Perbarui tanggal, waktu, lokasi, atau deskripsi agenda posyandu.</p>
    </div>

    <form method="POST" action="{{ route('kader.jadwal.update', $jadwal) }}" class="max-w-2xl rounded-xl border border-slate-200 bg-white shadow-sm p-5 shadow-sm">
        @csrf
        @method('PUT')

        @include('kader.jadwal._form', ['jadwal' => $jadwal, 'posyandu' => $posyandu])

        <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
            <x-tombol type="submit">
                Simpan Perubahan
            </x-tombol>
            <x-tombol :href="route('kader.jadwal.index')" varian="sekunder">
                Batal
            </x-tombol>
        </div>
    </form>
@endsection

