@extends('layouts.app')

@section('title', 'Edit Catatan Imunisasi — PosyanduKu')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Catatan Imunisasi</h1>
        <a href="{{ route('imunisasi.index') }}"
           class="text-gray-600 hover:text-gray-800 text-sm font-medium">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form action="{{ route('imunisasi.update', $imunisasi) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="balita_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Balita <span class="text-red-500">*</span>
                </label>
                <select name="balita_id" id="balita_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2 border @error('balita_id') border-red-500 @enderror"
                        required>
                    <option value="">— Pilih Balita —</option>
                    @foreach ($daftarBalita as $balita)
                        <option value="{{ $balita->id }}"
                                {{ old('balita_id', $imunisasi->balita_id) == $balita->id ? 'selected' : '' }}>
                            {{ $balita->nama }} ({{ $balita->tgl_lahir->format('d/m/Y') }})
                        </option>
                    @endforeach
                </select>
                @error('balita_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="jenis_vaksin_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Jenis Vaksin <span class="text-red-500">*</span>
                </label>
                <select name="jenis_vaksin_id" id="jenis_vaksin_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2 border @error('jenis_vaksin_id') border-red-500 @enderror"
                        required>
                    <option value="">— Pilih Jenis Vaksin —</option>
                    @foreach ($daftarVaksin as $vaksin)
                        <option value="{{ $vaksin->id }}"
                                {{ old('jenis_vaksin_id', $imunisasi->jenis_vaksin_id) == $vaksin->id ? 'selected' : '' }}>
                            {{ $vaksin->nama }} — Dosis {{ $vaksin->dosis_ke }} ({{ $vaksin->usia_pemberian_bulan }} bulan)
                        </option>
                    @endforeach
                </select>
                @error('jenis_vaksin_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="kader_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Kader Pelaksana <span class="text-red-500">*</span>
                </label>
                <select name="kader_id" id="kader_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2 border @error('kader_id') border-red-500 @enderror"
                        required>
                    <option value="">— Pilih Kader —</option>
                    @foreach ($daftarKader as $kader)
                        <option value="{{ $kader->id }}"
                                {{ old('kader_id', $imunisasi->kader_id) == $kader->id ? 'selected' : '' }}>
                            {{ $kader->user->name ?? 'Kader #' . $kader->id }}
                        </option>
                    @endforeach
                </select>
                @error('kader_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">
                    Tanggal Pemberian <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal" id="tanggal"
                       value="{{ old('tanggal', $imunisasi->tanggal->format('Y-m-d')) }}"
                       class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2 border @error('tanggal') border-red-500 @enderror"
                       max="{{ date('Y-m-d') }}" required>
                @error('tanggal')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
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
