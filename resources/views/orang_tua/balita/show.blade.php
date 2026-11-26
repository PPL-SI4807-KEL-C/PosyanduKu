@extends('layouts.app')

@section('title', 'Detail Anak')

@section('content')
    <div class="mb-4 flex items-center justify-between gap-2">
        <h1 class="text-xl font-semibold">Detail Data Anak</h1>
        <x-tombol :href="route('orang-tua.balita.index')" varian="sekunder">Kembali</x-tombol>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="rounded border border-slate-200 bg-white p-4">
            <h2 class="mb-3 font-semibold text-slate-800">Identitas Balita</h2>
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
                    <dt class="text-slate-500">Tanggal Lahir</dt>
                    <dd class="font-medium">{{ $balita->tgl_lahir->translatedFormat('d F Y') }} ({{ $balita->hitungUmurBulan() }} bulan)</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Posyandu</dt>
                    <dd class="font-medium">{{ $balita->posyandu->nama }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Status</dt>
                    <dd class="font-medium">{{ $balita->isAktif() ? 'Aktif' : 'Arsip' }}</dd>
                </div>
            </dl>
        </div>

        <div class="rounded border border-slate-200 bg-white p-4">
            <h2 class="mb-3 font-semibold text-slate-800">Data Kelahiran</h2>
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
                <p class="text-sm text-slate-500">Data kelahiran belum tercatat.</p>
            @endif
        </div>
    </div>
@endsection