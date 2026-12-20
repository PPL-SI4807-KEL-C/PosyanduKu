@extends('layouts.app')

@section('title', 'Pendataan PHBS')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Pendataan PHBS Rumah Tangga</h1>
        <a href="{{ route('kader.phbs.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm text-white">Tambah Pendataan</a>
    </div>

    <form method="GET" action="{{ route('kader.phbs.index') }}" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="cari" value="{{ $cari }}" placeholder="Nama keluarga"
               class="rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm">
        <select name="bulan" class="rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm">
            <option value="">Semua bulan</option>
            @for ($item = 1; $item <= 12; $item++)
                <option value="{{ $item }}" @selected((int) $bulan === $item)>{{ $item }}</option>
            @endfor
        </select>
        <input type="number" name="tahun" value="{{ $tahun }}" placeholder="Tahun"
               class="rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm">
        <button class="rounded-lg border border-slate-300 bg-white px-4 py-2 shadow-xs text-sm">Filter</button>
    </form>

    @if ($pendataan->isEmpty())
        <p class="rounded-lg border border-dashed border-slate-300 bg-white px-4 py-8 text-center text-sm text-slate-500">
            Belum ada pendataan PHBS.
        </p>
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-100"><tr>
                    <th class="px-4 py-2">Keluarga</th><th class="px-4 py-2">Periode</th>
                    <th class="px-4 py-2">Indikator</th><th class="px-4 py-2">Belum terpenuhi</th><th></th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                @foreach ($pendataan as $item)
                    <tr>
                        <td class="px-4 py-2 font-medium">{{ $item->orangTua?->user?->name ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $item->bulan }}/{{ $item->tahun }}</td>
                        <td class="px-4 py-2">
                            {{ $item->jumlah_terpenuhi }}/10
                            @if ($item->jumlah_terpenuhi < 10)
                                <span class="ml-1 rounded-lg bg-amber-100 px-2 py-0.5 text-xs text-amber-800">Pendampingan</span>
                            @else
                                <span class="ml-1 rounded-lg bg-emerald-100 px-2 py-0.5 text-xs text-emerald-800">Lengkap</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ implode(', ', $item->indikatorBelumTerpenuhi()) ?: 'Tidak ada' }}</td>
                        <td class="px-4 py-2">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('kader.phbs.show', $item) }}" class="rounded-lg border px-3 py-1 text-xs">Detail</a>
                                <a href="{{ route('kader.phbs.edit', $item) }}" class="rounded-lg border px-3 py-1 text-xs">Ubah</a>
                                <form method="POST" action="{{ route('kader.phbs.destroy', $item) }}"
                                      onsubmit="return confirm({{ Js::from('Hapus pendataan PHBS keluarga ini?') }})">
                                    @csrf @method('DELETE')
                                    <button class="rounded-lg border border-red-300 px-3 py-1 text-xs text-red-700">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $pendataan->links() }}</div>
    @endif
@endsection
