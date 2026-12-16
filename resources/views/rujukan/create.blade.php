@extends('layouts.app')

@section('title', 'Buat Rujukan Balita')

@section('content')
    <div class="mb-4">
        <a href="{{ route('kader.rujukan.index') }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali ke daftar</a>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Buat Rujukan Balita</h1>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('kader.rujukan.store') }}" class="max-w-xl space-y-4 rounded-xl border border-slate-200 bg-white shadow-sm p-4">
        @csrf

        <div>
            <label for="pemeriksaan_id" class="mb-1 block text-sm font-medium">Pemeriksaan berisiko</label>
            <select id="pemeriksaan_id" name="pemeriksaan_id" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">-- Pilih pemeriksaan --</option>
                @foreach ($pemeriksaanList as $pemeriksaan)
                    <option value="{{ $pemeriksaan->id }}" @selected(old('pemeriksaan_id') == $pemeriksaan->id)>
                        {{ $pemeriksaan->balita->nama }} — {{ $pemeriksaan->tanggal->format('d/m/Y') }}
                    </option>
                @endforeach
            </select>
            @if ($pemeriksaanList->isEmpty())
                <p class="mt-1 text-xs text-slate-500">Belum ada pemeriksaan berisiko yang dapat dirujuk.</p>
            @endif
            @error('pemeriksaan_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="alasan" class="mb-1 block text-sm font-medium">Alasan rujukan</label>
            <textarea id="alasan" name="alasan" rows="4" required maxlength="5000"
                      class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm">{{ old('alasan') }}</textarea>
            @error('alasan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" @disabled($pemeriksaanList->isEmpty())
                    class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50">
                Simpan Rujukan
            </button>
            <a href="{{ route('kader.rujukan.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50">Batal</a>
        </div>
    </form>
@endsection
