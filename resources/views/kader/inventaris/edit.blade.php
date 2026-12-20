@extends('layouts.app')

@section('title', 'Ubah Alat')

@section('content')
    <x-judul-halaman judul="Ubah Alat" :subjudul="$alat->nama.' · '.$posyandu->nama" />

    <form method="POST" action="{{ route('kader.inventaris.update', $alat) }}" class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        @include('kader.inventaris._form')

        <div class="mt-6 flex gap-2">
            <x-tombol>Simpan Perubahan</x-tombol>
            <x-tombol :href="route('kader.inventaris.index')" varian="sekunder">Batal</x-tombol>
        </div>
    </form>
@endsection
