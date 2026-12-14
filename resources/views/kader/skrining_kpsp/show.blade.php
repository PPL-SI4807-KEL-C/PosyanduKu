@extends('layouts.app')

@section('title', 'Detail Skrining KPSP – ' . ($skrining->balita?->nama ?? ''))

@section('content')
    <div class="mb-4 flex items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('kader.skrining-kpsp.index') }}" class="hover:text-emerald-700 hover:underline">
            Skrining KPSP
        </a>
        <span>/</span>
        <span>{{ $skrining->balita?->nama ?? '-' }}</span>
    </div>

    <div class="max-w-xl rounded-xl border border-slate-200 bg-white shadow-sm p-6">
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Detail Skrining KPSP</h1>
            <span @class([
                'rounded-full px-3 py-1 text-sm font-medium',
                'bg-emerald-100 text-emerald-800' => $skrining->hasil === 'sesuai',
                'bg-amber-100 text-amber-800' => $skrining->hasil === 'meragukan',
                'bg-red-100 text-red-800' => $skrining->hasil === 'penyimpangan',
            ])>
                {{ $skrining->labelHasil() }}
            </span>
        </div>

        <dl class="space-y-3 text-sm">
            <div class="flex justify-between border-b border-slate-100 pb-2">
                <dt class="text-slate-500">Balita</dt>
                <dd class="font-medium">{{ $skrining->balita?->nama ?? '-' }}</dd>
            </div>
            <div class="flex justify-between border-b border-slate-100 pb-2">
                <dt class="text-slate-500">Tanggal skrining</dt>
                <dd>{{ \Carbon\Carbon::parse($skrining->tanggal)->isoFormat('D MMMM YYYY') }}</dd>
            </div>
            <div class="flex justify-between border-b border-slate-100 pb-2">
                <dt class="text-slate-500">Kelompok usia KPSP</dt>
                <dd>{{ $skrining->kelompok_usia_bulan }} bulan</dd>
            </div>
            <div class="flex justify-between border-b border-slate-100 pb-2">
                <dt class="text-slate-500">Jumlah jawaban "Ya"</dt>
                <dd class="font-medium">{{ $skrining->jumlah_ya }} / 10</dd>
            </div>
            <div class="flex justify-between border-b border-slate-100 pb-2">
                <dt class="text-slate-500">Dicatat oleh</dt>
                <dd>{{ $skrining->kader?->user?->name ?? '-' }}</dd>
            </div>
            @if ($skrining->catatan)
                <div>
                    <dt class="mb-1 text-slate-500">Catatan</dt>
                    <dd class="rounded-lg bg-slate-50 p-3 text-slate-700">{{ $skrining->catatan }}</dd>
                </div>
            @endif
        </dl>

        {{-- Disclaimer: bukan diagnosis medis --}}
        <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
            ⚠️ Hasil skrining ini <strong>bukan diagnosis medis</strong>. Konsultasikan dengan tenaga kesehatan untuk penanganan lebih lanjut.
        </div>

        <div class="mt-6 flex gap-2">
            <a href="{{ route('kader.skrining-kpsp.edit', $skrining) }}"
               class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50">
                Ubah
            </a>
            <a href="{{ route('kader.skrining-kpsp.index') }}"
               class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50">
                Kembali
            </a>
        </div>
    </div>
@endsection
