@extends('layouts.app')

@section('title', 'Catatan Imunisasi — PosyanduKu')

@section('content')
@php
    // Orang tua hanya melihat riwayat anaknya; tombol kelola hanya untuk kader.
    $isOrangTua = auth()->user()->isOrangTua();
    $ruteIndex = $isOrangTua ? 'orang-tua.imunisasi.index' : 'imunisasi.index';
    $ruteDetail = $isOrangTua ? 'orang-tua.imunisasi.show' : 'imunisasi.show';
@endphp
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Catatan Imunisasi</h1>
    @unless ($isOrangTua)
        <a href="{{ route('imunisasi.create') }}"
           class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition">
            + Catat Imunisasi
        </a>
    @endunless
</div>

{{-- Filter --}}
<form method="GET" action="{{ route($ruteIndex) }}" class="mb-6">
    <div class="flex flex-col sm:flex-row gap-2">
        <select name="balita_id"
                class="rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-2 border flex-1">
            <option value="">— Semua Balita —</option>
            @foreach ($daftarBalita as $balita)
                <option value="{{ $balita->id }}" {{ request('balita_id') == $balita->id ? 'selected' : '' }}>
                    {{ $balita->nama }}
                </option>
            @endforeach
        </select>
        <button type="submit"
                class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition text-sm">
            Filter
        </button>
        @if (request()->hasAny(['balita_id', 'posyandu_id']))
            <a href="{{ route($ruteIndex) }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-sm text-center">
                Reset
            </a>
        @endif
    </div>
</form>

{{-- Table --}}
<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Balita</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Vaksin</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dosis Ke</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kader</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($imunisasi as $index => $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $imunisasi->firstItem() + $index }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $item->balita->nama }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->jenisVaksin->nama }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->jenisVaksin->dosis_ke }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->tanggal->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $item->kader->user->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            <a href="{{ route($ruteDetail, $item) }}"
                               class="text-emerald-600 hover:text-emerald-800 font-medium">Detail</a>
                            @unless ($isOrangTua)
                                <a href="{{ route('imunisasi.edit', $item) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                                <form action="{{ route('imunisasi.destroy', $item) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus catatan imunisasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            Belum ada catatan imunisasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
<div class="mt-4">
    {{ $imunisasi->withQueryString()->links() }}
</div>
@endsection
