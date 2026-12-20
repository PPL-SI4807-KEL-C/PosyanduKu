@extends('layouts.app')

@section('title', 'Inventaris Alat')

@section('content')
    <x-judul-halaman judul="Inventaris Alat" :subjudul="$posyandu->nama.' · Alat timbang dan ukur yang dipakai saat posyandu.'" />

    @if ($jumlahPerluPerhatian > 0)
        <x-alert jenis="info">
            {{ $jumlahPerluPerhatian }} alat perlu perhatian (rusak atau kalibrasi lebih dari 1 tahun).
        </x-alert>
    @endif

    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('kader.inventaris.index') }}" class="flex flex-1 flex-wrap items-center gap-x-3 gap-y-2">
            <x-kolom-cari :value="$cari" placeholder="Cari nama atau jenis alat" />
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="perlu_perhatian" value="1" @checked($hanyaPerluPerhatian)>
                Hanya yang perlu perhatian
            </label>
            <x-tombol varian="sekunder">Cari</x-tombol>
        </form>

        <x-tombol :href="route('kader.inventaris.create')">
            <x-ikon nama="tambah" class="size-4" />
            Tambah Alat
        </x-tombol>
    </div>

    <x-tabel :data="$alat"
             :kolom="['Nama', 'Jenis', 'Jumlah', 'Kondisi', ['label' => 'Kalibrasi terakhir', 'kelas' => 'hidden md:table-cell'], '']"
             :kosong="$cari !== '' || $hanyaPerluPerhatian ? 'Tidak ada alat yang cocok dengan filter.' : 'Belum ada data alat.'">
        @foreach ($alat as $item)
            <tr @class(['bg-amber-50/60' => $item->isPerluPerhatian()])>
                <td class="px-4 py-3 font-semibold text-slate-900">{{ $item->nama }}</td>
                <td class="px-4 py-3 text-slate-600">{{ $item->jenis }}</td>
                <td class="px-4 py-3 text-slate-600">{{ $item->jumlah }}</td>
                <td class="px-4 py-3"><x-status-alat :alat="$item" /></td>
                <td class="hidden px-4 py-3 text-slate-600 md:table-cell">
                    {{ $item->tanggal_kalibrasi?->isoFormat('D MMM YYYY') ?? 'Belum ada' }}
                </td>
                <td class="px-4 py-3">
                    <div class="flex justify-end gap-2">
                        <x-tombol :href="route('kader.inventaris.edit', $item)" varian="sekunder" ukuran="kecil">Ubah</x-tombol>
                        <x-hapus :action="route('kader.inventaris.destroy', $item)" :nama="'alat '.$item->nama" />
                    </div>
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
