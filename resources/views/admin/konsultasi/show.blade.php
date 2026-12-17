@extends('layouts.app')

@section('title', $konsultasi->judul)

@section('content')
    <div class="max-w-3xl space-y-5">
        <x-tombol :href="route('admin.konsultasi.index')" varian="sekunder" ukuran="kecil">Kembali</x-tombol>
        <x-kartu judul="{{ $konsultasi->judul }}">
            <dl class="grid gap-3 text-sm sm:grid-cols-3">
                <div><dt class="text-slate-500">Orang Tua</dt><dd class="font-medium">{{ $konsultasi->orangTua?->user?->name ?? '-' }}</dd></div>
                <div><dt class="text-slate-500">Anak</dt><dd class="font-medium">{{ $konsultasi->balita?->nama ?? '-' }}</dd></div>
                <div><dt class="text-slate-500">Status</dt><dd class="font-medium">{{ $konsultasi->labelStatus() }}</dd></div>
            </dl>
            <div class="mt-5">
                <h3 class="text-sm font-semibold text-slate-600">Pertanyaan</h3>
                <p class="mt-1 whitespace-pre-line">{{ $konsultasi->pertanyaan }}</p>
            </div>

            @if ($konsultasi->isBelumDijawab())
                <form method="POST" action="{{ route('admin.konsultasi.jawab', $konsultasi) }}" class="mt-6 space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="jawaban" class="mb-1 block text-sm font-medium">Jawaban Bidan</label>
                        <textarea id="jawaban" name="jawaban" rows="6" required maxlength="5000" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs">{{ old('jawaban') }}</textarea>
                        @error('jawaban')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <x-tombol type="submit">Jawab dan Tutup Pertanyaan</x-tombol>
                </form>
            @elseif ($konsultasi->jawaban)
                <div class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 p-4">
                    <h3 class="font-semibold text-emerald-800">Jawaban Bidan</h3>
                    <p class="mt-2 whitespace-pre-line">{{ $konsultasi->jawaban }}</p>
                    <p class="mt-3 text-xs text-slate-500">Dijawab oleh {{ $konsultasi->bidan?->name ?? 'Bidan' }}</p>
                </div>
            @endif
        </x-kartu>
    </div>
@endsection
