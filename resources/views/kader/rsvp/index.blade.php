@extends('layouts.app')

@section('title', 'Rekap RSVP Kehadiran')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold">Rekap RSVP Kehadiran</h1>
            @if ($posyandu)
                <p class="text-sm text-slate-600">{{ $posyandu->nama }} &middot; {{ $posyandu->wilayah }}</p>
            @endif
        </div>

        <x-tombol :href="route('kader.jadwal.index')" varian="sekunder">
            Kelola Jadwal Kegiatan
        </x-tombol>
    </div>

    {{-- Filter Status dan Pencarian --}}
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('kader.rsvp.index', array_filter(['cari' => $cari])) }}"
               @class([
                   'rounded-full border px-3 py-1 text-xs font-medium',
                   'border-emerald-600 bg-emerald-600 text-white' => $statusAktif === '',
                   'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $statusAktif !== '',
               ])>
                Semua Jadwal
            </a>
            <a href="{{ route('kader.rsvp.index', array_filter(['status' => \App\Models\JadwalPosyandu::STATUS_DIJADWALKAN, 'cari' => $cari])) }}"
               @class([
                   'rounded-full border px-3 py-1 text-xs font-medium',
                   'border-emerald-600 bg-emerald-600 text-white' => $statusAktif === \App\Models\JadwalPosyandu::STATUS_DIJADWALKAN,
                   'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $statusAktif !== \App\Models\JadwalPosyandu::STATUS_DIJADWALKAN,
               ])>
                Dijadwalkan
            </a>
            <a href="{{ route('kader.rsvp.index', array_filter(['status' => \App\Models\JadwalPosyandu::STATUS_DIBATALKAN, 'cari' => $cari])) }}"
               @class([
                   'rounded-full border px-3 py-1 text-xs font-medium',
                   'border-emerald-600 bg-emerald-600 text-white' => $statusAktif === \App\Models\JadwalPosyandu::STATUS_DIBATALKAN,
                   'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $statusAktif !== \App\Models\JadwalPosyandu::STATUS_DIBATALKAN,
               ])>
                Dibatalkan
            </a>
        </div>

        <form method="GET" action="{{ route('kader.rsvp.index') }}" class="flex items-center gap-2">
            @if ($statusAktif !== '')
                <input type="hidden" name="status" value="{{ $statusAktif }}">
            @endif
            <input type="text" name="cari" value="{{ $cari }}"
                   placeholder="Cari kegiatan / lokasi..."
                   class="rounded border border-slate-300 px-3 py-1.5 text-xs focus:border-emerald-600 focus:outline-none sm:w-56">
            <x-tombol type="submit" ukuran="kecil" varian="sekunder">
                Cari
            </x-tombol>
            @if ($cari !== '' || $statusAktif !== '')
                <a href="{{ route('kader.rsvp.index') }}" class="text-xs text-slate-500 hover:text-slate-800 hover:underline">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Tabel Rekap RSVP per Agenda --}}
    <x-kartu judul="Rekap Kehadiran Peserta per Agenda Kegiatan">
        <x-tabel :data="$jadwalList"
                 :kolom="['Tanggal & Waktu', 'Kegiatan & Lokasi', ['label' => 'Hadir', 'kelas' => 'text-center'], ['label' => 'Tidak Hadir', 'kelas' => 'text-center'], ['label' => 'Belum Konfirmasi', 'kelas' => 'text-center'], 'Status', ['label' => '', 'kelas' => 'text-right']]"
                 kosong="Belum ada agenda kegiatan posyandu.">
            @foreach ($jadwalList as $item)
                <tr class="hover:bg-slate-50/80">
                    <td class="whitespace-nowrap px-4 py-3.5">
                        <div class="font-medium text-slate-900">{{ $item->tanggal->translatedFormat('d M Y') }}</div>
                        <div class="text-xs text-slate-500">Pukul {{ $item->jam_formatted }} WIB</div>
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="font-medium text-slate-900">{{ $item->deskripsi_kegiatan }}</div>
                        <div class="text-xs text-slate-500">{{ $item->lokasi }}</div>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3.5 text-center">
                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-800">
                            {{ $item->jumlah_hadir }} Balita
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3.5 text-center">
                        <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-bold text-rose-800">
                            {{ $item->jumlah_tidak_hadir }} Balita
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3.5 text-center">
                        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800">
                            {{ $item->jumlah_belum_konfirmasi }} Balita
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3.5">
                        @if ($item->isDijadwalkan())
                            <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-semibold text-blue-800">
                                Dijadwalkan
                            </span>
                        @elseif ($item->isSelesai())
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-800">
                                Selesai
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800">
                                Dibatalkan
                            </span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3.5 text-right text-xs">
                        <a href="{{ route('kader.rsvp.show', $item) }}"
                           class="rounded border border-slate-300 bg-white px-2.5 py-1 text-xs text-slate-700 hover:bg-slate-50">
                            Lihat Rincian &rarr;
                        </a>
                    </td>
                </tr>
            @endforeach
        </x-tabel>
    </x-kartu>
@endsection
