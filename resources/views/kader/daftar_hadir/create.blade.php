@extends('layouts.app')

@section('title', 'Catat Daftar Hadir Kegiatan')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold">Catat Daftar Hadir Kegiatan</h1>
            <p class="text-sm text-slate-600">
                Pilih jadwal kegiatan lalu catat kehadiran balita di posyandu Anda. Status RSVP orang tua ditampilkan sebagai referensi.
            </p>
        </div>

        <x-tombol :href="route('kader.daftar-hadir.index')" varian="sekunder">
            Kembali ke Daftar
        </x-tombol>
    </div>

    {{-- Pemilih Jadwal Kegiatan --}}
    <x-kartu judul="1. Pilih Jadwal Kegiatan Posyandu" class="mb-5">
        @if ($jadwalList->isEmpty())
            <p class="text-sm text-slate-600">
                Belum ada jadwal kegiatan posyandu yang berstatus Dijadwalkan. Silakan buat jadwal kegiatan terlebih dahulu.
            </p>
        @else
            <form method="GET" action="{{ route('kader.daftar-hadir.create') }}" class="flex flex-wrap items-end gap-3">
                <div class="min-w-[260px] flex-1">
                    <label for="jadwal_id_filter" class="mb-1 block text-xs font-medium text-slate-700">
                        Jadwal Kegiatan
                    </label>
                    <select id="jadwal_id_filter"
                            name="jadwal_id"
                            onchange="this.form.submit()"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                        @foreach ($jadwalList as $jadwal)
                            <option value="{{ $jadwal->id }}" @selected($selectedJadwalId === $jadwal->id)>
                                {{ $jadwal->tanggal->translatedFormat('d M Y') }} ({{ $jadwal->jam_formatted }} WIB) &mdash; {{ $jadwal->kegiatan }} ({{ $jadwal->lokasi }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <x-tombol tipe="submit" varian="sekunder">Muat Jadwal</x-tombol>
            </form>
        @endif
    </x-kartu>

    @if ($jadwalDipilih)
        {{-- Form Batch Presensi Balita --}}
        <x-kartu judul="2. Presensi Balita: {{ $jadwalDipilih->kegiatan }} ({{ $jadwalDipilih->tanggal->translatedFormat('d M Y') }})">
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-semibold">Periksa kembali input presensi Anda:</p>
                    <ul class="mt-1 list-disc pl-5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($daftarBalita->isEmpty())
                <p class="text-sm text-slate-600">Belum ada balita aktif yang terdaftar di posyandu ini.</p>
            @else
                <form method="POST" action="{{ route('kader.daftar-hadir.store') }}">
                    @csrf
                    <input type="hidden" name="jadwal_id" value="{{ $jadwalDipilih->id }}">

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                                <tr>
                                    <th class="px-4 py-3">Nama Balita & Orang Tua</th>
                                    <th class="px-4 py-3">Konfirmasi RSVP</th>
                                    <th class="px-4 py-3">Kehadiran Aktual</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach ($daftarBalita as $balita)
                                    @php
                                        $rsvp = $rsvpByBalita->get($balita->id);
                                        $sudahHadir = $hadirByBalita->get($balita->id);
                                        $nilaiLama = old("presensi.{$balita->id}", '');
                                    @endphp
                                    <tr class="hover:bg-slate-50/80">
                                        <td class="px-4 py-3">
                                            <div class="font-medium text-slate-900">{{ $balita->nama }}</div>
                                            <div class="text-xs text-slate-500">
                                                Orang Tua: {{ $balita->orangTua?->user?->name ?? '-' }}
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3">
                                            @if ($rsvp)
                                                @if ($rsvp->isHadir())
                                                    <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800">
                                                        RSVP: Hadir
                                                    </span>
                                                @else
                                                    <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-medium text-rose-800">
                                                        RSVP: Tidak Hadir
                                                    </span>
                                                @endif
                                                @if ($rsvp->catatan)
                                                    <div class="mt-1 max-w-xs truncate text-xs text-slate-500" title="{{ $rsvp->catatan }}">
                                                        "{{ $rsvp->catatan }}"
                                                    </div>
                                                @endif
                                            @else
                                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">
                                                    Belum Konfirmasi
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            @if ($sudahHadir)
                                                <div class="flex flex-wrap items-center gap-2">
                                                    @if ($sudahHadir->hadir)
                                                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                                            Tercatat: Hadir
                                                        </span>
                                                    @else
                                                        <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800">
                                                            Tercatat: Tidak Hadir
                                                        </span>
                                                    @endif
                                                    <a href="{{ route('kader.daftar-hadir.edit', $sudahHadir->id) }}"
                                                       class="text-xs font-medium text-emerald-700 underline hover:text-emerald-900">
                                                        Ubah
                                                    </a>
                                                </div>
                                            @else
                                                <div class="flex flex-wrap items-center gap-3">
                                                    <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs font-medium text-emerald-800">
                                                        <input type="radio"
                                                               id="hadir-{{ $balita->id }}"
                                                               name="presensi[{{ $balita->id }}]"
                                                               value="1"
                                                               @checked($nilaiLama === '1')
                                                               class="h-4 w-4 border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                                        Hadir
                                                    </label>
                                                    <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs font-medium text-rose-800">
                                                        <input type="radio"
                                                               id="tidak-hadir-{{ $balita->id }}"
                                                               name="presensi[{{ $balita->id }}]"
                                                               value="0"
                                                               @checked($nilaiLama === '0')
                                                               class="h-4 w-4 border-slate-300 text-rose-600 focus:ring-rose-500">
                                                        Tidak Hadir
                                                    </label>
                                                    <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs text-slate-500">
                                                        <input type="radio"
                                                               name="presensi[{{ $balita->id }}]"
                                                               value=""
                                                               @checked($nilaiLama === '')
                                                               class="h-4 w-4 border-slate-300 text-slate-400 focus:ring-slate-400">
                                                        Lewati
                                                    </label>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($hadirByBalita->count() < $daftarBalita->count())
                        <div class="mt-5 flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                            <x-tombol :href="route('kader.daftar-hadir.show', $jadwalDipilih->id)" varian="sekunder">
                                Lihat Rekap Jadwal
                            </x-tombol>
                            <x-tombol tipe="submit">
                                Simpan Daftar Hadir
                            </x-tombol>
                        </div>
                    @else
                        <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800">
                            Seluruh balita aktif pada jadwal ini sudah tercatat kehadirannya. Gunakan tombol <strong>Ubah</strong> jika ingin memperbarui status kehadiran.
                        </div>
                    @endif
                </form>
            @endif
        </x-kartu>
    @endif
@endsection
