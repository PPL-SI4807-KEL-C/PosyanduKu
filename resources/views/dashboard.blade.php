@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        // Warna seragam untuk grafik dan batang persentase status gizi.
        $warnaGizi = ['#1f9a7e', '#f5b83d', '#e5584f', '#4c8bd8', '#8b6fd1', '#8a9a94'];
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Dashboard</h1>
        <p class="mt-1 text-sm text-slate-500">
            {{ $posyandu ? $posyandu->nama.' · '.$posyandu->wilayah : 'Ringkasan semua posyandu' }}
        </p>
    </div>

    <div @class(['mb-6 grid grid-cols-2 gap-4 md:grid-cols-4', 'lg:grid-cols-5' => ! $posyandu])>
        <x-kartu>
            <p class="text-sm text-slate-500">Balita aktif</p>
            <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900" data-ringkasan="jumlah-balita">{{ $ringkasan['jumlah_balita'] }}</p>
        </x-kartu>
        @unless ($posyandu)
            <x-kartu>
                <p class="text-sm text-slate-500">Posyandu aktif</p>
                <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900" data-ringkasan="posyandu-aktif">{{ $ringkasan['jumlah_posyandu_aktif'] }}</p>
            </x-kartu>
        @endunless
        <x-kartu>
            <p class="text-sm text-slate-500">Sudah diperiksa</p>
            <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900" data-ringkasan="balita-diperiksa">{{ $ringkasan['jumlah_balita_diperiksa'] }}</p>
        </x-kartu>
        <x-kartu>
            <p class="text-sm text-slate-500">Berisiko stunting</p>
            <p class="mt-1 text-3xl font-extrabold tracking-tight text-red-600" data-ringkasan="berisiko-stunting">{{ $ringkasan['jumlah_berisiko_stunting'] }}</p>
        </x-kartu>
        <x-kartu>
            <p class="text-sm text-slate-500">Alat perlu perhatian</p>
            <p class="mt-1 text-3xl font-extrabold tracking-tight text-amber-600" data-ringkasan="alat-perlu-perhatian">
                {{ $ringkasan['jumlah_alat_perlu_perhatian'] }}
                <span class="text-sm font-medium tracking-normal text-slate-500">dari {{ $ringkasan['jumlah_alat'] }} alat</span>
            </p>
            <a href="{{ route($posyandu ? 'kader.inventaris.index' : 'admin.inventaris.index', ['perlu_perhatian' => 1]) }}"
               class="mt-1 inline-block text-xs font-semibold text-emerald-700 hover:underline">Lihat inventaris</a>
        </x-kartu>
    </div>

    <div class="grid gap-5 md:grid-cols-2">
        <x-kartu judul="Status gizi (pemeriksaan terakhir)">
            @if ($ringkasan['status_gizi'] === [])
                <p class="text-sm text-slate-500">Belum ada data pemeriksaan.</p>
            @else
                <div class="mx-auto mb-4 h-56 max-w-xs">
                    <canvas id="grafik-status-gizi" role="img"
                            aria-label="Grafik persentase status gizi balita dari pemeriksaan terakhir"></canvas>
                </div>

                <ul class="space-y-3">
                    @foreach ($ringkasan['status_gizi'] as $baris)
                        <li>
                            <div class="flex justify-between gap-3 text-sm">
                                <span class="flex items-center gap-2 font-medium text-slate-700">
                                    <span class="size-2.5 rounded-full" style="background-color: {{ $warnaGizi[$loop->index % count($warnaGizi)] }}"></span>
                                    {{ $baris['status'] }}
                                </span>
                                <span class="text-slate-500">{{ $baris['jumlah'] }} balita · {{ $baris['persen'] }}%</span>
                            </div>
                            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-2 rounded-full" style="width: {{ $baris['persen'] }}%; background-color: {{ $warnaGizi[$loop->index % count($warnaGizi)] }}"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
            <x-catatan-medis />
        </x-kartu>

        <x-kartu judul="Jadwal terdekat">
            @if ($ringkasan['jadwal_terdekat'] === [])
                <p class="text-sm text-slate-500">Belum ada jadwal kegiatan mendatang.</p>
            @else
                <ul class="divide-y divide-slate-100 text-sm">
                    @foreach ($ringkasan['jadwal_terdekat'] as $jadwal)
                        <li class="py-3">
                            <p class="font-semibold text-slate-900">{{ $jadwal->kegiatan }}</p>
                            <p class="text-slate-500">
                                {{ \Illuminate\Support\Carbon::parse($jadwal->tanggal)->translatedFormat('l, j F Y') }}
                                · {{ substr($jadwal->jam, 0, 5) }}
                                · {{ $jadwal->lokasi }}
                                @unless ($posyandu)
                                    · {{ $jadwal->posyandu }}
                                @endunless
                            </p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-kartu>
    </div>

    @if ($ringkasan['status_gizi'] !== [])
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof Chart === 'undefined') {
                    return; // Tanpa koneksi CDN, daftar persentase di bawah grafik tetap tampil.
                }

                const statusGizi = @json($ringkasan['status_gizi']);

                new Chart(document.getElementById('grafik-status-gizi'), {
                    type: 'doughnut',
                    data: {
                        labels: statusGizi.map((baris) => baris.status),
                        datasets: [{
                            data: statusGizi.map((baris) => baris.jumlah),
                            backgroundColor: @json($warnaGizi),
                            borderColor: '#ffffff',
                            borderWidth: 3,
                        }],
                    },
                    options: {
                        maintainAspectRatio: false,
                        cutout: '66%',
                        plugins: {
                            legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 16 } },
                            tooltip: {
                                callbacks: {
                                    label: (konteks) => `${konteks.label}: ${konteks.raw} balita (${statusGizi[konteks.dataIndex].persen}%)`,
                                },
                            },
                        },
                    },
                });
            });
        </script>
    @endif
@endsection
