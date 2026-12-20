@extends('layouts.app')

@section('title', 'Rujukan Balita')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Rujukan Balita</h1>
            <p class="text-xs text-slate-500">Tindak lanjut pemeriksaan balita yang berisiko.</p>
        </div>

        @if ($user->isKader())
            <x-tombol :href="route('kader.rujukan.create')">Buat Rujukan</x-tombol>
        @endif
    </div>

    <x-tabel :data="$rujukanList"
             :kolom="['Balita', 'Tanggal Pemeriksaan', 'Alasan', 'Status', '']"
             kosong="Belum ada data rujukan.">
        @foreach ($rujukanList as $item)
            @php
                $statusClass = match ($item->status) {
                    'menunggu' => 'bg-amber-100 text-amber-800',
                    'diterima' => 'bg-emerald-100 text-emerald-800',
                    'ditolak' => 'bg-red-100 text-red-800',
                    'dibatalkan' => 'bg-slate-100 text-slate-700',
                };
                $prefix = $user->isOrangTua() ? 'orang-tua' : ($user->isAdmin() ? 'admin' : 'kader');
                $detailRoute = $prefix.'.rujukan.show';
            @endphp
            <tr>
                <td class="px-4 py-2 font-medium">{{ $item->balita?->nama ?? '-' }}</td>
                <td class="px-4 py-2">{{ $item->pemeriksaan?->tanggal?->format('d/m/Y') ?? '-' }}</td>
                <td class="px-4 py-2">{{ \Illuminate\Support\Str::limit($item->alasan, 80) }}</td>
                <td class="px-4 py-2">
                    <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $statusClass }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>
                <td class="px-4 py-2 text-right">
                    <x-tombol :href="route($detailRoute, $item)" varian="sekunder" ukuran="kecil">Detail</x-tombol>
                </td>
            </tr>
        @endforeach
    </x-tabel>

    <div class="mt-4">{{ $rujukanList->links() }}</div>
@endsection
