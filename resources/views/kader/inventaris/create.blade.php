@extends('layouts.app')

@section('title', 'Tambah Alat')

@section('content')
    <x-judul-halaman judul="Tambah Alat" :subjudul="$posyandu->nama" />

    <form method="POST" action="{{ route('kader.inventaris.store') }}" class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf

        @include('kader.inventaris._form')

        <div class="mt-6 flex gap-2">
            <x-tombol>Simpan</x-tombol>
            <x-tombol :href="route('kader.inventaris.index')" varian="sekunder">Batal</x-tombol>
        </div>
    </form>
@endsection
