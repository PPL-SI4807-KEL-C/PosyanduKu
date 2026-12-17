@extends('layouts.app')

@section('title', 'Akun Kader')

@section('content')
    <x-judul-halaman judul="Akun Kader" subjudul="Akun login kader beserta posyandu tempatnya bertugas." />

    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('admin.kader.index') }}" class="flex flex-1 flex-wrap items-center gap-2">
            <x-kolom-cari :value="$cari" placeholder="Cari nama atau email" />

            <label for="posyandu" class="sr-only">Posyandu</label>
            <select id="posyandu" name="posyandu"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-xs">
                <option value="">Semua posyandu</option>
                @foreach ($daftarPosyandu as $pilihan)
                    <option value="{{ $pilihan->id }}" @selected($posyanduId === $pilihan->id)>{{ $pilihan->nama }}</option>
                @endforeach
            </select>

            <x-tombol varian="sekunder">Tampilkan</x-tombol>
        </form>

        <x-tombol :href="route('admin.kader.create')">
            <x-ikon nama="tambah" class="size-4" />
            Tambah Kader
        </x-tombol>
    </div>

    <x-tabel :data="$kader"
             :kolom="['Nama', ['label' => 'Email', 'kelas' => 'hidden md:table-cell'], 'Posyandu', ['label' => 'Telepon', 'kelas' => 'hidden md:table-cell'], 'Status', '']"
             :kosong="$cari !== '' || $posyanduId ? 'Tidak ada akun kader yang cocok dengan filter.' : 'Belum ada akun kader.'">
        @foreach ($kader as $item)
            <tr>
                <td class="px-4 py-3 font-semibold text-slate-900">{{ $item->user->name }}</td>
                <td class="hidden px-4 py-3 text-slate-600 md:table-cell">{{ $item->user->email }}</td>
                <td class="px-4 py-3 text-slate-600">{{ $item->posyandu->nama }}</td>
                <td class="hidden px-4 py-3 text-slate-600 md:table-cell">{{ $item->telepon }}</td>
                <td class="px-4 py-3">
                    <span @class([
                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                        'bg-emerald-100 text-emerald-800' => $item->isAktif(),
                        'bg-slate-200 text-slate-700' => ! $item->isAktif(),
                    ])>
                        {{ $item->isAktif() ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex justify-end gap-2">
                        <x-tombol :href="route('admin.kader.edit', $item)" varian="sekunder" ukuran="kecil">Ubah</x-tombol>
                        <x-hapus :action="route('admin.kader.destroy', $item)" :nama="'akun kader '.$item->user->name" />
                    </div>
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
