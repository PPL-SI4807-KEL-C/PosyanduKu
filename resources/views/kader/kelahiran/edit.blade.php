@extends('layouts.app')

@section('title', 'Ubah Data Kelahiran')

@section('content')
    <h1 class="mb-4 text-xl font-semibold">Ubah Data Kelahiran Balita</h1>

    <form method="POST" action="{{ route('kader.kelahiran.update', $kelahiran) }}" class="max-w-xl rounded border border-slate-200 bg-white p-4">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Nama Balita</label>
                <input type="text" value="{{ $kelahiran->balita->nama }} (Ortu: {{ $kelahiran->balita->orangTua->user->name }})" disabled
                       class="w-full rounded border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-600">
            </div>

            <div>
                <label for="berat_lahir_gram" class="mb-1 block text-sm font-medium text-slate-700">
                    Berat Lahir (gram) <span class="text-rose-600">*</span>
                </label>
                <input type="number" id="berat_lahir_gram" name="berat_lahir_gram" value="{{ old('berat_lahir_gram', $kelahiran->berat_lahir_gram) }}"
                       min="500" max="7000" step="1" required
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                <p class="mt-1 text-xs text-slate-500">Berat lahir di bawah 2.500 gram akan otomatis ditandai sebagai BBLR.</p>
                @error('berat_lahir_gram')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="panjang_lahir_cm" class="mb-1 block text-sm font-medium text-slate-700">
                    Panjang Lahir (cm) <span class="text-rose-600">*</span>
                </label>
                <input type="number" id="panjang_lahir_cm" name="panjang_lahir_cm" value="{{ old('panjang_lahir_cm', $kelahiran->panjang_lahir_cm) }}"
                       min="20" max="70" step="0.1" required
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                @error('panjang_lahir_cm')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="usia_kehamilan_minggu" class="mb-1 block text-sm font-medium text-slate-700">
                    Usia Kehamilan Saat Lahir (minggu) <span class="text-rose-600">*</span>
                </label>
                <input type="number" id="usia_kehamilan_minggu" name="usia_kehamilan_minggu" value="{{ old('usia_kehamilan_minggu', $kelahiran->usia_kehamilan_minggu) }}"
                       min="20" max="45" step="1" required
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                @error('usia_kehamilan_minggu')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tempat_lahir" class="mb-1 block text-sm font-medium text-slate-700">
                    Tempat Lahir
                </label>
                <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $kelahiran->tempat_lahir) }}"
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                @error('tempat_lahir')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex gap-2">
            <x-tombol>Simpan Perubahan</x-tombol>
            <x-tombol :href="route('kader.kelahiran.index')" varian="sekunder">Batal</x-tombol>
        </div>
    </form>
@endsection