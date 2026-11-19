@extends('layouts.app')

@section('title', 'Jadwal & RSVP Kehadiran')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold">Jadwal & RSVP Kehadiran</h1>
            <p class="text-sm text-slate-600">
                Konfirmasi kehadiran balita Anda untuk kegiatan penimbangan dan pemeriksaan di
                <span class="font-medium text-emerald-800">{{ $posyandu->nama ?? 'Posyandu' }}</span>.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <x-tombol :href="route('orang-tua.jadwal.index')" varian="sekunder">
                Lihat Agenda Kegiatan
            </x-tombol>
            <x-tombol :href="route('orang-tua.rsvp.create')">
                + Konfirmasi Kehadiran (RSVP)
            </x-tombol>
        </div>
    </div>

    {{-- Panduan Batas H-1 --}}
    <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50/70 p-4 text-xs text-amber-900 sm:text-sm">
        <div class="flex items-start gap-2.5">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <div>
                <p class="font-semibold">Ketentuan Batas Konfirmasi (H-1):</p>
                <p class="mt-0.5 text-amber-800">
                    Konfirmasi status kehadiran, perubahan, dan pembatalan RSVP hanya dapat dilakukan <strong>paling lambat H-1</strong> (sehari sebelum hari pelaksanaan kegiatan pukul 23:59 WIB). Pada hari H atau setelahnya, data terkunci agar kader dapat mempersiapkan logistik dan kuota pelayanan.
                </p>
            </div>
        </div>
    </div>

    {{-- Daftar Riwayat RSVP --}}
    <x-kartu judul="Daftar Konfirmasi Kehadiran Balita Anda">
        <x-tabel :data="$riwayatRsvp"
                 :kolom="['Balita', 'Kegiatan & Tanggal', 'Status RSVP', 'Catatan', ['label' => '', 'kelas' => 'text-right']]"
                 kosong="Belum ada konfirmasi kehadiran (RSVP) yang dibuat.">
            @foreach ($riwayatRsvp as $rsvp)
                <tr class="hover:bg-slate-50">
                    <td class="whitespace-nowrap px-4 py-3 align-top font-medium">
                        <div class="font-medium text-slate-900">{{ $rsvp->balita->nama ?? '-' }}</div>
                        <div class="text-xs text-slate-500">
                            {{ $rsvp->balita?->jenis_kelamin === 'L' ? 'Laki-laki' : ($rsvp->balita?->jenis_kelamin === 'P' ? 'Perempuan' : '') }}
                        </div>
                    </td>
                    <td class="px-4 py-3 align-top">
                        <div class="font-medium text-slate-900">{{ $rsvp->jadwal->deskripsi_kegiatan ?? 'Kegiatan Posyandu' }}</div>
                        <div class="text-xs text-slate-600">
                            {{ $rsvp->jadwal?->tanggal?->translatedFormat('d F Y') ?? '-' }} &middot; {{ $rsvp->jadwal?->jam_formatted ?? '-' }} WIB
                        </div>
                        <div class="text-xs text-slate-500">
                            Lokasi: {{ $rsvp->jadwal->lokasi ?? '-' }}
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 align-top">
                        @if ($rsvp->isHadir())
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                Hadir
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Tidak Hadir
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 align-top text-xs text-slate-600">
                        {{ $rsvp->catatan ?: '-' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 align-top text-right text-xs">
                        @if ($rsvp->isBisaDiubahAtauDibatalkan())
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('orang-tua.rsvp.edit', $rsvp) }}"
                                   class="rounded border border-slate-300 bg-white px-2.5 py-1 text-xs text-slate-700 hover:bg-slate-50">
                                    Ubah
                                </a>

                                <x-hapus
                                    :action="route('orang-tua.rsvp.destroy', $rsvp)"
                                    label="Batalkan"
                                    judul="Batalkan RSVP Kehadiran"
                                    pesan="Apakah Anda yakin ingin membatalkan RSVP kehadiran untuk {{ $rsvp->balita->nama ?? 'balita' }} pada kegiatan {{ $rsvp->jadwal->deskripsi_kegiatan ?? 'posyandu' }}?"
                                    teks-tombol="Ya, Batalkan"
                                    ukuran="kecil"
                                />
                            </div>
                        @else
                            <span class="inline-flex items-center rounded bg-slate-100 px-2 py-1 text-[11px] font-medium text-slate-500">
                                Terkunci (H-1 telah lewat)
                            </span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-tabel>
    </x-kartu>
@endsection
