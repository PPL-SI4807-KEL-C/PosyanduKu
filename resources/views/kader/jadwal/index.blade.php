@extends('layouts.app')

@section('title', 'Kelola Jadwal Kegiatan')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Jadwal Kegiatan Posyandu</h1>
            @if ($posyandu)
                <p class="text-sm text-slate-600">{{ $posyandu->nama }} &middot; {{ $posyandu->wilayah }}</p>
            @endif
        </div>

        <x-tombol :href="route('kader.jadwal.create')">
            + Tambah Jadwal
        </x-tombol>
    </div>

    {{-- Filter Status dan Pencarian --}}
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('kader.jadwal.index', array_filter(['cari' => $cari])) }}"
               @class([
                   'rounded-full border px-3 py-1 text-xs font-medium',
                   'border-emerald-600 bg-emerald-600 text-white' => $statusAktif === '',
                   'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $statusAktif !== '',
               ])>
                Semua
            </a>
            <a href="{{ route('kader.jadwal.index', array_filter(['status' => \App\Models\JadwalPosyandu::STATUS_DIJADWALKAN, 'cari' => $cari])) }}"
               @class([
                   'rounded-full border px-3 py-1 text-xs font-medium',
                   'border-emerald-600 bg-emerald-600 text-white' => $statusAktif === \App\Models\JadwalPosyandu::STATUS_DIJADWALKAN,
                   'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $statusAktif !== \App\Models\JadwalPosyandu::STATUS_DIJADWALKAN,
               ])>
                Dijadwalkan
            </a>
            <a href="{{ route('kader.jadwal.index', array_filter(['status' => \App\Models\JadwalPosyandu::STATUS_DIBATALKAN, 'cari' => $cari])) }}"
               @class([
                   'rounded-full border px-3 py-1 text-xs font-medium',
                   'border-emerald-600 bg-emerald-600 text-white' => $statusAktif === \App\Models\JadwalPosyandu::STATUS_DIBATALKAN,
                   'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $statusAktif !== \App\Models\JadwalPosyandu::STATUS_DIBATALKAN,
               ])>
                Dibatalkan
            </a>
        </div>

        <form method="GET" action="{{ route('kader.jadwal.index') }}" class="flex items-center gap-2">
            @if ($statusAktif !== '')
                <input type="hidden" name="status" value="{{ $statusAktif }}">
            @endif
            <input type="text" name="cari" value="{{ $cari }}"
                   placeholder="Cari kegiatan / lokasi..."
                   class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 shadow-xs text-xs focus:border-emerald-600 focus:outline-none sm:w-56">
            <x-tombol type="submit" ukuran="kecil" varian="sekunder">
                Cari
            </x-tombol>
            @if ($cari !== '' || $statusAktif !== '')
                <a href="{{ route('kader.jadwal.index') }}" class="text-xs text-slate-500 hover:text-slate-800 hover:underline">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Tabel Jadwal Kegiatan --}}
    <x-tabel :data="$jadwal"
             :kolom="['Tanggal & Waktu', 'Kegiatan & Lokasi', 'Status', ['label' => '', 'kelas' => 'text-right']]"
             kosong="Belum ada jadwal kegiatan posyandu.">
        @foreach ($jadwal as $item)
            <tr class="hover:bg-slate-50">
                <td class="whitespace-nowrap px-4 py-3 align-top font-medium">
                    <div>{{ $item->tanggal->translatedFormat('l, d F Y') }}</div>
                    <div class="text-xs text-slate-500">Pukul {{ $item->jam_formatted }} WIB</div>
                </td>
                <td class="px-4 py-3 align-top">
                    <a href="{{ route('kader.jadwal.show', $item) }}" class="font-medium text-slate-800 hover:text-emerald-700 hover:underline">
                        {{ $item->kegiatan }}
                    </a>
                    <div class="mt-0.5 flex items-center gap-1 text-xs text-slate-500">
                        <svg class="h-3.5 w-3.5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span>{{ $item->lokasi }}</span>
                    </div>
                </td>
                <td class="whitespace-nowrap px-4 py-3 align-top">
                    @if ($item->isDibatalkan())
                        <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">
                            Dibatalkan
                        </span>
                    @elseif ($item->isSelesai())
                        <span class="rounded-full bg-slate-200 px-2 py-0.5 text-xs font-medium text-slate-700">
                            Selesai
                        </span>
                    @else
                        <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800">
                            Dijadwalkan
                        </span>
                    @endif
                </td>
                <td class="whitespace-nowrap px-4 py-3 align-top text-right">
                    <div class="flex items-center justify-end gap-1.5">
                        <a href="{{ route('kader.jadwal.show', $item) }}"
                           class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 shadow-xs transition hover:bg-slate-50">
                            Detail
                        </a>

                        @if ($item->isBisaDiedit())
                            <a href="{{ route('kader.jadwal.edit', $item) }}"
                               class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 shadow-xs transition hover:bg-slate-50">
                                Ubah
                            </a>
                            <x-hapus :action="route('kader.jadwal.destroy', $item)"
                                     :nama="'kegiatan pada '.$item->tanggal->translatedFormat('d/m/Y')"
                                     label="Batalkan / Hapus"
                                     pesan="Apakah Anda yakin ingin membatalkan atau menghapus jadwal kegiatan ini?" />
                        @elseif ($item->isDibatalkan())
                            <x-hapus :action="route('kader.jadwal.destroy', $item)"
                                     :nama="'kegiatan pada '.$item->tanggal->translatedFormat('d/m/Y')"
                                     label="Hapus"
                                     pesan="Hapus permanen jadwal kegiatan yang sudah dibatalkan ini?" />
                        @else
                            <span class="px-2 py-1 text-xs italic text-slate-400">Tidak dapat diubah</span>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection

