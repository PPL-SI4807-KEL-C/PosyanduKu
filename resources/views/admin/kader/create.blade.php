@extends('layouts.app')

@section('title', 'Tambah Kader')

@section('content')
    <x-judul-halaman judul="Tambah Akun Kader" subjudul="Akun ini dipakai kader untuk login ke PosyanduKu." />

    <form method="POST" action="{{ route('admin.kader.store') }}" class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf

        @include('admin.kader._form')

        <div class="mt-6 flex gap-2">
            <x-tombol>Simpan</x-tombol>
            <x-tombol :href="route('admin.kader.index')" varian="sekunder">Batal</x-tombol>
        </div>
    </form>
@endsection
