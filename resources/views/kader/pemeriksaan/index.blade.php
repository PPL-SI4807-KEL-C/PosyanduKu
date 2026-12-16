@extends('layouts.app')

@section('title', 'Pemeriksaan Bulanan')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Pemeriksaan Bulanan Balita</h1>
            <p class="text-xs text-slate-500">Pemantauan berat, tinggi, dan perhitungan status gizi balita.</p>
        </div>

        <x-tombol :href="route('kader.pemeriksaan.create')">Catat Pemeriksaan</x-tombol>
    </div>

    {{-- Filter balita --}}
    <form method="GET" action="{{ route('kader.pemeriksaan.index') }}" class="mb-4 flex gap-2">
        <label for="balita_id" class="sr-only">Filter Balita</label>
        <select id="balita_id" name="balita_id" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
            <option value="">-- Semua Balita --</option>
            @foreach ($balitaList as $b)
                <option value="{{ $b->id }}" @selected($balitaAktif === $b->id)>{{ $b->nama }}</option>
            @endforeach
        </select>
        <x-tombol varian="sekunder">Filter</x-tombol>
        @if ($balitaAktif)
            <a href="{{ route('kader.pemeriksaan.index') }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
        @endif
    </form>

    <x-tabel :data="$pemeriksaan"
             :kolom="['Balita', 'Tanggal', 'Umur', 'BB (kg)', 'TB (cm)', 'Status Gizi', 'Risiko Stunting', '']"
             kosong="Belum ada data pemeriksaan bulanan.">
        @foreach ($pemeriksaan as $item)
            <tr>
                <td class="px-4 py-2 font-medium">{{ $item->balita?->nama ?? '-' }}</td>
                <td class="px-4 py-2">{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('D MMM Y') }}</td>
                <td class="px-4 py-2">{{ $item->umur_bulan }} bln</td>
                <td class="px-4 py-2">{{ $item->berat }}</td>
                <td class="px-4 py-2">{{ $item->tinggi }}</td>
                <td class="px-4 py-2 text-xs">
                    <span class="text-slate-700">{{ $item->status_gizi ?? 'Normal' }}</span>
                </td>
                <td class="px-4 py-2">
                    @if ($item->berisiko_stunting)
                        <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-800">
                            Berisiko Stunting
                        </span>
                    @else
                        <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800">
                            Aman
                        </span>
                    @endif
                </td>
                <td class="px-4 py-2">
                    <div class="flex justify-end gap-2">
                        <x-tombol :href="route('kader.pemeriksaan.show', $item)" varian="sekunder" ukuran="kecil">Detail & Grafik</x-tombol>
                        <x-tombol :href="route('kader.pemeriksaan.edit', $item)" varian="sekunder" ukuran="kecil">Koreksi</x-tombol>

                        <x-hapus :action="route('kader.pemeriksaan.destroy', $item)" :nama="'pemeriksaan '.$item->balita?->nama" pesan="Hapus data pemeriksaan ini? Data akan disembunyikan (soft delete).">
                            <x-input name="alasan_hapus" label="Alasan hapus (wajib)" required placeholder="Contoh: Salah input data balita" />
                        </x-hapus>
                    </div>
                </td>
            </tr>
        @endforeach
    </x-tabel>

    <x-catatan-medis />
@endsection
