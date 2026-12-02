@extends('layouts.app')

@section('title', 'Detail Balita')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <h1 class="text-xl font-semibold">Detail Data Balita</h1>
        <div class="flex gap-2">
            <x-tombol :href="route('kader.balita.edit', $balita)" varian="sekunder">Ubah / Arsipkan</x-tombol>
            <x-tombol :href="route('kader.balita.index')" varian="sekunder">Kembali</x-tombol>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="rounded border border-slate-200 bg-white p-4">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="font-semibold text-slate-800">Identitas Balita</h2>
                <span @class([
                    'rounded-full px-2.5 py-0.5 text-xs font-medium',
                    'bg-emerald-100 text-emerald-800' => $balita->isAktif(),
                    'bg-slate-200 text-slate-700' => $balita->isArsip(),
                ])>
                    {{ $balita->isAktif() ? 'Aktif' : 'Arsip' }}
                </span>
            </div>

            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-slate-500">Nama Lengkap</dt>
                    <dd class="font-medium">{{ $balita->nama }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Jenis Kelamin</dt>
                    <dd class="font-medium">{{ $balita->labelJenisKelamin() }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Tanggal Lahir & Umur</dt>
                    <dd class="font-medium">{{ $balita->tgl_lahir->translatedFormat('d F Y') }} ({{ $balita->hitungUmurBulan() }} bulan)</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Orang Tua / Wali</dt>
                    <dd class="font-medium">{{ $balita->orangTua->user->name }} ({{ $balita->orangTua->telepon ?: '-' }})</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Posyandu</dt>
                    <dd class="font-medium">{{ $balita->posyandu->nama }}</dd>
                </div>
                @if ($balita->isArsip() && $balita->alasan_arsip)
                    <div class="rounded border border-slate-200 bg-slate-50 p-2.5">
                        <dt class="text-xs font-semibold uppercase text-slate-500">Alasan Pengarsipan</dt>
                        <dd class="mt-0.5 font-medium text-slate-700">{{ $balita->alasan_arsip }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <div class="rounded border border-slate-200 bg-white p-4">
            <h2 class="mb-3 font-semibold text-slate-800">Riwayat Data Kelahiran</h2>

            @if ($balita->relationLoaded('dataKelahiran') && $balita->dataKelahiran)
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <dt class="text-slate-500">Berat Lahir</dt>
                            <dd class="font-medium">{{ number_format($balita->dataKelahiran->berat_lahir_gram) }} gram</dd>
                        </div>
                        @if ($balita->dataKelahiran->isBBLR())
                            <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800">
                                BBLR (&lt; 2.500 gram)
                            </span>
                        @else
                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800">
                                Berat Lahir Normal
                            </span>
                        @endif
                    </div>
                    <div>
                        <dt class="text-slate-500">Panjang Lahir</dt>
                        <dd class="font-medium">{{ $balita->dataKelahiran->panjang_lahir_cm }} cm</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Usia Kehamilan</dt>
                        <dd class="font-medium">{{ $balita->dataKelahiran->usia_kehamilan_minggu }} minggu</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Tempat Lahir</dt>
                        <dd class="font-medium">{{ $balita->dataKelahiran->tempat_lahir }}</dd>
                    </div>
                </dl>
            @else
                <p class="text-sm text-slate-500">Data kelahiran untuk balita ini belum dicatat.</p>
                @if (Route::has('kader.kelahiran.create'))
                    <div class="mt-4">
                        <x-tombol :href="route('kader.kelahiran.create', ['balita_id' => $balita->id])" varian="sekunder" ukuran="kecil">
                            Catat Data Kelahiran
                        </x-tombol>
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection