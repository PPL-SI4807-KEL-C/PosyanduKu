@extends('layouts.app')

@section('title', 'Ubah Posyandu')

@section('content')
    <x-judul-halaman judul="Ubah Posyandu" :subjudul="$posyandu->nama" />

    <form method="POST" action="{{ route('admin.posyandu.update', $posyandu) }}" class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        @include('admin.posyandu._form', ['posyandu' => $posyandu])

        <div class="mt-6 flex gap-2">
            <x-tombol>Simpan Perubahan</x-tombol>
            <x-tombol :href="route('admin.posyandu.index')" varian="sekunder">Batal</x-tombol>
        </div>
    </form>
@endsection
