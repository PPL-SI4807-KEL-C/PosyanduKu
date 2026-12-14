@extends('layouts.app')

@section('title', 'Data Posyandu')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Data Posyandu</h1>

        <x-tombol :href="route('admin.posyandu.create')">Tambah Posyandu</x-tombol>
    </div>

    <form method="GET" action="{{ route('admin.posyandu.index') }}" class="mb-4 flex gap-2">
        <label for="cari" class="sr-only">Cari nama posyandu</label>
        <input type="search" id="cari" name="cari" value="{{ $cari }}" placeholder="Cari nama posyandu"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
        <x-tombol varian="sekunder">Cari</x-tombol>
    </form>

    <x-tabel :data="$posyandu"
             :kolom="['Nama', 'Wilayah', ['label' => 'Alamat', 'kelas' => 'hidden md:table-cell'], 'Status', '']"
             :kosong="$cari !== '' ? 'Tidak ada posyandu dengan nama “'.$cari.'”.' : 'Belum ada data posyandu.'">
        @foreach ($posyandu as $item)
            <tr>
                <td class="px-4 py-2 font-medium">{{ $item->nama }}</td>
                <td class="px-4 py-2">{{ $item->wilayah }}</td>
                <td class="hidden px-4 py-2 md:table-cell">{{ $item->alamat }}</td>
                <td class="px-4 py-2">
                    <span @class([
                        'rounded-full px-2 py-0.5 text-xs font-medium',
                        'bg-emerald-100 text-emerald-800' => $item->isAktif(),
                        'bg-slate-200 text-slate-700' => ! $item->isAktif(),
                    ])>
                        {{ $item->isAktif() ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-4 py-2">
                    <div class="flex justify-end gap-2">
                        <x-tombol :href="route('admin.posyandu.edit', $item)" varian="sekunder" ukuran="kecil">Ubah</x-tombol>
                        <x-hapus :action="route('admin.posyandu.destroy', $item)" :nama="'posyandu '.$item->nama" />
                    </div>
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
