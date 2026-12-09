@extends('layouts.app')

@section('title', 'Dashboard Kader — PosyanduKu')

@section('content')
    <x-sapaan judul="Dashboard Kader" :nama="$user->name" />

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <x-ringkas label="Role" ikon="papan" warna="sky">Kader</x-ringkas>
        <x-ringkas label="Posyandu" ikon="beranda" warna="emerald">{{ $user->kader?->posyandu?->nama ?? '-' }}</x-ringkas>
        <x-ringkas label="Status" ikon="centang" warna="amber">{{ $user->aktif ? 'Aktif' : 'Nonaktif' }}</x-ringkas>
    </div>

    {{-- Menu Kader --}}
    <div class="mt-10">
        <h2 class="mb-4 text-lg font-bold text-slate-900">Menu Kader</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            {{-- PSKC-16 Laporan SKDN --}}
            <x-menu-kartu :href="route('skdn.index')" ikon="berkas" warna="emerald"
                          judul="Laporan SKDN" keterangan="Kelola laporan bulanan SKDN" />

            {{-- Placeholder PBI lain --}}
            <x-menu-kartu ikon="aktivitas" judul="Pemeriksaan" keterangan="Segera hadir" />

            {{-- PSKC-17 Kunjungan Rumah --}}
            <x-menu-kartu :href="route('kunjungan.index')" ikon="beranda" warna="sky"
                          judul="Kunjungan Rumah" keterangan="Catat & pantau kunjungan ke balita" />

        </div>
    </div>
@endsection
