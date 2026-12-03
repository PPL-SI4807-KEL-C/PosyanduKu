@extends('layouts.app')

@section('title', 'Tambah Balita')

@section('content')
    <h1 class="mb-4 text-xl font-semibold">Tambah Data Balita</h1>

    @if ($daftarOrangTua->isEmpty())
        <x-alert jenis="info">
            Belum ada akun orang tua yang terverifikasi di posyandu Anda. Verifikasi akun orang tua terlebih dahulu di menu <strong>Orang Tua</strong> sebelum mendaftarkan balita.
        </x-alert>
    @endif

    <form method="POST" action="{{ route('kader.balita.store') }}" class="max-w-xl rounded border border-slate-200 bg-white p-4">
        @csrf

        <div class="space-y-4">
            <div>
                <label for="orang_tua_id" class="mb-1 block text-sm font-medium text-slate-700">
                    Orang Tua / Wali (Terverifikasi) <span class="text-rose-600">*</span>
                </label>
                <select id="orang_tua_id" name="orang_tua_id" required
                        class="w-full rounded border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                    <option value="">-- Pilih Orang Tua / Wali --</option>
                    @foreach ($daftarOrangTua as $ortu)
                        <option value="{{ $ortu->id }}" @selected((int) old('orang_tua_id') === $ortu->id)>
                            {{ $ortu->user->name }} ({{ $ortu->telepon ?: $ortu->user->email }})
                        </option>
                    @endforeach
                </select>
                @error('orang_tua_id')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nama" class="mb-1 block text-sm font-medium text-slate-700">
                    Nama Lengkap Balita <span class="text-rose-600">*</span>
                </label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                       placeholder="Masukkan nama lengkap balita"
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                @error('nama')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tgl_lahir" class="mb-1 block text-sm font-medium text-slate-700">
                    Tanggal Lahir <span class="text-rose-600">*</span>
                </label>
                <input type="date" id="tgl_lahir" name="tgl_lahir" value="{{ old('tgl_lahir') }}" max="{{ now()->toDateString() }}" required
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                <p class="mt-1 text-xs text-slate-500">Umur maksimal balita yang didaftarkan adalah 59 bulan (di bawah 5 tahun).</p>
                @error('tgl_lahir')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jenis_kelamin" class="mb-1 block text-sm font-medium text-slate-700">
                    Jenis Kelamin <span class="text-rose-600">*</span>
                </label>
                <select id="jenis_kelamin" name="jenis_kelamin" required
                        class="w-full rounded border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex gap-2">
            <x-tombol>Simpan Balita</x-tombol>
            <x-tombol :href="route('kader.balita.index')" varian="sekunder">Batal</x-tombol>
        </div>
    </form>
@endsection