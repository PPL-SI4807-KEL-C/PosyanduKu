@extends('layouts.app')

@section('title', 'Kunjungan Rumah — PosyanduKu')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Kunjungan Rumah</h1>
                <p class="text-gray-500 text-sm mt-1">Catatan kunjungan kader ke rumah balita</p>
            </div>

            @if ($user->isKader())
                <a href="{{ route('kunjungan.create') }}"
                   class="mt-4 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-lg hover:bg-emerald-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Catat Kunjungan
                </a>
            @endif
        </div>

        {{-- Pesan flash ditampilkan oleh layout (layouts.app). --}}

        @if (request('balita_id'))
            <p class="mb-4 text-sm text-gray-600">
                Menampilkan riwayat kunjungan satu balita.
                <a href="{{ route('kunjungan.index') }}" class="text-emerald-600 hover:underline">Tampilkan semua</a>
            </p>
        @endif

        {{-- Filter tujuan --}}
        <div class="mb-4 flex gap-2 flex-wrap">
            <a href="{{ route('kunjungan.index') }}"
               class="px-3 py-1.5 text-sm rounded-lg border {{ !request('tujuan') ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-50' }}">
                Semua
            </a>
            @foreach (\App\Models\KunjunganRumah::TUJUAN_LABEL as $key => $label)
                <a href="{{ route('kunjungan.index', ['tujuan' => $key]) }}"
                   class="px-3 py-1.5 text-sm rounded-lg border {{ request('tujuan') === $key ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Tabel --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            <th class="px-4 py-3 text-left">Balita</th>
                            <th class="px-4 py-3 text-left">Kader</th>
                            <th class="px-4 py-3 text-center">Tujuan</th>
                            <th class="px-4 py-3 text-left">Hasil</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($kunjunganList as $kunjungan)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $kunjungan->tanggal->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-gray-600">
                                    <a href="{{ route('kunjungan.index', ['balita_id' => $kunjungan->balita_id]) }}"
                                       class="hover:underline" title="Riwayat kunjungan balita ini">{{ $kunjungan->balita->nama }}</a>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $kunjungan->kader->user->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-center">
                                    @php
                                        $badge = $kunjungan->tujuan === 'tidak_hadir'
                                            ? 'bg-amber-100 text-amber-700'
                                            : 'bg-blue-100 text-blue-700';
                                    @endphp
                                    <span class="inline-block px-2 py-0.5 text-xs rounded-full {{ $badge }}">
                                        {{ $kunjungan->label_tujuan }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-600 max-w-xs truncate">{{ Str::limit($kunjungan->hasil, 60) }}</td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('kunjungan.show', $kunjungan) }}"
                                       class="text-emerald-600 hover:underline text-sm font-medium">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                                    Belum ada catatan kunjungan rumah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $kunjunganList->links() }}
        </div>

    </div>
@endsection

