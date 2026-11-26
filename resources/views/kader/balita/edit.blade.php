@extends('layouts.app')

@section('title', 'Ubah Data Balita')

@section('content')
    <h1 class="mb-4 text-xl font-semibold">Ubah & Arsipkan Data Balita</h1>

    <form method="POST" action="{{ route('kader.balita.update', $balita) }}" class="max-w-xl rounded border border-slate-200 bg-white p-4">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <div>
                <label for="orang_tua_id" class="mb-1 block text-sm font-medium text-slate-700">
                    Orang Tua / Wali <span class="text-rose-600">*</span>
                </label>
                <select id="orang_tua_id" name="orang_tua_id" required
                        class="w-full rounded border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                    @foreach ($daftarOrangTua as $ortu)
                        <option value="{{ $ortu->id }}" @selected((int) old('orang_tua_id', $balita->orang_tua_id) === $ortu->id)>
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
                <input type="text" id="nama" name="nama" value="{{ old('nama', $balita->nama) }}" required
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                @error('nama')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tgl_lahir" class="mb-1 block text-sm font-medium text-slate-700">
                    Tanggal Lahir <span class="text-rose-600">*</span>
                </label>
                <input type="date" id="tgl_lahir" name="tgl_lahir" value="{{ old('tgl_lahir', $balita->tgl_lahir->format('Y-m-d')) }}" max="{{ now()->toDateString() }}" required
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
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
                    <option value="L" @selected(old('jenis_kelamin', $balita->jenis_kelamin) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin', $balita->jenis_kelamin) === 'P')>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-slate-200 pt-4">
                <label for="status" class="mb-1 block text-sm font-medium text-slate-700">
                    Status Keanggotaan Balita <span class="text-rose-600">*</span>
                </label>
                <select id="status" name="status" required
                        class="w-full rounded border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                    <option value="aktif" @selected(old('status', $balita->status) === 'aktif')>Aktif</option>
                    <option value="arsip" @selected(old('status', $balita->status) === 'arsip')>Arsip (Pindah / Lulus 5 Tahun)</option>
                </select>
                @error('status')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="alasan_arsip" class="mb-1 block text-sm font-medium text-slate-700">
                    Alasan Pengarsipan <span class="text-xs text-slate-500">(Wajib diisi jika status Arsip)</span>
                </label>
                <input type="text" id="alasan_arsip" name="alasan_arsip" value="{{ old('alasan_arsip', $balita->alasan_arsip) }}"
                       placeholder="Contoh: Pindah domisili ke luar wilayah / Usia sudah 60 bulan (5 tahun)"
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                @error('alasan_arsip')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex gap-2">
            <x-tombol>Simpan Perubahan</x-tombol>
            <x-tombol :href="route('kader.balita.index')" varian="sekunder">Batal</x-tombol>
        </div>
    </form>
@endsection