@extends('layouts.app')

@section('title', 'Dashboard')

@php
    /**
     * Dashboard orang tua (FR-10, PSKC-35): ringkasan tumbuh kembang anak sendiri.
     *
     * @var \App\Models\User $pengguna
     * @var object|null $orangTua
     * @var \App\Models\Posyandu|null $posyandu
     * @var array<string, mixed>|null $ringkasan
     */
    $namaDepan = \App\Support\RingkasanDashboard::sapaan($pengguna->name);
    $rute = fn (string $nama) => Route::has($nama) ? route($nama) : null;
@endphp

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Halo, {{ $namaDepan }}</h1>
        <p class="mt-1 text-sm text-slate-500">
            Ringkasan tumbuh kembang anak Anda
            @if ($posyandu)
                di {{ $posyandu->nama }}
            @endif
        </p>
    </div>

    @if (! $orangTua)
        <x-alert jenis="info">
            Profil orang tua Anda belum terdaftar. Lengkapi profil agar data anak dapat ditampilkan.
            @if ($rute('orang-tua.profil.edit'))
                <a href="{{ $rute('orang-tua.profil.edit') }}" class="font-semibold underline">Lengkapi profil</a>
            @endif
        </x-alert>
    @else
        @if ($orangTua->status_verifikasi === 'menunggu')
            <x-alert jenis="info">Akun Anda sedang menunggu verifikasi dari kader posyandu. Data anak tampil setelah diverifikasi dan didaftarkan kader.</x-alert>
        @elseif ($orangTua->status_verifikasi === 'ditolak')
            <x-alert jenis="gagal">Verifikasi akun Anda ditolak. Hubungi kader posyandu untuk informasi lebih lanjut.</x-alert>
        @endif

        @php
            $pemeriksaan = $ringkasan['pemeriksaan_terakhir'];
            $imunisasi = $ringkasan['imunisasi_berikut'];
        @endphp

        <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-kartu-angka label="Anak terdaftar" :nilai="count($ringkasan['anak'])" keterangan="balita"
                           :href="$rute('orang-tua.balita.index')" data-ringkasan="jumlah-anak" />
            <x-kartu-angka label="Pemeriksaan terakhir"
                           :nilai="$pemeriksaan ? \Illuminate\Support\Carbon::parse($pemeriksaan->tanggal)->translatedFormat('d M') : 'Belum ada'"
                           :keterangan="$pemeriksaan ? $pemeriksaan->kategori.' · '.$pemeriksaan->nama : null"
                           :nada="$pemeriksaan && in_array($pemeriksaan->kategori, ['Gizi kurang', 'Gizi buruk'], true) ? 'amber' : 'emerald'"
                           data-ringkasan="pemeriksaan-terakhir" />
            <x-kartu-angka label="Imunisasi berikut"
                           :nilai="$imunisasi ? $imunisasi->tanggal->translatedFormat('d M') : 'Lengkap'"
                           :keterangan="$imunisasi ? ($imunisasi->terlambat ? 'Terlambat · ' : '').$imunisasi->vaksin : 'semua vaksin sudah diberikan'"
                           :nada="$imunisasi?->terlambat ? 'red' : 'emerald'"
                           data-ringkasan="imunisasi-berikut" />
            <x-kartu-angka label="Pertanyaan aktif" :nilai="$ringkasan['jumlah_konsultasi_menunggu']" keterangan="menunggu bidan"
                           :href="$rute('orang-tua.konsultasi.index')" data-ringkasan="konsultasi-menunggu" />
        </div>

        <div class="grid gap-5 lg:grid-cols-5">
            <x-kartu judul="Status gizi anak" class="lg:col-span-3">
                @if ($ringkasan['anak'] === [])
                    <p class="text-sm text-slate-500">Belum ada balita yang terdaftar pada akun Anda.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($ringkasan['anak'] as $anak)
                            @php($kategori = $anak->pemeriksaan?->kategori)
                            <li class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-slate-900">{{ $anak->nama }}</p>
                                    <p class="text-xs text-slate-500">
                                        Umur {{ (int) \Illuminate\Support\Carbon::parse($anak->tgl_lahir)->diffInMonths(now()) }} bulan
                                        @if ($anak->pemeriksaan)
                                            · diperiksa {{ \Illuminate\Support\Carbon::parse($anak->pemeriksaan->tanggal)->translatedFormat('j M Y') }}
                                        @endif
                                    </p>
                                </div>
                                <div class="flex shrink-0 flex-wrap justify-end gap-1.5">
                                    <span @class([
                                        'rounded-full px-2.5 py-0.5 text-xs font-medium',
                                        'bg-emerald-100 text-emerald-800' => $kategori === 'Gizi baik',
                                        'bg-amber-100 text-amber-800' => in_array($kategori, ['Gizi kurang', 'Risiko gizi lebih', 'Gizi lebih'], true),
                                        'bg-red-100 text-red-800' => $kategori === 'Gizi buruk',
                                        'bg-slate-100 text-slate-600' => ! in_array($kategori, ['Gizi baik', 'Gizi kurang', 'Risiko gizi lebih', 'Gizi lebih', 'Gizi buruk'], true),
                                    ])>
                                        {{ $anak->pemeriksaan ? $kategori : 'Belum diperiksa' }}
                                    </span>
                                    @if ($anak->pemeriksaan?->berisiko_stunting)
                                        <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800">Berisiko stunting</span>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if ($rute('orang-tua.pemeriksaan.index'))
                    <a href="{{ $rute('orang-tua.pemeriksaan.index') }}" class="mt-4 inline-block text-xs font-semibold text-emerald-700 hover:underline">Lihat grafik pertumbuhan</a>
                @endif
                <x-catatan-medis />
            </x-kartu>

            <x-kartu judul="Jadwal terdekat" class="lg:col-span-2">
                <x-agenda-terdekat :agenda="$ringkasan['jadwal_terdekat']" />
            </x-kartu>
        </div>
    @endif
@endsection
