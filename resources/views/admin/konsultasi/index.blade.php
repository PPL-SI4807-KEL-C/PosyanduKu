@extends('layouts.app')

@section('title', 'Konsultasi')

@section('content')
    <div class="space-y-5">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Konsultasi Orang Tua</h1>
            <p class="text-sm text-slate-500">Daftar pertanyaan yang diajukan kepada bidan.</p>
        </div>

        <form method="GET" class="flex items-end gap-2">
            <div>
                <label for="status" class="mb-1 block text-sm font-medium">Status</label>
                <select id="status" name="status" class="rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs">
                    <option value="">Semua</option>
                    @foreach (['menunggu' => 'Menunggu', 'dijawab' => 'Dijawab', 'ditutup' => 'Ditutup'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <x-tombol type="submit" varian="sekunder">Tampilkan</x-tombol>
        </form>

        <x-kartu>
            <x-tabel :data="$konsultasi" :kolom="['Judul', 'Orang Tua', 'Anak', 'Status', 'Tanggal', '']">
                @foreach ($konsultasi as $item)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $item->judul }}</td>
                        <td class="px-4 py-3">{{ $item->orangTua?->user?->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $item->balita?->nama ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $item->labelStatus() }}</td>
                        <td class="px-4 py-3">{{ $item->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <x-tombol :href="route('admin.konsultasi.show', $item)" ukuran="kecil" varian="sekunder">Buka</x-tombol>
                        </td>
                    </tr>
                @endforeach
            </x-tabel>
            {{ $konsultasi->links() }}
        </x-kartu>
    </div>
@endsection
