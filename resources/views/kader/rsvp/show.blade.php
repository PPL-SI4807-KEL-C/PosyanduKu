@extends('layouts.app')

@section('title', 'Rincian RSVP - ' . $jadwal->deskripsi_kegiatan)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('kader.rsvp.index') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-500 hover:text-slate-800 hover:underline">
                &larr; Kembali ke Rekap RSVP
            </a>
            <h1 class="mt-2 text-xl font-semibold">Rincian RSVP: {{ $jadwal->deskripsi_kegiatan }}</h1>
            <p class="text-sm text-slate-600">
                {{ $jadwal->tanggal->translatedFormat('l, d F Y') }} &middot; Pukul {{ $jadwal->jam_formatted }} WIB &middot; Lokasi: {{ $jadwal->lokasi }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            <x-tombol :href="route('kader.jadwal.show', $jadwal)" varian="sekunder">
                Detail Jadwal
            </x-tombol>
        </div>
    </div>

    {{-- Kartu Ringkasan Statistik --}}
    <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <span class="text-xs font-semibold tracking-wider text-slate-500">Total Sasaran</span>
            <div class="mt-1 flex items-baseline gap-1">
                <span class="text-2xl font-bold text-slate-900">{{ $totalBalita }}</span>
                <span class="text-xs text-slate-500">Balita</span>
            </div>
            <p class="mt-0.5 text-[11px] text-slate-500">Terdaftar di Posyandu</p>
        </div>

        <div class="rounded-lg border border-emerald-200 bg-emerald-50/50 p-4 shadow-sm">
            <span class="text-xs font-semibold tracking-wider text-emerald-700">Konfirmasi Hadir</span>
            <div class="mt-1 flex items-baseline gap-1">
                <span class="text-2xl font-bold text-emerald-800">{{ $daftarHadir->count() }}</span>
                <span class="text-xs text-emerald-700">Balita</span>
            </div>
            <p class="mt-0.5 text-[11px] text-emerald-600">Siap dilayani</p>
        </div>

        <div class="rounded-lg border border-rose-200 bg-rose-50/50 p-4 shadow-sm">
            <span class="text-xs font-semibold tracking-wider text-rose-700">Tidak Hadir</span>
            <div class="mt-1 flex items-baseline gap-1">
                <span class="text-2xl font-bold text-rose-800">{{ $daftarTidakHadir->count() }}</span>
                <span class="text-xs text-rose-700">Balita</span>
            </div>
            <p class="mt-0.5 text-[11px] text-rose-600">Berhalangan hadir</p>
        </div>

        <div class="rounded-lg border border-amber-200 bg-amber-50/50 p-4 shadow-sm">
            <span class="text-xs font-semibold tracking-wider text-amber-700">Belum Konfirmasi</span>
            <div class="mt-1 flex items-baseline gap-1">
                <span class="text-2xl font-bold text-amber-800">{{ $daftarBelumKonfirmasi->count() }}</span>
                <span class="text-xs text-amber-700">Balita</span>
            </div>
            <p class="mt-0.5 text-[11px] text-amber-600">Perlu diingatkan</p>
        </div>
    </div>

    <div class="space-y-6">
        {{-- 1. Balita yang Mengonfirmasi Hadir --}}
        <x-kartu judul="1. Daftar Balita Hadir ({{ $daftarHadir->count() }})">
            <x-tabel :data="$daftarHadir"
                     :kolom="[['label' => '#', 'kelas' => 'w-12'], 'Nama Balita', 'Orang Tua / Wali', 'Kontak Telepon', 'Catatan']"
                     kosong="Belum ada orang tua yang mengonfirmasi kehadiran.">
                @foreach ($daftarHadir as $index => $rsvp)
                    <tr class="hover:bg-slate-50/80">
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-500">{{ $loop->iteration }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $rsvp->balita->nama ?? '-' }}</div>
                            <div class="text-[11px] text-slate-500">
                                {{ $rsvp->balita?->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}{{ $rsvp->balita?->tanggal_lahir ? ', lahir ' . $rsvp->balita->tanggal_lahir->translatedFormat('d M Y') : '' }}
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-700">
                            {{ $rsvp->orangTua?->nama_ibu ?? ($rsvp->orangTua?->nama_ayah ?? ($rsvp->orangTua?->user?->name ?? '-')) }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-600">
                            {{ $rsvp->orangTua?->telepon ?: '-' }}
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ $rsvp->catatan ?: '-' }}
                        </td>
                    </tr>
                @endforeach
            </x-tabel>
        </x-kartu>

        {{-- 2. Balita yang Mengonfirmasi Tidak Hadir --}}
        <x-kartu judul="2. Daftar Balita Tidak Hadir ({{ $daftarTidakHadir->count() }})">
            <x-tabel :data="$daftarTidakHadir"
                     :kolom="[['label' => '#', 'kelas' => 'w-12'], 'Nama Balita', 'Orang Tua / Wali', 'Kontak Telepon', 'Alasan / Catatan']"
                     kosong="Tidak ada balita yang berhalangan hadir.">
                @foreach ($daftarTidakHadir as $index => $rsvp)
                    <tr class="hover:bg-slate-50/80">
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-500">{{ $loop->iteration }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $rsvp->balita->nama ?? '-' }}</div>
                            <div class="text-[11px] text-slate-500">
                                {{ $rsvp->balita?->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-700">
                            {{ $rsvp->orangTua?->nama_ibu ?? ($rsvp->orangTua?->nama_ayah ?? ($rsvp->orangTua?->user?->name ?? '-')) }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-600">
                            {{ $rsvp->orangTua?->telepon ?: '-' }}
                        </td>
                        <td class="px-4 py-3 text-xs text-rose-700">
                            {{ $rsvp->catatan ?: 'Tidak ada keterangan alasan' }}
                        </td>
                    </tr>
                @endforeach
            </x-tabel>
        </x-kartu>

        {{-- 3. Balita yang Belum Melakukan Konfirmasi --}}
        <x-kartu judul="3. Daftar Balita Belum Konfirmasi ({{ $daftarBelumKonfirmasi->count() }})">
            <x-tabel :data="$daftarBelumKonfirmasi"
                     :kolom="[['label' => '#', 'kelas' => 'w-12'], 'Nama Balita', 'Orang Tua / Wali', 'Kontak Telepon', 'Status']"
                     kosong="Semua orang tua balita sudah mengonfirmasi kehadiran untuk kegiatan ini!">
                @foreach ($daftarBelumKonfirmasi as $index => $balita)
                    <tr class="hover:bg-slate-50/80">
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-500">{{ $loop->iteration }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $balita->nama }}</div>
                            <div class="text-[11px] text-slate-500">
                                {{ $balita->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}{{ $balita->tanggal_lahir ? ', lahir ' . $balita->tanggal_lahir->translatedFormat('d M Y') : '' }}
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-700">
                            {{ $balita->orangTua?->nama_ibu ?? ($balita->orangTua?->nama_ayah ?? ($balita->orangTua?->user?->name ?? '-')) }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-600">
                            {{ $balita->orangTua?->telepon ?: '-' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <span class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-800">
                                Belum Menanggapi
                            </span>
                        </td>
                    </tr>
                @endforeach
            </x-tabel>
        </x-kartu>
    </div>
@endsection
