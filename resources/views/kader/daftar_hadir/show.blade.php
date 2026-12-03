@extends('layouts.app')

@section('title', 'Detail Daftar Hadir Kegiatan')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold">Detail Daftar Hadir: {{ $jadwal->kegiatan }}</h1>
            <p class="text-sm text-slate-600">
                {{ $jadwal->tanggal->translatedFormat('d M Y') }} &middot; {{ $jadwal->jam_formatted }} WIB &middot; {{ $jadwal->lokasi }}
                ({{ $jadwal->posyandu->nama ?? 'Posyandu' }})
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if (! $jadwal->isDibatalkan())
                <x-tombol :href="route('kader.daftar-hadir.create', ['jadwal_id' => $jadwal->id])">
                    + Catat Presensi
                </x-tombol>
            @endif
            <x-tombol :href="route('kader.daftar-hadir.index')" varian="sekunder">
                Kembali ke Rekap
            </x-tombol>
        </div>
    </div>

    {{-- Ringkasan Metrik Kehadiran --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-xs font-medium text-slate-500">Total Sasaran Balita</div>
            <div class="mt-1 text-2xl font-bold text-slate-900">{{ $totalBalita }}</div>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 shadow-sm">
            <div class="text-xs font-medium text-emerald-700">Hadir Aktual</div>
            <div class="mt-1 text-2xl font-bold text-emerald-800">{{ $daftarHadir->count() }}</div>
        </div>
        <div class="rounded-xl border border-rose-200 bg-rose-50/70 p-4 shadow-sm">
            <div class="text-xs font-medium text-rose-700">Tidak Hadir Aktual</div>
            <div class="mt-1 text-2xl font-bold text-rose-800">{{ $daftarTidakHadir->count() }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 shadow-sm">
            <div class="text-xs font-medium text-slate-600">Belum Dicatat</div>
            <div class="mt-1 text-2xl font-bold text-slate-800">{{ $daftarBelumDicatat->count() }}</div>
        </div>
    </div>

    {{-- Daftar Balita yang Sudah Dicatat --}}
    <x-kartu judul="Daftar Kehadiran Balita Tercatat" class="mb-6">
        <x-tabel :data="$semuaDaftarHadir"
                 :kolom="['Balita & Orang Tua', 'Status RSVP', 'Status Kehadiran', 'Dicatat Oleh', ['label' => '', 'kelas' => 'text-right']]"
                 kosong="Belum ada catatan daftar hadir balita untuk jadwal ini.">
            @foreach ($semuaDaftarHadir as $item)
                @php
                    $rsvp = $rsvpByBalita->get($item->balita_id);
                @endphp
                <tr class="hover:bg-slate-50/80">
                    <td class="px-4 py-3">
                        <div class="font-medium text-slate-900">{{ $item->balita?->nama ?? '-' }}</div>
                        <div class="text-xs text-slate-500">
                            Orang Tua: {{ $item->balita?->orangTua?->user?->name ?? '-' }}
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        @if ($rsvp)
                            @if ($rsvp->isHadir())
                                <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                    RSVP: Hadir
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-medium text-rose-700">
                                    RSVP: Tidak Hadir
                                </span>
                            @endif
                        @else
                            <span class="text-xs text-slate-400">Belum Konfirmasi</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        @if ($item->hadir)
                            <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                Hadir
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800">
                                Tidak Hadir
                            </span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-600">
                        <div>{{ $item->kader?->user?->name ?? '-' }}</div>
                        <div class="text-slate-400">{{ $item->updated_at?->translatedFormat('d M Y, H:i') }}</div>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <div class="inline-flex items-center justify-end gap-2">
                            <a href="{{ route('kader.daftar-hadir.edit', $item->id) }}"
                               class="rounded-md border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                Ubah
                            </a>
                            <x-hapus :action="route('kader.daftar-hadir.destroy', $item->id)"
                                     label="Hapus"
                                     :nama="$item->balita?->nama"
                                     pesan="Yakin ingin menghapus catatan kehadiran balita {{ $item->balita?->nama ?? '' }} pada jadwal ini?" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-tabel>
    </x-kartu>

    {{-- Daftar Balita yang Belum Dicatat --}}
    <x-kartu judul="Balita Belum Dicatat Kehadirannya">
        <x-tabel :data="$daftarBelumDicatat"
                 :kolom="['Nama Balita', 'Orang Tua', 'Status RSVP', ['label' => '', 'kelas' => 'text-right']]"
                 kosong="Semua balita aktif pada jadwal ini sudah dicatat kehadirannya.">
            @foreach ($daftarBelumDicatat as $balita)
                @php
                    $rsvp = $rsvpByBalita->get($balita->id);
                @endphp
                <tr class="hover:bg-slate-50/80">
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $balita->nama }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $balita->orangTua?->user?->name ?? '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        @if ($rsvp)
                            @if ($rsvp->isHadir())
                                <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                    RSVP: Hadir
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-medium text-rose-700">
                                    RSVP: Tidak Hadir
                                </span>
                            @endif
                        @else
                            <span class="text-xs text-slate-400">Belum Konfirmasi</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        @if (! $jadwal->isDibatalkan())
                            <a href="{{ route('kader.daftar-hadir.create', ['jadwal_id' => $jadwal->id]) }}"
                               class="rounded-md border border-emerald-300 bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-800 hover:bg-emerald-100">
                                Catat Sekarang
                            </a>
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-tabel>
    </x-kartu>
@endsection
