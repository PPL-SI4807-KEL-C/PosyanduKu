@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <h1 class="text-xl font-semibold">Dashboard</h1>
        <p class="text-sm text-slate-500">
            {{ $posyandu ? $posyandu->nama.' · '.$posyandu->wilayah : 'Ringkasan semua posyandu' }}
        </p>
    </div>

    <div @class(['mb-4 grid grid-cols-2 gap-3 md:grid-cols-4', 'lg:grid-cols-5' => ! $posyandu])>
        <x-kartu>
            <p class="text-sm text-slate-500">Balita aktif</p>
            <p class="text-2xl font-semibold" data-ringkasan="jumlah-balita">{{ $ringkasan['jumlah_balita'] }}</p>
        </x-kartu>
        @unless ($posyandu)
            <x-kartu>
                <p class="text-sm text-slate-500">Posyandu aktif</p>
                <p class="text-2xl font-semibold" data-ringkasan="posyandu-aktif">{{ $ringkasan['jumlah_posyandu_aktif'] }}</p>
            </x-kartu>
        @endunless
        <x-kartu>
            <p class="text-sm text-slate-500">Sudah diperiksa</p>
            <p class="text-2xl font-semibold" data-ringkasan="balita-diperiksa">{{ $ringkasan['jumlah_balita_diperiksa'] }}</p>
        </x-kartu>
        <x-kartu>
            <p class="text-sm text-slate-500">Berisiko stunting</p>
            <p class="text-2xl font-semibold text-red-700" data-ringkasan="berisiko-stunting">{{ $ringkasan['jumlah_berisiko_stunting'] }}</p>
        </x-kartu>
        <x-kartu>
            <p class="text-sm text-slate-500">Alat perlu perhatian</p>
            <p class="text-2xl font-semibold text-amber-700" data-ringkasan="alat-perlu-perhatian">
                {{ $ringkasan['jumlah_alat_perlu_perhatian'] }}
                <span class="text-sm font-normal text-slate-500">dari {{ $ringkasan['jumlah_alat'] }} alat</span>
            </p>
            <a href="{{ route($posyandu ? 'kader.inventaris.index' : 'admin.inventaris.index', ['perlu_perhatian' => 1]) }}"
               class="text-xs text-emerald-700 hover:underline">Lihat inventaris</a>
        </x-kartu>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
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
                            <div class="flex justify-between text-sm">
                                <span>{{ $baris['status'] }}</span>
                                <span class="text-slate-500">{{ $baris['jumlah'] }} balita · {{ $baris['persen'] }}%</span>
                            </div>
                            <div class="mt-1 h-2 rounded bg-slate-100">
                                <div class="h-2 rounded bg-emerald-500" style="width: {{ $baris['persen'] }}%"></div>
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
                        <li class="py-2">
                            <p class="font-medium">{{ $jadwal->kegiatan }}</p>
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
                            backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#3b82f6', '#8b5cf6', '#64748b'],
                        }],
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' },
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
