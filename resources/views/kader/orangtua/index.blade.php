@extends('layouts.app')

@section('title', 'Data Orang Tua / Wali')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold">Data Orang Tua / Wali</h1>
            <p class="text-sm text-slate-600">Lengkapi data keluarga dan verifikasi akun orang tua yang mendaftar di posyandu Anda.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('kader.orang-tua.index') }}" class="mb-4 flex flex-wrap gap-2">
        <label for="status" class="sr-only">Status Verifikasi</label>
        <select id="status" name="status"
                class="rounded border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
            <option value="">Semua status</option>
            <option value="menunggu" @selected($status === 'menunggu')>Menunggu verifikasi</option>
            <option value="terverifikasi" @selected($status === 'terverifikasi')>Terverifikasi</option>
            <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
        </select>

        <label for="cari" class="sr-only">Cari nama, email, atau telepon</label>
        <input type="search" id="cari" name="cari" value="{{ $cari }}" placeholder="Cari nama, email, atau telepon"
               class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">

        <x-tombol varian="sekunder">Tampilkan</x-tombol>
    </form>

    <x-tabel :data="$daftarOrangTua"
             :kolom="[
                 'Nama Orang Tua',
                 ['label' => 'Kontak', 'kelas' => 'hidden md:table-cell'],
                 ['label' => 'Alamat', 'kelas' => 'hidden lg:table-cell'],
                 'Status',
                 ''
             ]"
             kosong="Belum ada data orang tua yang terdaftar di posyandu ini.">
        @foreach ($daftarOrangTua as $item)
            <tr>
                <td class="px-4 py-2">
                    <div class="font-medium">{{ $item->user->name }}</div>
                    <div class="text-xs text-slate-500">{{ $item->user->email }}</div>
                    <div class="text-xs text-slate-500 md:hidden">{{ $item->telepon ?? 'Telepon belum diisi' }}</div>
                </td>
                <td class="hidden px-4 py-2 md:table-cell">
                    {{ $item->telepon ?: 'Belum diisi' }}
                </td>
                <td class="hidden px-4 py-2 lg:table-cell">
                    <span class="line-clamp-2 max-w-xs text-slate-600">{{ $item->alamat ?: 'Belum diisi' }}</span>
                </td>
                <td class="px-4 py-2">
                    <span @class([
                        'inline-block rounded-full px-2 py-0.5 text-xs font-medium',
                        'bg-amber-100 text-amber-800' => $item->isMenunggu(),
                        'bg-emerald-100 text-emerald-800' => $item->isTerverifikasi(),
                        'bg-rose-100 text-rose-800' => $item->isDitolak(),
                    ])>
                        @if ($item->isMenunggu())
                            Menunggu
                        @elseif ($item->isTerverifikasi())
                            Terverifikasi
                        @else
                            Ditolak
                        @endif
                    </span>
                    @if ($item->isDitolak() && $item->alasan_penolakan)
                        <p class="mt-1 max-w-[12rem] text-xs text-rose-700">Alasan: {{ $item->alasan_penolakan }}</p>
                    @endif
                </td>
                <td class="px-4 py-2">
                    <div class="flex flex-wrap justify-end gap-2">
                        <x-tombol :href="route('kader.orang-tua.show', $item)" varian="sekunder" ukuran="kecil">Detail & Verifikasi</x-tombol>
                        <x-tombol :href="route('kader.orang-tua.edit', $item)" varian="sekunder" ukuran="kecil">Ubah</x-tombol>
                        <x-hapus :action="route('kader.orang-tua.destroy', $item)" :nama="'data orang tua '.$item->user->name" />
                    </div>
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection