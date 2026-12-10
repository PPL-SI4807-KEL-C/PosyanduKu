@extends('layouts.app')

@section('title', 'Dashboard Admin — PosyanduKu')

@section('content')
    <x-sapaan judul="Dashboard Admin" :nama="$user->name" />

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <x-ringkas label="Role" ikon="perisai" warna="rose">Admin (Bidan)</x-ringkas>
        <x-ringkas label="Email" ikon="pesan" warna="sky">{{ $user->email }}</x-ringkas>
        <x-ringkas label="Status" ikon="centang" warna="emerald">{{ $user->aktif ? 'Aktif' : 'Nonaktif' }}</x-ringkas>
    </div>

    {{-- Menu Admin --}}
    <div class="mt-10">
        <h2 class="mb-4 text-lg font-bold text-slate-900">Menu Admin</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            {{-- PSKC-16 Laporan SKDN (Verifikasi) --}}
            <x-menu-kartu :href="route('skdn.index')" ikon="berkas" warna="emerald"
                          judul="Laporan SKDN" keterangan="Tinjau dan verifikasi laporan posyandu" />

            {{-- PSKC-17 Kunjungan Rumah --}}
            <x-menu-kartu :href="route('kunjungan.index')" ikon="beranda" warna="sky"
                          judul="Kunjungan Rumah" keterangan="Pantau catatan kunjungan kader" />

            {{-- Placeholder PBI lain --}}
            <x-menu-kartu ikon="beranda" judul="Data Posyandu & Kader" keterangan="PBI-01 & 02 (Ferrer)" />
            <x-menu-kartu ikon="kirim" judul="Rujukan Balita" keterangan="PBI-09 (Abdurrahman)" />

        </div>
    </div>
@endsection
