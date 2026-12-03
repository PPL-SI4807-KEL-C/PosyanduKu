@extends('layouts.app')

@section('title', 'Catat Data Kelahiran')

@section('content')
    <h1 class="mb-4 text-xl font-semibold">Catat Data Kelahiran Balita</h1>

    @if ($daftarBalita->isEmpty())
        <x-alert jenis="info">
            Semua balita di posyandu Anda sudah memiliki catatan data kelahiran, atau belum ada data balita yang didaftarkan.
        </x-alert>
    @endif

    <form method="POST" action="{{ route('kader.kelahiran.store') }}" class="max-w-xl rounded border border-slate-200 bg-white p-4">
        @csrf

        <div class="space-y-4">
            <div>
                <label for="balita_id" class="mb-1 block text-sm font-medium text-slate-700">
                    Pilih Balita <span class="text-rose-600">*</span>
                </label>
                <select id="balita_id" name="balita_id" required
                        class="w-full rounded border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                    <option value="">-- Pilih Balita --</option>
                    @foreach ($daftarBalita as $balita)
                        <option value="{{ $balita->id }}" @selected((int) old('balita_id', $balitaTerpilihId) === $balita->id)>
                            {{ $balita->nama }} (Ortu: {{ $balita->orangTua->user->name }})
                        </option>
                    @endforeach
                </select>
                @error('balita_id')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="berat_lahir_gram" class="mb-1 block text-sm font-medium text-slate-700">
                    Berat Lahir (gram) <span class="text-rose-600">*</span>
                </label>
                <input type="number" id="berat_lahir_gram" name="berat_lahir_gram" value="{{ old('berat_lahir_gram') }}"
                       min="500" max="7000" step="1" required placeholder="Contoh: 3200"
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
                <input type="number" id="panjang_lahir_cm" name="panjang_lahir_cm" value="{{ old('panjang_lahir_cm') }}"
                       min="20" max="70" step="0.1" required placeholder="Contoh: 49.5"
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                @error('panjang_lahir_cm')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="usia_kehamilan_minggu" class="mb-1 block text-sm font-medium text-slate-700">
                    Usia Kehamilan Saat Lahir (minggu) <span class="text-rose-600">*</span>
                </label>
                <input type="number" id="usia_kehamilan_minggu" name="usia_kehamilan_minggu" value="{{ old('usia_kehamilan_minggu') }}"
                       min="20" max="45" step="1" required placeholder="Contoh: 38"
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                @error('usia_kehamilan_minggu')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tempat_lahir" class="mb-1 block text-sm font-medium text-slate-700">
                    Tempat Lahir
                </label>
                <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                       placeholder="Contoh: Puskesmas Bojongsoang / RSUD"
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                @error('tempat_lahir')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex gap-2">
            <x-tombol>Simpan Data Kelahiran</x-tombol>
            <x-tombol :href="route('kader.kelahiran.index')" varian="sekunder">Batal</x-tombol>
        </div>
    </form>
@endsection