@extends('layouts.app')

@section('title', 'Detail Laporan SKDN — PosyanduKu')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6">
            <a href="{{ route('skdn.index') }}" class="text-sm text-emerald-600 hover:underline">&larr; Kembali ke daftar</a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Laporan SKDN — {{ $laporan->periode }}</h1>
        </div>

        {{-- Flash messages --}}
        {{-- Pesan flash ditampilkan oleh layout (layouts.app). --}}

        @if ($laporan->isDiverifikasi())
            <div class="mb-6">
                <a href="{{ route('skdn.pdf', $laporan) }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700">
                    Unduh PDF
                </a>
            </div>
        @endif

        {{-- Informasi umum --}}
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Posyandu</p>
                    <p class="font-semibold text-gray-800">{{ $laporan->posyandu->nama }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Periode</p>
                    <p class="font-semibold text-gray-800">{{ $laporan->periode }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Dibuat oleh</p>
                    <p class="font-semibold text-gray-800">{{ $laporan->kader->user->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Status</p>
                    @php
                        $badge = match ($laporan->status) {
                            'draft'        => 'bg-gray-100 text-gray-700',
                            'dikirim'      => 'bg-blue-100 text-blue-700',
                            'diverifikasi' => 'bg-emerald-100 text-emerald-700',
                            'dikembalikan' => 'bg-amber-100 text-amber-700',
                        };
                    @endphp
                    <span class="inline-block px-2 py-0.5 text-xs rounded-full {{ $badge }}">
                        {{ ucfirst($laporan->status) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Nilai SKDN --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow-sm p-4 text-center border-t-4 border-blue-400">
                <p class="text-3xl font-bold text-gray-800">{{ $laporan->s }}</p>
                <p class="text-sm text-gray-500 mt-1">S (Sasaran)</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 text-center border-t-4 border-emerald-400">
                <p class="text-3xl font-bold text-gray-800">{{ $laporan->k }}</p>
                <p class="text-sm text-gray-500 mt-1">K (Punya KMS)</p>
                @if ($laporan->s > 0)
                    <p class="text-xs text-gray-400">{{ round($laporan->k / $laporan->s * 100, 1) }}%</p>
                @endif
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 text-center border-t-4 border-amber-400">
                <p class="text-3xl font-bold text-gray-800">{{ $laporan->d }}</p>
                <p class="text-sm text-gray-500 mt-1">D (Ditimbang)</p>
                @if ($laporan->s > 0)
                    <p class="text-xs text-gray-400">{{ round($laporan->d / $laporan->s * 100, 1) }}%</p>
                @endif
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 text-center border-t-4 border-red-400">
                <p class="text-3xl font-bold text-gray-800">{{ $laporan->n }}</p>
                <p class="text-sm text-gray-500 mt-1">N (Berat Naik)</p>
                @if ($laporan->d > 0)
                    <p class="text-xs text-gray-400">{{ round($laporan->n / $laporan->d * 100, 1) }}%</p>
                @endif
            </div>
        </div>

        {{-- Catatan admin --}}
        @if ($laporan->catatan_admin)
            <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                <p class="text-sm font-medium text-amber-800">Catatan Admin:</p>
                <p class="text-sm text-amber-700 mt-1">{{ $laporan->catatan_admin }}</p>
                @if ($laporan->verifikator)
                    <p class="text-xs text-amber-500 mt-2">— {{ $laporan->verifikator->name }}</p>
                @endif
            </div>
        @endif

        {{-- Aksi kader --}}
        @if (auth()->user()->isKader())
            <div class="flex flex-wrap gap-3 mb-6">
                @if ($laporan->bisaDiedit())
                    <a href="{{ route('skdn.edit', $laporan) }}"
                       class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700">
                        Edit Laporan
                    </a>
                @endif

                @if ($laporan->bisaDikirim())
                    <form method="POST" action="{{ route('skdn.kirim', $laporan) }}"
                          onsubmit="return confirm('Kirim laporan ini ke admin untuk diverifikasi?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-lg hover:bg-emerald-700">
                            Kirim ke Admin
                        </button>
                    </form>
                @endif

                @if ($laporan->isDraft())
                    <form method="POST" action="{{ route('skdn.destroy', $laporan) }}"
                          onsubmit="return confirm('Hapus laporan ini? Tindakan tidak dapat dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700">
                            Hapus
                        </button>
                    </form>
                @endif
            </div>
        @endif

        {{-- Aksi admin --}}
        @if (auth()->user()->isAdmin() && $laporan->bisaDiverifikasi())
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Verifikasi Laporan</h2>

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                        <ul class="list-disc list-inside text-sm text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-4">
                    <label for="catatan_admin" class="block text-sm font-medium text-gray-700 mb-1">
                        Catatan <span class="text-gray-400">(wajib jika dikembalikan)</span>
                    </label>
                    <textarea id="catatan_admin" name="catatan_admin" rows="3" form="form-kembalikan"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                              placeholder="Tulis catatan untuk kader...">{{ old('catatan_admin') }}</textarea>
                </div>

                <div class="flex gap-3">
                    <form method="POST" action="{{ route('skdn.verifikasi', $laporan) }}"
                          onsubmit="return confirm('Verifikasi laporan ini?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="catatan_admin" value="">
                        <button type="submit"
                                class="px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-lg hover:bg-emerald-700">
                            ✅ Verifikasi
                        </button>
                    </form>

                    <form id="form-kembalikan" method="POST" action="{{ route('skdn.kembalikan', $laporan) }}"
                          onsubmit="return confirm('Kembalikan laporan ini ke kader?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="px-4 py-2 bg-amber-500 text-white text-sm font-semibold rounded-lg hover:bg-amber-600">
                            ↩️ Kembalikan
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Info waktu --}}
        <div class="mt-6 text-xs text-gray-400">
            Dibuat: {{ $laporan->created_at->format('d/m/Y H:i') }}
            @if ($laporan->updated_at->ne($laporan->created_at))
                &middot; Terakhir diubah: {{ $laporan->updated_at->format('d/m/Y H:i') }}
            @endif
        </div>

    </div>
@endsection

