@extends('layouts.app')

@section('title', 'Anak Saya')

@section('content')
    <div class="mb-4">
        <h1 class="text-xl font-semibold">Data Anak Saya</h1>
        <p class="text-sm text-slate-600">Daftar balita yang terdaftar atas nama {{ $orangTua->user->name }} di {{ $orangTua->posyandu->nama }}.</p>
    </div>

    @if ($daftarBalita->isEmpty())
        <div class="rounded border border-slate-200 bg-white p-6 text-center text-sm text-slate-500">
            Belum ada data anak yang terdaftar. Hubungi kader posyandu Anda untuk mendaftarkan data balita.
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($daftarBalita as $anak)
                <div class="rounded border border-slate-200 bg-white p-4">
                    <div class="mb-2 flex items-start justify-between gap-2">
                        <div>
                            <h2 class="text-base font-semibold text-slate-800">{{ $anak->nama }}</h2>
                            <p class="text-xs text-slate-500">{{ $anak->labelJenisKelamin() }} · {{ $anak->hitungUmurBulan() }} bulan</p>
                        </div>
                        <span @class([
                            'rounded-full px-2 py-0.5 text-xs font-medium',
                            'bg-emerald-100 text-emerald-800' => $anak->isAktif(),
                            'bg-slate-200 text-slate-700' => $anak->isArsip(),
                        ])>
                            {{ $anak->isAktif() ? 'Aktif' : 'Arsip' }}
                        </span>
                    </div>

                    <p class="mb-4 text-sm text-slate-600">
                        Tanggal Lahir: {{ $anak->tgl_lahir->translatedFormat('d F Y') }}
                    </p>

                    <x-tombol :href="route('orang-tua.balita.show', $anak)" varian="sekunder" ukuran="kecil">
                        Lihat Detail Anak
                    </x-tombol>
                </div>
            @endforeach
        </div>
    @endif
@endsection