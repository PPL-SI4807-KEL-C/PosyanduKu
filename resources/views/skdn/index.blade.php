@extends('layouts.app')

@section('title', 'Laporan SKDN — PosyanduKu')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Laporan SKDN</h1>
                <p class="text-gray-500 text-sm mt-1">
                    S = Sasaran, K = Punya KMS, D = Datang Ditimbang, N = Berat Naik
                </p>
            </div>

            @if ($user->isKader())
                <a href="{{ route('skdn.create') }}"
                   class="mt-4 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-lg hover:bg-emerald-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Buat Laporan
                </a>
            @endif
        </div>

        {{-- Flash messages --}}
        {{-- Pesan flash ditampilkan oleh layout (layouts.app). --}}

        {{-- Filter status --}}
        <div class="mb-4 flex gap-2 flex-wrap">
            <a href="{{ route('skdn.index') }}"
               class="px-3 py-1.5 text-sm rounded-lg border {{ !request('status') ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-50' }}">
                Semua
            </a>
            @foreach (['draft' => 'Draft', 'dikirim' => 'Dikirim', 'diverifikasi' => 'Diverifikasi', 'dikembalikan' => 'Dikembalikan'] as $key => $label)
                <a href="{{ route('skdn.index', ['status' => $key]) }}"
                   class="px-3 py-1.5 text-sm rounded-lg border {{ request('status') === $key ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-50' }}">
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
                            <th class="px-4 py-3 text-left">Periode</th>
                            <th class="px-4 py-3 text-left">Posyandu</th>
                            <th class="px-4 py-3 text-center">S</th>
                            <th class="px-4 py-3 text-center">K</th>
                            <th class="px-4 py-3 text-center">D</th>
                            <th class="px-4 py-3 text-center">N</th>
                            <th class="px-4 py-3 text-center">D/S</th>
                            <th class="px-4 py-3 text-center">N/D</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($laporanList as $laporan)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $laporan->periode }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $laporan->posyandu->nama }}</td>
                                <td class="px-4 py-3 text-center">{{ $laporan->s }}</td>
                                <td class="px-4 py-3 text-center">{{ $laporan->k }}</td>
                                <td class="px-4 py-3 text-center">{{ $laporan->d }}</td>
                                <td class="px-4 py-3 text-center">{{ $laporan->n }}</td>
                                <td class="px-4 py-3 text-center">{{ $laporan->persenDS() !== null ? $laporan->persenDS().'%' : '-' }}</td>
                                <td class="px-4 py-3 text-center">{{ $laporan->persenND() !== null ? $laporan->persenND().'%' : '-' }}</td>
                                <td class="px-4 py-3 text-center">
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
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('skdn.show', $laporan) }}"
                                       class="text-emerald-600 hover:underline text-sm font-medium">
                                        Detail
                                    </a>
                                    @if ($laporan->isDiverifikasi())
                                        <a href="{{ route('skdn.pdf', $laporan) }}"
                                           class="ml-2 text-blue-600 hover:underline text-sm font-medium">
                                            PDF
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-4 py-8 text-center text-gray-400">
                                    Belum ada laporan SKDN.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $laporanList->links() }}
        </div>

    </div>
@endsection

