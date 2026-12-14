@extends('layouts.app')

@section('title', 'Akun Kader')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Akun Kader</h1>

        <x-tombol :href="route('admin.kader.create')">Tambah Kader</x-tombol>
    </div>

    <form method="GET" action="{{ route('admin.kader.index') }}" class="mb-4 flex flex-wrap gap-2">
        <label for="posyandu" class="sr-only">Posyandu</label>
        <select id="posyandu" name="posyandu"
                class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
            <option value="">Semua posyandu</option>
            @foreach ($daftarPosyandu as $pilihan)
                <option value="{{ $pilihan->id }}" @selected($posyanduId === $pilihan->id)>{{ $pilihan->nama }}</option>
            @endforeach
        </select>

        <label for="cari" class="sr-only">Cari nama atau email</label>
        <input type="search" id="cari" name="cari" value="{{ $cari }}" placeholder="Cari nama atau email"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">

        <x-tombol varian="sekunder">Tampilkan</x-tombol>
    </form>

    <x-tabel :data="$kader"
             :kolom="['Nama', ['label' => 'Email', 'kelas' => 'hidden md:table-cell'], 'Posyandu', ['label' => 'Telepon', 'kelas' => 'hidden md:table-cell'], 'Status', '']"
             kosong="Belum ada akun kader.">
        @foreach ($kader as $item)
            <tr>
                <td class="px-4 py-2 font-medium">{{ $item->user->name }}</td>
                <td class="hidden px-4 py-2 md:table-cell">{{ $item->user->email }}</td>
                <td class="px-4 py-2">{{ $item->posyandu->nama }}</td>
                <td class="hidden px-4 py-2 md:table-cell">{{ $item->telepon }}</td>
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
                        <x-tombol :href="route('admin.kader.edit', $item)" varian="sekunder" ukuran="kecil">Ubah</x-tombol>
                        <x-hapus :action="route('admin.kader.destroy', $item)" :nama="'akun kader '.$item->user->name" />
                    </div>
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
