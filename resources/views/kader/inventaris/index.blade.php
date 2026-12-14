@extends('layouts.app')

@section('title', 'Inventaris Alat')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Inventaris Alat</h1>
            <p class="text-sm text-slate-500">{{ $posyandu->nama }}</p>
        </div>

        <x-tombol :href="route('kader.inventaris.create')">Tambah Alat</x-tombol>
    </div>

    @if ($jumlahPerluPerhatian > 0)
        <x-alert jenis="info">
            {{ $jumlahPerluPerhatian }} alat perlu perhatian (rusak atau kalibrasi lebih dari 1 tahun).
        </x-alert>
    @endif

    <form method="GET" action="{{ route('kader.inventaris.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <label for="cari" class="sr-only">Cari nama atau jenis alat</label>
        <input type="search" id="cari" name="cari" value="{{ $cari }}" placeholder="Cari nama atau jenis alat"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="perlu_perhatian" value="1" @checked($hanyaPerluPerhatian)>
            Hanya yang perlu perhatian
        </label>
        <x-tombol varian="sekunder">Cari</x-tombol>
    </form>

    <x-tabel :data="$alat"
             :kolom="['Nama', 'Jenis', 'Jumlah', 'Kondisi', ['label' => 'Kalibrasi terakhir', 'kelas' => 'hidden md:table-cell'], '']"
             :kosong="$cari !== '' || $hanyaPerluPerhatian ? 'Tidak ada alat yang cocok dengan filter.' : 'Belum ada data alat.'">
        @foreach ($alat as $item)
            <tr @class(['bg-amber-50/60' => $item->isPerluPerhatian()])>
                <td class="px-4 py-2 font-medium">{{ $item->nama }}</td>
                <td class="px-4 py-2">{{ $item->jenis }}</td>
                <td class="px-4 py-2">{{ $item->jumlah }}</td>
                <td class="px-4 py-2"><x-status-alat :alat="$item" /></td>
                <td class="hidden px-4 py-2 md:table-cell">
                    {{ $item->tanggal_kalibrasi?->isoFormat('D MMM YYYY') ?? '–' }}
                </td>
                <td class="px-4 py-2">
                    <div class="flex justify-end gap-2">
                        <x-tombol :href="route('kader.inventaris.edit', $item)" varian="sekunder" ukuran="kecil">Ubah</x-tombol>
                        <x-hapus :action="route('kader.inventaris.destroy', $item)" :nama="'alat '.$item->nama" />
                    </div>
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
