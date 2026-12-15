@extends('layouts.app')

@section('title', 'Inventaris Alat')

@section('content')
    <x-judul-halaman judul="Inventaris Alat Seluruh Posyandu" subjudul="Data alat dicatat oleh kader masing-masing posyandu." />

    @if ($jumlahPerluPerhatian > 0)
        <x-alert jenis="info">
            {{ $jumlahPerluPerhatian }} alat perlu perhatian (rusak atau kalibrasi lebih dari 1 tahun).
        </x-alert>
    @endif

    <form method="GET" action="{{ route('admin.inventaris.index') }}" class="mb-5 flex flex-wrap items-center gap-x-3 gap-y-2">
        <x-kolom-cari :value="$cari" placeholder="Cari nama atau jenis alat" />

        <label for="posyandu_id" class="sr-only">Posyandu</label>
        <select id="posyandu_id" name="posyandu_id"
                class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-xs">
            <option value="">Semua posyandu</option>
            @foreach ($daftarPosyandu as $posyandu)
                <option value="{{ $posyandu->id }}" @selected($posyanduId === $posyandu->id)>{{ $posyandu->nama }}</option>
            @endforeach
        </select>

        <label class="flex items-center gap-2 text-sm text-slate-700">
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
                <td class="px-4 py-3 text-slate-600">{{ $item->posyandu->nama }}</td>
                <td class="px-4 py-3 font-semibold text-slate-900">{{ $item->nama }}</td>
                <td class="px-4 py-3 text-slate-600">{{ $item->jenis }}</td>
                <td class="px-4 py-3 text-slate-600">{{ $item->jumlah }}</td>
                <td class="px-4 py-3"><x-status-alat :alat="$item" /></td>
                <td class="hidden px-4 py-3 text-slate-600 md:table-cell">
                    {{ $item->tanggal_kalibrasi?->isoFormat('D MMM YYYY') ?? 'Belum ada' }}
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
