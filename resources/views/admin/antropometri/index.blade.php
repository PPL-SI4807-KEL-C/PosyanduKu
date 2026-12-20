@extends('layouts.app')

@section('title', 'Standar Antropometri')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Tabel Standar Antropometri</h1>
            <p class="text-xs text-slate-500">Standar acuan WHO / Permenkes No. 2 Tahun 2020 untuk perhitungan status gizi balita.</p>
        </div>

        <div class="flex gap-2">
            <x-tombol :href="route('admin.antropometri.impor')" varian="sekunder">Impor CSV</x-tombol>
            <x-tombol :href="route('admin.antropometri.create')">Tambah Baris</x-tombol>
        </div>
    </div>

    {{-- Filter indeks & jenis kelamin --}}
    <form method="GET" action="{{ route('admin.antropometri.index') }}" class="mb-4 flex flex-wrap gap-2">
        <select name="indeks" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
            <option value="">-- Semua Indeks --</option>
            @foreach (\App\Models\StandarAntropometri::INDEKS as $idx)
                <option value="{{ $idx }}" @selected($indeksAktif === $idx)>{{ $idx }} ({{ \App\Models\StandarAntropometri::LABEL_INDEKS[$idx] }})</option>
            @endforeach
        </select>

        <select name="jenis_kelamin" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
            <option value="">-- Semua Jenis Kelamin --</option>
            <option value="L" @selected($jkAktif === 'L')>Laki-laki (L)</option>
            <option value="P" @selected($jkAktif === 'P')>Perempuan (P)</option>
        </select>

        <x-tombol varian="sekunder">Filter</x-tombol>
        @if ($indeksAktif || $jkAktif)
            <a href="{{ route('admin.antropometri.index') }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
        @endif
    </form>

    <x-tabel :data="$data"
             :kolom="['Indeks', 'JK', 'Acuan', '−3 SD', '−2 SD', '−1 SD', 'Median', '+1 SD', '+2 SD', '+3 SD', '']"
             kosong="Belum ada data standar antropometri.">
        @foreach ($data as $item)
            <tr>
                <td class="px-4 py-2 font-medium">{{ $item->indeks }}</td>
                <td class="px-4 py-2">
                    <span @class([
                        'rounded-full px-2 py-0.5 text-xs font-semibold',
                        'bg-blue-100 text-blue-800' => $item->jenis_kelamin === 'L',
                        'bg-pink-100 text-pink-800' => $item->jenis_kelamin === 'P',
                    ])>
                        {{ $item->jenis_kelamin }}
                    </span>
                </td>
                <td class="px-4 py-2 font-medium">
                    @if ($item->indeks === 'BB/TB')
                        {{ $item->tinggi_cm }} cm
                    @else
                        {{ $item->umur_bulan }} bln
                    @endif
                </td>
                <td class="px-4 py-2 text-slate-600">{{ $item->sd_min3 }}</td>
                <td class="px-4 py-2 text-slate-600">{{ $item->sd_min2 }}</td>
                <td class="px-4 py-2 text-slate-600">{{ $item->sd_min1 }}</td>
                <td class="px-4 py-2 font-semibold text-emerald-700">{{ $item->median }}</td>
                <td class="px-4 py-2 text-slate-600">{{ $item->sd_plus1 }}</td>
                <td class="px-4 py-2 text-slate-600">{{ $item->sd_plus2 }}</td>
                <td class="px-4 py-2 text-slate-600">{{ $item->sd_plus3 }}</td>
                <td class="px-4 py-2">
                    <div class="flex justify-end gap-2">
                        <x-tombol :href="route('admin.antropometri.edit', $item)" varian="sekunder" ukuran="kecil">Ubah</x-tombol>
                        <x-hapus :action="route('admin.antropometri.destroy', $item)" :nama="'acuan '.$item->indeks.' '.$item->jenis_kelamin" />
                    </div>
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
