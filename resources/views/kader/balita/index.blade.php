@extends('layouts.app')

@section('title', 'Data Balita')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold">Data Balita</h1>
            <p class="text-sm text-slate-600">Kelola data balita yang terdaftar di wilayah posyandu Anda.</p>
        </div>

        <x-tombol :href="route('kader.balita.create')">Tambah Balita</x-tombol>
    </div>

    <form method="GET" action="{{ route('kader.balita.index') }}" class="mb-4 flex flex-wrap gap-2">
        <label for="status" class="sr-only">Status Balita</label>
        <select id="status" name="status"
                class="rounded border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
            <option value="">Semua status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="arsip" @selected($status === 'arsip')>Arsip</option>
        </select>

        <label for="cari" class="sr-only">Cari nama balita atau orang tua</label>
        <input type="search" id="cari" name="cari" value="{{ $cari }}" placeholder="Cari nama balita atau orang tua"
               class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">

        <x-tombol varian="sekunder">Tampilkan</x-tombol>
    </form>

    <x-tabel :data="$daftarBalita"
             :kolom="[
                 'Nama Balita',
                 ['label' => 'Jenis Kelamin', 'kelas' => 'hidden sm:table-cell'],
                 'Tanggal Lahir / Umur',
                 ['label' => 'Orang Tua / Wali', 'kelas' => 'hidden md:table-cell'],
                 'Status',
                 ''
             ]"
             kosong="Belum ada data balita terdaftar.">
        @foreach ($daftarBalita as $item)
            <tr>
                <td class="px-4 py-2 font-medium">{{ $item->nama }}</td>
                <td class="hidden px-4 py-2 sm:table-cell">{{ $item->labelJenisKelamin() }}</td>
                <td class="px-4 py-2">
                    <div>{{ $item->tgl_lahir->translatedFormat('d M Y') }}</div>
                    <div class="text-xs text-slate-500">{{ $item->hitungUmurBulan() }} bulan</div>
                </td>
                <td class="hidden px-4 py-2 md:table-cell">{{ $item->orangTua->user->name }}</td>
                <td class="px-4 py-2">
                    <span @class([
                        'inline-block rounded-full px-2 py-0.5 text-xs font-medium',
                        'bg-emerald-100 text-emerald-800' => $item->isAktif(),
                        'bg-slate-200 text-slate-700' => $item->isArsip(),
                    ])>
                        {{ $item->isAktif() ? 'Aktif' : 'Arsip' }}
                    </span>
                </td>
                <td class="px-4 py-2">
                    <div class="flex flex-wrap justify-end gap-2">
                        <x-tombol :href="route('kader.balita.show', $item)" varian="sekunder" ukuran="kecil">Detail</x-tombol>
                        <x-tombol :href="route('kader.balita.edit', $item)" varian="sekunder" ukuran="kecil">Ubah</x-tombol>
                        <x-hapus :action="route('kader.balita.destroy', $item)" :nama="'data balita '.$item->nama" />
                    </div>
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection