@extends('layouts.app')

@section('title', 'Kelola Daftar Hadir Kegiatan')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold">Kelola Daftar Hadir Kegiatan</h1>
            @if ($posyandu)
                <p class="text-sm text-slate-600">{{ $posyandu->nama }} &middot; {{ $posyandu->wilayah }}</p>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <x-tombol :href="route('kader.jadwal.index')" varian="sekunder">
                Jadwal Kegiatan
            </x-tombol>
            <x-tombol :href="route('kader.daftar-hadir.create')">
                + Catat Daftar Hadir
            </x-tombol>
        </div>
    </div>

    {{-- Filter Status dan Pencarian --}}
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('kader.daftar-hadir.index', array_filter(['cari' => $cari])) }}"
               @class([
                   'rounded-full border px-3 py-1 text-xs font-medium',
                   'border-emerald-600 bg-emerald-600 text-white' => $statusAktif === '',
                   'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $statusAktif !== '',
               ])>
                Semua Jadwal
            </a>
            <a href="{{ route('kader.daftar-hadir.index', array_filter(['status' => \App\Models\JadwalPosyandu::STATUS_DIJADWALKAN, 'cari' => $cari])) }}"
               @class([
                   'rounded-full border px-3 py-1 text-xs font-medium',
                   'border-emerald-600 bg-emerald-600 text-white' => $statusAktif === \App\Models\JadwalPosyandu::STATUS_DIJADWALKAN,
                   'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $statusAktif !== \App\Models\JadwalPosyandu::STATUS_DIJADWALKAN,
               ])>
                Dijadwalkan
            </a>
            <a href="{{ route('kader.daftar-hadir.index', array_filter(['status' => \App\Models\JadwalPosyandu::STATUS_DIBATALKAN, 'cari' => $cari])) }}"
               @class([
                   'rounded-full border px-3 py-1 text-xs font-medium',
                   'border-emerald-600 bg-emerald-600 text-white' => $statusAktif === \App\Models\JadwalPosyandu::STATUS_DIBATALKAN,
                   'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $statusAktif !== \App\Models\JadwalPosyandu::STATUS_DIBATALKAN,
               ])>
                Dibatalkan
            </a>
        </div>

        <form method="GET" action="{{ route('kader.daftar-hadir.index') }}" class="flex items-center gap-2">
            @if ($statusAktif !== '')
                <input type="hidden" name="status" value="{{ $statusAktif }}">
            @endif
            <input type="text"
                   name="cari"
                   value="{{ $cari }}"
                   placeholder="Cari kegiatan atau lokasi..."
                   class="w-56 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-emerald-500 focus:outline-none">
            <x-tombol tipe="submit" varian="sekunder">Cari</x-tombol>
            @if ($cari !== '')
                <a href="{{ route('kader.daftar-hadir.index', array_filter(['status' => $statusAktif])) }}"
                   class="text-xs text-slate-500 hover:text-slate-700">Reset</a>
            @endif
        </form>
    </div>

    {{-- Tabel Rekap Daftar Hadir per Jadwal --}}
    <x-kartu judul="Rekap Daftar Hadir per Jadwal ({{ $totalBalitaPosyandu }} Balita Aktif)">
        <x-tabel :data="$jadwalList"
                 :kolom="['Tanggal & Waktu', 'Kegiatan & Lokasi', 'Hadir', 'Tidak Hadir', 'Belum Dicatat', ['label' => '', 'kelas' => 'text-right']]"
                 kosong="Belum ada jadwal kegiatan posyandu yang tersedia.">
            @foreach ($jadwalList as $jadwal)
                <tr class="hover:bg-slate-50/80">
                    <td class="whitespace-nowrap px-4 py-3 text-slate-700">
                        <div class="font-medium">{{ $jadwal->tanggal->translatedFormat('d M Y') }}</div>
                        <div class="text-xs text-slate-500">{{ $jadwal->jam_formatted }} WIB</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-slate-900">{{ $jadwal->kegiatan }}</div>
                        <div class="text-xs text-slate-500">{{ $jadwal->lokasi }}</div>
                        <div class="mt-1 flex flex-wrap items-center gap-1.5">
                            @if ($jadwal->isDibatalkan())
                                <span class="inline-flex rounded-full bg-rose-100 px-2 py-0.5 text-[11px] font-medium text-rose-800">
                                    Dibatalkan
                                </span>
                            @endif
                            <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600">
                                RSVP Hadir: {{ $jadwal->jumlah_rsvp_hadir }}
                            </span>
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                            {{ $jadwal->jumlah_hadir }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800">
                            {{ $jadwal->jumlah_tidak_hadir }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                            {{ $jadwal->jumlah_belum_dicatat }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <div class="inline-flex items-center justify-end gap-2">
                            @if (! $jadwal->isDibatalkan())
                                <a href="{{ route('kader.daftar-hadir.create', ['jadwal_id' => $jadwal->id]) }}"
                                   class="rounded-md border border-emerald-300 bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-800 hover:bg-emerald-100">
                                    Catat Presensi
                                </a>
                            @endif
                            <a href="{{ route('kader.daftar-hadir.show', $jadwal->id) }}"
                               class="rounded-md border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                Lihat Detail
                            </a>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-tabel>
    </x-kartu>
@endsection
