@extends('layouts.app')

@section('title', 'Edit Laporan SKDN — PosyanduKu')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6">
            <a href="{{ route('skdn.show', $laporan) }}" class="text-sm text-emerald-600 hover:underline">&larr; Kembali ke detail</a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Edit Laporan SKDN</h1>
            <p class="text-gray-500 text-sm">Posyandu: <strong>{{ $laporan->posyandu->nama }}</strong></p>
        </div>

        @if ($laporan->isDikembalikan() && $laporan->catatan_admin)
            <div class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded-lg text-sm text-amber-800">
                <strong>Catatan admin:</strong> {{ $laporan->catatan_admin }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                <ul class="list-disc list-inside text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('skdn.update', $laporan) }}" class="bg-white rounded-xl shadow-sm p-6 space-y-5">
            @csrf
            @method('PUT')

            {{-- Periode --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="bulan" class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
                    <select id="bulan" name="bulan" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none bg-white">
                        @foreach ($namaBulan as $num => $nama)
                            <option value="{{ $num }}" {{ old('bulan', $laporan->bulan) == $num ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="tahun" class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                    <input id="tahun" type="number" name="tahun" value="{{ old('tahun', $laporan->tahun) }}" required min="2020" max="{{ date('Y') + 1 }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                </div>
            </div>

            {{-- Penjelasan SKDN --}}
            <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-800">
                <strong>Keterangan:</strong>
                <ul class="mt-1 list-disc list-inside text-blue-700">
                    <li><strong>S</strong> = Jumlah seluruh balita sasaran di wilayah posyandu</li>
                    <li><strong>K</strong> = Jumlah balita yang memiliki KMS/Buku KIA (K ≤ S)</li>
                    <li><strong>D</strong> = Jumlah balita yang datang ditimbang bulan ini (D ≤ S)</li>
                    <li><strong>N</strong> = Jumlah balita yang berat badannya naik (N ≤ D)</li>
                </ul>
            </div>

            {{-- Nilai SKDN --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="s" class="block text-sm font-medium text-gray-700 mb-1">S (Sasaran)</label>
                    <input id="s" type="number" name="s" value="{{ old('s', $laporan->s) }}" required min="0"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                </div>
                <div>
                    <label for="k" class="block text-sm font-medium text-gray-700 mb-1">K (Punya KMS)</label>
                    <input id="k" type="number" name="k" value="{{ old('k', $laporan->k) }}" required min="0"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                </div>
                <div>
                    <label for="d" class="block text-sm font-medium text-gray-700 mb-1">D (Datang Ditimbang)</label>
                    <input id="d" type="number" name="d" value="{{ old('d', $laporan->d) }}" required min="0"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                </div>
                <div>
                    <label for="n" class="block text-sm font-medium text-gray-700 mb-1">N (Berat Naik)</label>
                    <input id="n" type="number" name="n" value="{{ old('n', $laporan->n) }}" required min="0"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="px-6 py-2.5 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 focus:ring-4 focus:ring-emerald-200">
                    Simpan Perubahan
                </button>
                <a href="{{ route('skdn.show', $laporan) }}"
                   class="px-6 py-2.5 border border-gray-300 text-gray-600 rounded-lg hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>

    </div>
@endsection

