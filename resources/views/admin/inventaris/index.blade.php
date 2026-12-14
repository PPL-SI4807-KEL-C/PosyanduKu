@extends('layouts.app')

@section('title', 'Inventaris Alat')

@section('content')
    <div class="mb-4">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Inventaris Alat Seluruh Posyandu</h1>
        <p class="text-sm text-slate-500">Data alat dicatat oleh kader masing-masing posyandu.</p>
    </div>

    @if ($jumlahPerluPerhatian > 0)
        <x-alert jenis="info">
            {{ $jumlahPerluPerhatian }} alat perlu perhatian (rusak atau kalibrasi lebih dari 1 tahun).
        </x-alert>
    @endif

    <form method="GET" action="{{ route('admin.inventaris.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <label for="posyandu_id" class="sr-only">Posyandu</label>
        <select id="posyandu_id" name="posyandu_id"
                class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
            <option value="">Semua posyandu</option>
            @foreach ($daftarPosyandu as $posyandu)
                <option value="{{ $posyandu->id }}" @selected($posyanduId === $posyandu->id)>{{ $posyandu->nama }}</option>
            @endforeach
        </select>
        <label for="cari" class="sr-only">Cari nama atau jenis alat</label>
        <input type="search" id="cari" name="cari" value="{{ $cari }}" placeholder="Cari nama atau jenis alat"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="perlu_perhatian" value="1" @checked($hanyaPerluPerhatian)>
            Hanya yang perlu perhatian
        </label>
        <x-tombol varian="sekunder">Filter</x-tombol>
    </form>

    <x-tabel :data="$alat"
             :kolom="['Posyandu', 'Nama', 'Jenis', 'Jumlah', 'Kondisi', ['label' => 'Kalibrasi terakhir', 'kelas' => 'hidden md:table-cell']]"
             kosong="Tidak ada alat yang cocok dengan filter.">
        @foreach ($alat as $item)
            <tr @class(['bg-amber-50/60' => $item->isPerluPerhatian()])>
                <td class="px-4 py-2">{{ $item->posyandu->nama }}</td>
                <td class="px-4 py-2 font-medium">{{ $item->nama }}</td>
                <td class="px-4 py-2">{{ $item->jenis }}</td>
                <td class="px-4 py-2">{{ $item->jumlah }}</td>
                <td class="px-4 py-2"><x-status-alat :alat="$item" /></td>
                <td class="hidden px-4 py-2 md:table-cell">
                    {{ $item->tanggal_kalibrasi?->isoFormat('D MMM YYYY') ?? '–' }}
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
