@extends('layouts.app')

@section('title', 'Detail Pemeriksaan – ' . ($pemeriksaan->balita?->nama ?? ''))

@section('content')
    <div class="mb-4 flex items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('kader.pemeriksaan.index') }}" class="hover:text-emerald-700 hover:underline">
            Pemeriksaan
        </a>
        <span>/</span>
        <span>{{ $pemeriksaan->balita?->nama ?? '-' }}</span>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Kartu Detail Hasil Pemeriksaan --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm p-6 lg:col-span-1">
            <div class="mb-4 flex items-center justify-between">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Hasil Pemeriksaan</h1>
                @if ($pemeriksaan->berisiko_stunting)
                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-800">
                        Risiko Stunting
                    </span>
                @else
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">
                        Status Baik
                    </span>
                @endif
            </div>

            <dl class="space-y-3 text-sm">
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <dt class="text-slate-500">Balita</dt>
                    <dd class="font-medium">{{ $pemeriksaan->balita?->nama ?? '-' }}</dd>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <dt class="text-slate-500">Tanggal Pemeriksaan</dt>
                    <dd>{{ \Carbon\Carbon::parse($pemeriksaan->tanggal)->isoFormat('D MMMM YYYY') }}</dd>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <dt class="text-slate-500">Umur Balita</dt>
                    <dd class="font-medium">{{ $pemeriksaan->umur_bulan }} bulan</dd>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <dt class="text-slate-500">Berat Badan</dt>
                    <dd class="font-semibold">{{ $pemeriksaan->berat }} kg</dd>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <dt class="text-slate-500">Tinggi Badan</dt>
                    <dd class="font-semibold">{{ $pemeriksaan->tinggi }} cm</dd>
                </div>
                @if ($pemeriksaan->lingkar_kepala)
                    <div class="flex justify-between border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Lingkar Kepala</dt>
                        <dd>{{ $pemeriksaan->lingkar_kepala }} cm</dd>
                    </div>
                @endif
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <dt class="text-slate-500">Z-Score BB/U</dt>
                    <dd class="font-medium">{{ $pemeriksaan->z_bbu ?? '-' }} SD</dd>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <dt class="text-slate-500">Z-Score TB/U</dt>
                    <dd @class(['font-medium', 'text-red-600 font-bold' => $pemeriksaan->z_tbu < -2])>
                        {{ $pemeriksaan->z_tbu ?? '-' }} SD
                    </dd>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <dt class="text-slate-500">Z-Score BB/TB</dt>
                    <dd class="font-medium">{{ $pemeriksaan->z_bbtb ?? '-' }} SD</dd>
                </div>
                <div class="border-b border-slate-100 pb-2">
                    <dt class="mb-1 text-slate-500">Status Gizi Lengkap</dt>
                    <dd class="rounded-lg bg-slate-50 p-2 font-medium text-slate-800">{{ $pemeriksaan->status_gizi ?? 'Normal' }}</dd>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <dt class="text-slate-500">Kader Pemeriksa</dt>
                    <dd>{{ $pemeriksaan->kader?->user?->name ?? '-' }}</dd>
                </div>
                @if ($pemeriksaan->alasan_koreksi)
                    <div class="rounded-lg bg-amber-50 p-2 text-xs text-amber-800">
                        <strong>Catatan Koreksi:</strong> {{ $pemeriksaan->alasan_koreksi }}
                    </div>
                @endif
            </dl>

            <x-catatan-medis />

            <div class="mt-6 flex gap-2">
                <x-tombol :href="route('kader.pemeriksaan.edit', $pemeriksaan)" varian="sekunder">Koreksi Data</x-tombol>
                <a href="{{ route('kader.pemeriksaan.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50">
                    Kembali
                </a>
            </div>
        </div>

        {{-- Grafik Riwayat Pertumbuhan (Chart.js) --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm p-6 lg:col-span-2">
            <h2 class="mb-4 text-lg font-semibold">Grafik Pertumbuhan Balita</h2>
            @if ($riwayatGrafik->isEmpty())
                <p class="text-sm text-slate-500">Belum ada riwayat grafik yang cukup.</p>
            @else
                <div class="space-y-6">
                    <div>
                        <h3 class="mb-2 text-sm font-medium text-slate-700">Perkembangan Berat Badan (kg)</h3>
                        <div class="h-64 w-full">
                            <canvas id="grafikBerat"></canvas>
                        </div>
                    </div>
                    <div>
                        <h3 class="mb-2 text-sm font-medium text-slate-700">Perkembangan Tinggi Badan (cm)</h3>
                        <div class="h-64 w-full">
                            <canvas id="grafikTinggi"></canvas>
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

                        new Chart(document.getElementById('grafikBerat'), {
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
                            options: {
                                responsive: true,
                                maintainAspectRatio: false
                            }
                        });

                        new Chart(document.getElementById('grafikTinggi'), {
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
                            options: {
                                responsive: true,
                                maintainAspectRatio: false
                            }
                        });
                    });
                </script>
            @endif
        </div>
    </div>
@endsection
