@extends('layouts.app')

@section('title', 'Ubah Kader')

@section('content')
    <x-judul-halaman judul="Ubah Akun Kader" :subjudul="$kader->user->name" />

    <form method="POST" action="{{ route('admin.kader.update', $kader) }}" class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        @include('admin.kader._form', ['kader' => $kader])

        <div class="mt-6 flex gap-2">
            <x-tombol>Simpan Perubahan</x-tombol>
            <x-tombol :href="route('admin.kader.index')" varian="sekunder">Batal</x-tombol>
        </div>
    </form>
@endsection
