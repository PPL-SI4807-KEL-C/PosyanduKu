@extends('layouts.app')

@section('title', 'Edit Jenis Vaksin — PosyanduKu')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Jenis Vaksin</h1>
        <a href="{{ route('vaksin.index') }}"
           class="text-gray-600 hover:text-gray-800 text-sm font-medium">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form action="{{ route('vaksin.update', $vaksin) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Vaksin <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $vaksin->nama) }}"
                       class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2 border @error('nama') border-red-500 @enderror"
                       required maxlength="100">
                @error('nama')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="dosis_ke" class="block text-sm font-medium text-gray-700 mb-1">
                        Dosis Ke <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="dosis_ke" id="dosis_ke"
                           value="{{ old('dosis_ke', $vaksin->dosis_ke) }}"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2 border @error('dosis_ke') border-red-500 @enderror"
                           min="1" required>
                    @error('dosis_ke')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="usia_pemberian_bulan" class="block text-sm font-medium text-gray-700 mb-1">
                        Usia Pemberian (bulan) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="usia_pemberian_bulan" id="usia_pemberian_bulan"
                           value="{{ old('usia_pemberian_bulan', $vaksin->usia_pemberian_bulan) }}"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2 border @error('usia_pemberian_bulan') border-red-500 @enderror"
                           min="0" required>
                    @error('usia_pemberian_bulan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="px-6 py-2 bg-emerald-600 text-white font-medium rounded-lg hover:bg-emerald-700 transition">
                    Perbarui
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
