@extends('layouts.app')

@section('title', 'Tambah Posyandu')

@section('content')
    <x-judul-halaman judul="Tambah Posyandu" subjudul="Lengkapi data posyandu baru." />

    <form method="POST" action="{{ route('admin.posyandu.store') }}" class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf

        @include('admin.posyandu._form')

        <div class="mt-6 flex gap-2">
            <x-tombol>Simpan</x-tombol>
            <x-tombol :href="route('admin.posyandu.index')" varian="sekunder">Batal</x-tombol>
        </div>
    </form>
@endsection
