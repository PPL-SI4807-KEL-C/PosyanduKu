@extends('layouts.app')

@section('title', 'Ubah Status Kehadiran Balita')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold">Ubah Status Kehadiran Balita</h1>
            <p class="text-sm text-slate-600">
                Perbarui status kehadiran aktual apabila terjadi kesalahan pencatatan.
            </p>
        </div>

        <x-tombol :href="route('kader.daftar-hadir.show', $daftarHadir->jadwal_id)" varian="sekunder">
            Kembali ke Detail
        </x-tombol>
    </div>

    <x-kartu judul="Form Pembaruan Status Kehadiran" class="max-w-2xl">
        <div class="mb-5 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm">
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                <div>
                    <span class="text-xs text-slate-500">Nama Balita</span>
                    <p class="font-semibold text-slate-900">{{ $daftarHadir->balita?->nama ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-xs text-slate-500">Orang Tua</span>
                    <p class="font-medium text-slate-800">{{ $daftarHadir->balita?->orangTua?->user?->name ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-xs text-slate-500">Kegiatan Posyandu</span>
                    <p class="font-medium text-slate-800">{{ $daftarHadir->jadwal?->kegiatan ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-xs text-slate-500">Tanggal & Lokasi</span>
                    <p class="text-slate-700">
                        {{ $daftarHadir->jadwal?->tanggal?->translatedFormat('d M Y') }} &middot; {{ $daftarHadir->jadwal?->lokasi }}
                    </p>
                </div>
                @if ($rsvp)
                    <div class="sm:col-span-2">
                        <span class="text-xs text-slate-500">Referensi RSVP Orang Tua:</span>
                        <span class="ml-1 font-medium text-slate-800">{{ $rsvp->labelStatus() }}</span>
                    </div>
                @endif
            </div>
        </div>

        <form method="POST" action="{{ route('kader.daftar-hadir.update', $daftarHadir->id) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Status Kehadiran Aktual</label>
                <div class="flex flex-wrap gap-4">
                    <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 px-4 py-2.5 text-sm hover:bg-slate-50">
                        <input type="radio"
                               id="status-hadir"
                               name="hadir"
                               value="1"
                               @checked((string) old('hadir', $daftarHadir->hadir ? '1' : '0') === '1')
                               class="h-4 w-4 border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span class="font-medium text-emerald-800">Hadir</span>
                    </label>
                    <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 px-4 py-2.5 text-sm hover:bg-slate-50">
                        <input type="radio"
                               id="status-tidak-hadir"
                               name="hadir"
                               value="0"
                               @checked((string) old('hadir', $daftarHadir->hadir ? '1' : '0') === '0')
                               class="h-4 w-4 border-slate-300 text-rose-600 focus:ring-rose-500">
                        <span class="font-medium text-rose-800">Tidak Hadir</span>
                    </label>
                </div>
                @error('hadir')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
                <x-tombol :href="route('kader.daftar-hadir.show', $daftarHadir->jadwal_id)" varian="sekunder">
                    Batal
                </x-tombol>
                <x-tombol tipe="submit">
                    Simpan Perubahan
                </x-tombol>
            </div>
        </form>
    </x-kartu>
@endsection
