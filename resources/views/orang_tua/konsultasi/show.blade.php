@extends('layouts.app')

@section('title', $konsultasi->judul)

@section('content')
    <div class="max-w-3xl space-y-5">
        <x-tombol :href="route('orang-tua.konsultasi.index')" varian="sekunder" ukuran="kecil">Kembali</x-tombol>
        <x-kartu judul="{{ $konsultasi->judul }}">
            <dl class="grid gap-3 text-sm sm:grid-cols-2">
                <div><dt class="text-slate-500">Anak</dt><dd class="font-medium">{{ $konsultasi->balita?->nama ?? '-' }}</dd></div>
                <div><dt class="text-slate-500">Status</dt><dd class="font-medium">{{ $konsultasi->labelStatus() }}</dd></div>
            </dl>
            <div class="mt-5">
                <h3 class="text-sm font-semibold text-slate-600">Pertanyaan</h3>
                <p class="mt-1 whitespace-pre-line">{{ $konsultasi->pertanyaan }}</p>
            </div>
            @if ($konsultasi->jawaban)
                <div class="mt-5 rounded-lg border border-emerald-200 bg-emerald-50 p-4">
                    <h3 class="font-semibold text-emerald-800">Jawaban Bidan</h3>
                    <p class="mt-2 whitespace-pre-line">{{ $konsultasi->jawaban }}</p>
                    <p class="mt-3 text-xs text-slate-500">Dijawab oleh {{ $konsultasi->bidan?->name ?? 'Bidan' }}</p>
                </div>
            @endif
            @if ($konsultasi->isBelumDijawab())
                <div class="mt-5 flex gap-2">
                    <x-tombol :href="route('orang-tua.konsultasi.edit', $konsultasi)" varian="sekunder" ukuran="kecil">Ubah</x-tombol>
                    <x-hapus :action="route('orang-tua.konsultasi.destroy', $konsultasi)" :nama="'pertanyaan '.$konsultasi->judul" />
                </div>
            @endif
        </x-kartu>
    </div>
@endsection
