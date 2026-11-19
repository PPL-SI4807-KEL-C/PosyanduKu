@extends('layouts.app')

@section('title', 'Detail Kunjungan Rumah — PosyanduKu')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6">
            <a href="{{ route('kunjungan.index') }}" class="text-sm text-emerald-600 hover:underline">&larr; Kembali ke daftar</a>
            <h1 class="text-2xl font-bold text-gray-800 mt-2">Detail Kunjungan Rumah</h1>
        </div>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 rounded-lg text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Informasi kunjungan --}}
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Balita</p>
                    <p class="font-semibold text-gray-800">{{ $kunjungan->balita->nama }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Tanggal Lahir</p>
                    <p class="font-semibold text-gray-800">{{ $kunjungan->balita->tgl_lahir->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Orang Tua</p>
                    <p class="font-semibold text-gray-800">{{ $kunjungan->balita->orangTua->user->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Kader</p>
                    <p class="font-semibold text-gray-800">{{ $kunjungan->kader->user->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Tanggal Kunjungan</p>
                    <p class="font-semibold text-gray-800">{{ $kunjungan->tanggal->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Tujuan</p>
                    @php
                        $badge = $kunjungan->tujuan === 'tidak_hadir'
                            ? 'bg-amber-100 text-amber-700'
                            : 'bg-blue-100 text-blue-700';
                    @endphp
                    <span class="inline-block px-2 py-0.5 text-xs rounded-full {{ $badge }}">
                        {{ $kunjungan->label_tujuan }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Hasil kunjungan --}}
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Hasil Kunjungan</h2>
            <p class="text-gray-700 whitespace-pre-line">{{ $kunjungan->hasil }}</p>
        </div>

        {{-- Aksi kader --}}
        @if (auth()->user()->isKader() && $kunjungan->kader_id === auth()->user()->kader->id)
            <div class="flex flex-wrap gap-3 mb-6">
                <a href="{{ route('kunjungan.edit', $kunjungan) }}"
                   class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700">
                    Edit
                </a>

                <form method="POST" action="{{ route('kunjungan.destroy', $kunjungan) }}"
                      onsubmit="return confirm('Hapus catatan kunjungan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700">
                        Hapus
                    </button>
                </form>
            </div>
        @endif

        {{-- Info waktu --}}
        <div class="text-xs text-gray-400">
            Dicatat: {{ $kunjungan->created_at->format('d/m/Y H:i') }}
            @if ($kunjungan->updated_at->ne($kunjungan->created_at))
                &middot; Terakhir diubah: {{ $kunjungan->updated_at->format('d/m/Y H:i') }}
            @endif
        </div>

    </div>
@endsection

