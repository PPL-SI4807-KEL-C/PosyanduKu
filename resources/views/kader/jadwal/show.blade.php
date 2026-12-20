@extends('layouts.app')

@section('title', 'Detail Jadwal Kegiatan')

@section('content')
    <div class="mb-4">
        <nav class="mb-2 text-xs text-slate-500">
            <a href="{{ route('kader.jadwal.index') }}" class="hover:text-emerald-700 hover:underline">Jadwal Kegiatan</a>
            <span class="mx-1">/</span>
            <span>Detail</span>
        </nav>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Detail Jadwal Kegiatan</h1>
            <div class="flex items-center gap-2">
                @if ($jadwal->isBisaDiedit())
                    <x-tombol :href="route('kader.jadwal.edit', $jadwal)" varian="sekunder">
                        Ubah / Jadwalkan Ulang
                    </x-tombol>
                    <x-hapus :action="route('kader.jadwal.destroy', $jadwal)"
                             :nama="'kegiatan pada '.$jadwal->tanggal->translatedFormat('d/m/Y')"
                             label="Batalkan / Hapus"
                             pesan="Apakah Anda yakin ingin membatalkan atau menghapus jadwal kegiatan ini?" />
                @elseif ($jadwal->isDibatalkan())
                    <x-hapus :action="route('kader.jadwal.destroy', $jadwal)"
                             :nama="'kegiatan pada '.$jadwal->tanggal->translatedFormat('d/m/Y')"
                             label="Hapus Permanen"
                             pesan="Hapus permanen jadwal kegiatan yang sudah dibatalkan ini?" />
                @endif
                <x-tombol :href="route('kader.jadwal.index')" varian="sekunder">
                    Kembali
                </x-tombol>
            </div>
        </div>
    </div>

    <div class="space-y-4">
        <x-kartu judul="Informasi Kegiatan">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-3 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium text-slate-500">Tanggal Pelaksanaan</dt>
                    <dd class="mt-0.5 text-sm font-semibold text-slate-900">
                        {{ $jadwal->tanggal->translatedFormat('l, d F Y') }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-500">Waktu / Jam</dt>
                    <dd class="mt-0.5 text-sm font-semibold text-slate-900">
                        Pukul {{ $jadwal->jam_formatted }} WIB
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-500">Status Agenda</dt>
                    <dd class="mt-0.5">
                        @if ($jadwal->isDibatalkan())
                            <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-800">
                                Dibatalkan
                            </span>
                        @elseif ($jadwal->isSelesai())
                            <span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                Selesai
                            </span>
                        @else
                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                Dijadwalkan
                            </span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-500">Posyandu Penyelenggara</dt>
                    <dd class="mt-0.5 text-sm text-slate-800">
                        {{ $jadwal->posyandu?->nama ?? 'Posyandu Terkait' }}
                        @if ($jadwal->posyandu?->wilayah)
                            <span class="text-xs text-slate-500">({{ $jadwal->posyandu->wilayah }})</span>
                        @endif
                    </dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium text-slate-500">Lokasi Tempat Pelaksanaan</dt>
                    <dd class="mt-0.5 text-sm text-slate-800">
                        {{ $jadwal->lokasi }}
                    </dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium text-slate-500">Rencana & Agenda Kegiatan</dt>
                    <dd class="mt-1 whitespace-pre-line rounded-lg bg-slate-50 p-3 text-sm text-slate-800">
                        {{ $jadwal->kegiatan }}
                    </dd>
                </div>
            </dl>
        </x-kartu>
    </div>
@endsection

