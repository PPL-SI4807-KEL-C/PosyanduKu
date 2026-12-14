@extends('layouts.app')
@section('title', 'Detail Pendataan PHBS')
@section('content')
    <div class="max-w-3xl rounded-xl border border-slate-200 bg-white shadow-sm p-4">
        <h1 class="mb-5 text-2xl font-bold tracking-tight text-slate-900">Detail Pendataan PHBS</h1>
        <p class="text-sm"><strong>Keluarga:</strong> {{ $pendataan->orangTua?->user?->name ?? '-' }}</p>
        <p class="mb-4 text-sm"><strong>Periode:</strong> {{ $pendataan->bulan }}/{{ $pendataan->tahun }}</p>
        <p class="mb-3"><strong>Jumlah terpenuhi:</strong> {{ $pendataan->jumlah_terpenuhi }}/10</p>
        <ul class="grid gap-2 sm:grid-cols-2">
            @foreach ($indikator as $nama => $label)
                <li class="rounded-lg border border-slate-200 p-3">
                    <span class="{{ $pendataan->{$nama} ? 'text-emerald-700' : 'text-red-700' }}">
                        {{ $pendataan->{$nama} ? 'Terpenuhi' : 'Belum terpenuhi' }}
                    </span>
                    — {{ $label }}
                </li>
            @endforeach
        </ul>
        <a href="{{ route('kader.phbs.index') }}" class="mt-4 inline-block rounded-lg border px-4 py-2 text-sm">Kembali</a>
    </div>
@endsection
