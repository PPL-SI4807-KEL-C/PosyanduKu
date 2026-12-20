@extends('layouts.app')

@section('title', 'Konsultasi')

@section('content')
    <div class="space-y-5">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Tanya Bidan</h1>
                <p class="text-sm text-slate-500">Pertanyaan tentang kesehatan anak Anda.</p>
            </div>
            <x-tombol :href="route('orang-tua.konsultasi.create')">Ajukan Pertanyaan</x-tombol>
        </div>

        <x-kartu>
            <x-tabel :data="$konsultasi" :kolom="['Judul', 'Anak', 'Status', 'Tanggal', '']">
                @foreach ($konsultasi as $item)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $item->judul }}</td>
                        <td class="px-4 py-3">{{ $item->balita?->nama ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-1 text-xs {{ $item->isBelumDijawab() ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                {{ $item->labelStatus() }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $item->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <x-tombol :href="route('orang-tua.konsultasi.show', $item)" ukuran="kecil" varian="sekunder">Detail</x-tombol>
                        </td>
                    </tr>
                @endforeach
            </x-tabel>
            {{ $konsultasi->links() }}
        </x-kartu>
    </div>
@endsection
