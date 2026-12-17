@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $namaDepan = \App\Support\RingkasanDashboard::sapaan($pengguna->name);
        $ruteInventaris = route($posyandu ? 'kader.inventaris.index' : 'admin.inventaris.index', ['perlu_perhatian' => 1]);
    @endphp

    <div class="mb-6">
        @if ($posyandu)
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Halo, {{ $namaDepan }}</h1>
            <p class="mt-1 text-sm text-slate-500">Ringkasan tugas {{ $posyandu->nama }} · {{ $posyandu->wilayah }}</p>
        @else
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Selamat datang, {{ $namaDepan }}</h1>
            <p class="mt-1 text-sm text-slate-500">
                Ringkasan kegiatan
                <span class="font-semibold text-slate-700" data-ringkasan="posyandu-aktif">{{ $ringkasan['jumlah_posyandu_aktif'] }}</span>
                posyandu aktif bulan ini
            </p>
        @endif
    </div>

    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @if ($posyandu)
            <x-kartu-angka label="Balita terdaftar" :nilai="$ringkasan['jumlah_balita']"
                           :keterangan="'di '.$posyandu->nama" data-ringkasan="jumlah-balita" />
            <x-kartu-angka label="Belum diperiksa" :nilai="$ringkasan['jumlah_belum_diperiksa_bulan_ini']"
                           keterangan="bulan ini" :nada="$ringkasan['jumlah_belum_diperiksa_bulan_ini'] > 0 ? 'amber' : 'emerald'"
                           data-ringkasan="belum-diperiksa" />
            <x-kartu-angka label="Jadwal terdekat" :nilai="$ringkasan['jumlah_jadwal_minggu_ini']"
                           keterangan="7 hari ke depan" data-ringkasan="jadwal-minggu-ini" />
            <x-kartu-angka label="Rujukan aktif" :nilai="$ringkasan['jumlah_rujukan_aktif']"
                           keterangan="perlu tindak lanjut" :nada="$ringkasan['jumlah_rujukan_aktif'] > 0 ? 'red' : 'emerald'"
                           data-ringkasan="rujukan-aktif" />
        @else
            <x-kartu-angka label="Total balita" :nilai="$ringkasan['jumlah_balita']"
                           :keterangan="'+'.$ringkasan['balita_baru_bulan_ini'].' bulan ini'" data-ringkasan="jumlah-balita" />
            <x-kartu-angka label="Diperiksa bulan ini" :nilai="$ringkasan['jumlah_diperiksa_bulan_ini']"
                           :keterangan="($ringkasan['jumlah_balita'] > 0 ? round($ringkasan['jumlah_diperiksa_bulan_ini'] / $ringkasan['jumlah_balita'] * 100) : 0).'% dari total'"
                           data-ringkasan="diperiksa-bulan-ini" />
            <x-kartu-angka label="Perlu perhatian" :nilai="$ringkasan['jumlah_gizi_kurang_buruk']"
                           keterangan="gizi kurang / buruk" :nada="$ringkasan['jumlah_gizi_kurang_buruk'] > 0 ? 'amber' : 'emerald'"
                           data-ringkasan="gizi-kurang-buruk" />
            <x-kartu-angka label="Alat perlu perhatian" :nilai="$ringkasan['jumlah_alat_perlu_perhatian']"
                           :keterangan="'dari '.$ringkasan['jumlah_alat'].' alat · Lihat inventaris'" :href="$ruteInventaris"
                           nada="amber" data-ringkasan="alat-perlu-perhatian" />
        @endif
    </div>

    @if ($posyandu && $ringkasan['jumlah_alat_perlu_perhatian'] > 0)
        <x-alert jenis="info">
            {{ $ringkasan['jumlah_alat_perlu_perhatian'] }} dari {{ $ringkasan['jumlah_alat'] }} alat perlu perhatian (rusak atau kalibrasi lebih dari 1 tahun).
            <a href="{{ $ruteInventaris }}" class="font-semibold underline" data-ringkasan="alat-perlu-perhatian">Lihat inventaris</a>
        </x-alert>
    @endif

    <div class="grid gap-5 lg:grid-cols-5">
        <x-kartu judul="Status gizi balita" class="lg:col-span-3">
            <x-batang-gizi :status-gizi="$ringkasan['status_gizi']" />

            @if ($ringkasan['status_gizi'] !== [])
                <p class="mt-4 text-xs text-slate-600">
                    <span class="font-semibold text-red-600" data-ringkasan="berisiko-stunting">{{ $ringkasan['jumlah_berisiko_stunting'] }}</span>
                    balita berisiko stunting (TB/U di bawah −2 SD), dari {{ $ringkasan['jumlah_balita_diperiksa'] }} balita yang pernah diperiksa.
                </p>
            @endif
            <x-catatan-medis />
        </x-kartu>

        <x-kartu judul="Jadwal terdekat" class="lg:col-span-2">
            <x-agenda-terdekat :agenda="$ringkasan['jadwal_terdekat']" :tampilkan-posyandu="! $posyandu" />
        </x-kartu>

        <x-kartu judul="Pemeriksaan 6 bulan terakhir" class="lg:col-span-5">
            <div class="h-56">
                <canvas id="grafik-pemeriksaan" role="img"
                        aria-label="Grafik jumlah pemeriksaan balita per bulan selama enam bulan terakhir"></canvas>
            </div>
            <ul class="sr-only">
                @foreach ($ringkasan['tren_pemeriksaan'] as $baris)
                    <li>{{ $baris['bulan'] }}: {{ $baris['jumlah'] }} pemeriksaan</li>
                @endforeach
            </ul>
        </x-kartu>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') {
                return; // Tanpa koneksi CDN, data tetap tersedia di daftar tersembunyi untuk pembaca layar.
            }

            const tren = @json($ringkasan['tren_pemeriksaan']);

            new Chart(document.getElementById('grafik-pemeriksaan'), {
                type: 'bar',
                data: {
                    labels: tren.map((baris) => baris.bulan),
                    datasets: [{
                        label: 'Pemeriksaan',
                        data: tren.map((baris) => baris.jumlah),
                        backgroundColor: '#1f9a7e',
                        borderRadius: 6,
                        maxBarThickness: 48,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#edf2ef' } },
                        x: { grid: { display: false } },
                    },
                },
            });
        });
    </script>
@endsection
