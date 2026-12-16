@extends('layouts.app')

@section('title', 'Detail Rujukan Balita')

@section('content')
    @php
        $statusClass = match ($rujukan->status) {
            'menunggu' => 'bg-amber-100 text-amber-800',
            'diterima' => 'bg-emerald-100 text-emerald-800',
            'ditolak' => 'bg-red-100 text-red-800',
            'dibatalkan' => 'bg-slate-100 text-slate-700',
        };
        $prefix = $user->isOrangTua() ? 'orang-tua' : ($user->isAdmin() ? 'admin' : 'kader');
        $indexRoute = $prefix.'.rujukan.index';
    @endphp

    <div class="mb-4">
        <a href="{{ route($indexRoute) }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali ke daftar</a>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Detail Rujukan Balita</h1>
    </div>

    <section class="grid max-w-3xl gap-4 rounded-xl border border-slate-200 bg-white shadow-sm p-4 text-sm sm:grid-cols-2">
        <div>
            <p class="text-slate-500">Nama balita</p>
            <p class="font-medium">{{ $rujukan->balita?->nama ?? '-' }}</p>
        </div>
        <div>
            <p class="text-slate-500">Tanggal pemeriksaan</p>
            <p class="font-medium">{{ $rujukan->pemeriksaan?->tanggal?->format('d/m/Y') ?? '-' }}</p>
        </div>
        <div>
            <p class="text-slate-500">Alasan rujukan</p>
            <p class="whitespace-pre-line font-medium">{{ $rujukan->alasan }}</p>
        </div>
        <div>
            <p class="text-slate-500">Status</p>
            <span class="mt-1 inline-block rounded-full px-2 py-0.5 text-xs font-medium {{ $statusClass }}">
                {{ ucfirst($rujukan->status) }}
            </span>
        </div>
        @if ($rujukan->tanggal_penanganan)
            <div>
                <p class="text-slate-500">Tanggal penanganan</p>
                <p class="font-medium">{{ $rujukan->tanggal_penanganan->format('d/m/Y') }}</p>
            </div>
        @endif
        @if ($rujukan->catatan_bidan)
            <div class="sm:col-span-2">
                <p class="text-slate-500">Catatan bidan</p>
                <p class="whitespace-pre-line font-medium">{{ $rujukan->catatan_bidan }}</p>
            </div>
        @endif
        @if ($rujukan->penanggap)
            <div class="sm:col-span-2">
                <p class="text-slate-500">Ditanggapi oleh</p>
                <p class="font-medium">{{ $rujukan->penanggap->name }}</p>
            </div>
        @endif
    </section>

    @if ($user->isKader() && $rujukan->isMenunggu())
        <div class="mt-4 flex gap-2">
            <x-tombol :href="route('kader.rujukan.edit', $rujukan)" varian="sekunder">Ubah Rujukan</x-tombol>
            <form method="POST" action="{{ route('kader.rujukan.destroy', $rujukan) }}"
                  onsubmit="return confirm('Batalkan rujukan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                    Batalkan Rujukan
                </button>
            </form>
        </div>
    @endif

    @if ($user->isAdmin() && $rujukan->isMenunggu())
        <section class="mt-6 grid max-w-3xl gap-4 md:grid-cols-2">
            <form method="POST" action="{{ route('admin.rujukan.terima', $rujukan) }}" class="space-y-3 rounded-lg border border-emerald-200 bg-white p-4">
                @csrf
                @method('PATCH')
                <h2 class="font-semibold">Terima rujukan</h2>
                <div>
                    <label for="tanggal_penanganan" class="mb-1 block text-sm">Tanggal penanganan</label>
                    <input id="tanggal_penanganan" name="tanggal_penanganan" type="date" required
                           value="{{ old('tanggal_penanganan') }}"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm">
                    @error('tanggal_penanganan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                    Terima Rujukan
                </button>
            </form>

            <form method="POST" action="{{ route('admin.rujukan.tolak', $rujukan) }}" class="space-y-3 rounded-lg border border-red-200 bg-white p-4">
                @csrf
                @method('PATCH')
                <h2 class="font-semibold">Tolak rujukan</h2>
                <div>
                    <label for="catatan_bidan" class="mb-1 block text-sm">Catatan bidan</label>
                    <textarea id="catatan_bidan" name="catatan_bidan" rows="3" required maxlength="5000"
                              class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm">{{ old('catatan_bidan') }}</textarea>
                    @error('catatan_bidan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                    Tolak Rujukan
                </button>
            </form>
        </section>
    @endif
@endsection
