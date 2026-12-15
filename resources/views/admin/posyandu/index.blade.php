@extends('layouts.app')

@section('title', 'Data Posyandu')

@section('content')
    <x-judul-halaman judul="Data Posyandu" subjudul="Posyandu binaan puskesmas beserta wilayah dan status aktifnya." />

    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('admin.posyandu.index') }}" class="flex flex-1 flex-wrap items-center gap-2">
            <x-kolom-cari :value="$cari" placeholder="Cari nama posyandu" />
            <x-tombol varian="sekunder">Cari</x-tombol>
        </form>

        <x-tombol :href="route('admin.posyandu.create')">
            <x-ikon nama="tambah" class="size-4" />
            Tambah Posyandu
        </x-tombol>
    </div>

    <x-tabel :data="$posyandu"
             :kolom="['Nama', 'Wilayah', ['label' => 'Alamat', 'kelas' => 'hidden md:table-cell'], 'Status', '']"
             :kosong="$cari !== '' ? 'Tidak ada posyandu dengan nama “'.$cari.'”.' : 'Belum ada data posyandu.'">
        @foreach ($posyandu as $item)
            <tr>
                <td class="px-4 py-3 font-semibold text-slate-900">{{ $item->nama }}</td>
                <td class="px-4 py-3 text-slate-600">{{ $item->wilayah }}</td>
                <td class="hidden px-4 py-3 text-slate-600 md:table-cell">{{ $item->alamat }}</td>
                <td class="px-4 py-3">
                    <span @class([
                        'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium',
                        'bg-emerald-100 text-emerald-800' => $item->isAktif(),
                        'bg-slate-200 text-slate-700' => ! $item->isAktif(),
                    ])>
                        {{ $item->isAktif() ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex justify-end gap-2">
                        <x-tombol :href="route('admin.posyandu.edit', $item)" varian="sekunder" ukuran="kecil">Ubah</x-tombol>
                        <x-hapus :action="route('admin.posyandu.destroy', $item)" :nama="'posyandu '.$item->nama" />
                    </div>
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
