@extends('layouts.app')

@section('title', 'Ubah Kader')

@section('content')
    <h1 class="mb-4 text-xl font-semibold">Ubah Akun Kader</h1>

    <form method="POST" action="{{ route('admin.kader.update', $kader) }}" class="max-w-xl rounded border border-slate-200 bg-white p-4">
        @csrf
        @method('PUT')

        @include('admin.kader._form', ['kader' => $kader])

        <div class="mt-6 flex gap-2">
            <x-tombol>Simpan Perubahan</x-tombol>
            <x-tombol :href="route('admin.kader.index')" varian="sekunder">Batal</x-tombol>
        </div>
    </form>
@endsection
