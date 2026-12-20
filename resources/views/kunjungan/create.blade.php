@extends('layouts.app')

@section('title', 'Catat Kunjungan Rumah — PosyanduKu')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6">
            <a href="{{ route('kunjungan.index') }}" class="text-sm text-emerald-600 hover:underline">&larr; Kembali ke daftar</a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Catat Kunjungan Rumah</h1>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                <ul class="list-disc list-inside text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('kunjungan.store') }}" class="bg-white rounded-xl shadow-sm p-6 space-y-5">
            @csrf

            {{-- Balita --}}
            <div>
                <label for="balita_id" class="block text-sm font-medium text-gray-700 mb-1">Balita</label>
                <select id="balita_id" name="balita_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none bg-white">
                    <option value="">— Pilih Balita —</option>
                    @foreach ($balitaList as $balita)
                        <option value="{{ $balita->id }}" {{ old('balita_id') == $balita->id ? 'selected' : '' }}>
                            {{ $balita->nama }} ({{ $balita->tgl_lahir->format('d/m/Y') }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tanggal --}}
            <div>
                <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kunjungan</label>
                <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
            </div>

            {{-- Tujuan --}}
            <div>
                <label for="tujuan" class="block text-sm font-medium text-gray-700 mb-1">Tujuan Kunjungan</label>
                <select id="tujuan" name="tujuan" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none bg-white">
                    @foreach ($tujuanLabel as $value => $label)
                        <option value="{{ $value }}" {{ old('tujuan') === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">
                    <strong>Tidak Hadir</strong>: balita tidak hadir penimbangan bulan ini.
                    <strong>Edukasi</strong>: penyuluhan kesehatan/gizi kepada orang tua.
                </p>
            </div>

            {{-- Hasil --}}
            <div>
                <label for="hasil" class="block text-sm font-medium text-gray-700 mb-1">Hasil Kunjungan</label>
                <textarea id="hasil" name="hasil" rows="4" required
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                          placeholder="Tuliskan hasil temuan dan tindak lanjut kunjungan...">{{ old('hasil') }}</textarea>
            </div>

            {{-- Submit --}}
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="px-6 py-2.5 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 focus:ring-4 focus:ring-emerald-200">
                    Simpan
                </button>
                <a href="{{ route('kunjungan.index') }}"
                   class="px-6 py-2.5 border border-gray-300 text-gray-600 rounded-lg hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>

    </div>
@endsection

