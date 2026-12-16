@extends('layouts.app')

@section('title', 'Pertumbuhan Balita')

@section('content')
    <div class="mb-4">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Riwayat Pertumbuhan Anak</h1>
        <p class="text-xs text-slate-500">Pantau catatan pemeriksaan bulanan serta grafik pertumbuhan berat dan tinggi badan anak Anda.</p>
    </div>

    @if ($anakList->isEmpty())
        <div class="rounded-lg border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">
            Belum ada balita yang terdaftar pada akun Anda.
        </div>
    @else
        {{-- Pilihan Balita jika orang tua punya lebih dari 1 balita --}}
        @if ($anakList->count() > 1)
            <div class="mb-6 flex flex-wrap gap-2">
                @foreach ($anakList as $anak)
                    <a href="{{ route('orang-tua.pemeriksaan.index', ['balita_id' => $anak->id]) }}"
                       @class([
                           'rounded-full px-4 py-1.5 text-sm font-medium',
                           'bg-emerald-600 text-white' => $balitaTerpilih?->id === $anak->id,
                           'bg-white border border-slate-300 text-slate-700 hover:bg-slate-50' => $balitaTerpilih?->id !== $anak->id,
                       ])>
                        {{ $anak->nama }}
                    </a>
                @endforeach
            </div>
        @endif

        @if ($balitaTerpilih)
            <div class="mb-6 rounded-xl border border-slate-200 bg-white shadow-sm p-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-semibold text-slate-800">{{ $balitaTerpilih->nama }}</h2>
                        <p class="text-xs text-slate-500">
                            {{ $balitaTerpilih->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} ·
                            Lahir: {{ \Carbon\Carbon::parse($balitaTerpilih->tgl_lahir)->isoFormat('D MMMM YYYY') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Grafik Pertumbuhan --}}
            @if (! empty($riwayatGrafik) && count($riwayatGrafik) > 0)
                <div class="mb-6 rounded-xl border border-slate-200 bg-white shadow-sm p-6">
                    <h2 class="mb-4 text-base font-semibold">Grafik Pertumbuhan Anak</h2>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <h3 class="mb-2 text-xs font-semibold text-slate-600">Grafik Berat Badan (kg)</h3>
                            <div class="h-60 w-full">
                                <canvas id="grafikOrtuBerat"></canvas>
                            </div>
                        </div>
                        <div>
                            <h3 class="mb-2 text-xs font-semibold text-slate-600">Grafik Tinggi Badan (cm)</h3>
                            <div class="h-60 w-full">
                                <canvas id="grafikOrtuTinggi"></canvas>
                            </div>
                        </div>
                    </div>

                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const riwayat = @json($riwayatGrafik);
                            const labels = riwayat.map(item => item.umur_bulan + ' bln (' + item.tanggal.substring(0, 10) + ')');
                            const beratData = riwayat.map(item => parseFloat(item.berat));
                            const tinggiData = riwayat.map(item => parseFloat(item.tinggi));

                            new Chart(document.getElementById('grafikOrtuBerat'), {
                                type: 'line',
                                data: {
                                    labels: labels,
                                    datasets: [{
                                        label: 'Berat Badan (kg)',
                                        data: beratData,
                                        borderColor: 'rgb(16, 185, 129)',
                                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                        fill: true,
                                        tension: 0.3
                                    }]
                                },
                                options: { responsive: true, maintainAspectRatio: false }
                            });

                            new Chart(document.getElementById('grafikOrtuTinggi'), {
                                type: 'line',
                                data: {
                                    labels: labels,
                                    datasets: [{
                                        label: 'Tinggi Badan (cm)',
                                        data: tinggiData,
                                        borderColor: 'rgb(59, 130, 246)',
                                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                        fill: true,
                                        tension: 0.3
                                    }]
                                },
                                options: { responsive: true, maintainAspectRatio: false }
                            });
                        });
                    </script>
                </div>
            @endif

            {{-- Tabel Riwayat Pemeriksaan --}}
            <div class="mb-4">
                <h2 class="mb-3 text-base font-semibold">Tabel Riwayat Pemeriksaan</h2>
                <x-tabel :data="$pemeriksaan"
                         :kolom="['Tanggal', 'Umur', 'BB (kg)', 'TB (cm)', 'Status Pertumbuhan']"
                         kosong="Belum ada catatan pemeriksaan untuk balita ini.">
                    @foreach ($pemeriksaan as $item)
                        <tr>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('D MMMM YYYY') }}</td>
                            <td class="px-4 py-2">{{ $item->umur_bulan }} bulan</td>
                            <td class="px-4 py-2 font-medium">{{ $item->berat }}</td>
                            <td class="px-4 py-2 font-medium">{{ $item->tinggi }}</td>
                            <td class="px-4 py-2">
                                <span class="text-xs text-slate-700">{{ $item->status_gizi ?? 'Normal' }}</span>
                            </td>
                        </tr>
                    @endforeach
                </x-tabel>
            </div>

            <x-catatan-medis />
        @endif
    @endif
@endsection
