@extends('layouts.app')

@section('title', 'Tambah Kader')

@section('content')
    <h1 class="mb-5 text-2xl font-bold tracking-tight text-slate-900">Tambah Akun Kader</h1>

    <form method="POST" action="{{ route('admin.kader.store') }}" class="max-w-xl rounded-xl border border-slate-200 bg-white shadow-sm p-4">
        @csrf

        @include('admin.kader._form')

        <div class="mt-6 flex gap-2">
            <x-tombol>Simpan</x-tombol>
            <x-tombol :href="route('admin.kader.index')" varian="sekunder">Batal</x-tombol>
        </div>
    </form>
@endsection
