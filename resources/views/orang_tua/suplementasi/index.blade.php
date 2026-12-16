@extends('layouts.app')

@section('title', 'Riwayat Vitamin A dan Obat Cacing — PosyanduKu')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Riwayat Vitamin A dan Obat Cacing</h1>
        <p class="mt-1 text-sm text-gray-500">Catatan pemberian untuk anak Anda.</p>
    </div>

    <form method="GET" action="{{ route('orang-tua.suplementasi.index') }}" class="mb-4 flex flex-col gap-2 sm:flex-row">
        <label for="balita_id" class="sr-only">Pilih anak</label>
        <select id="balita_id" name="balita_id" class="rounded-lg border-gray-300">
            <option value="">Semua anak</option>
            @foreach ($anakList as $anak)
                <option value="{{ $anak->id }}" @selected($balitaId == $anak->id)>{{ $anak->nama }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white">Filter</button>
        <a href="{{ route('orang-tua.suplementasi.index') }}" class="rounded-lg bg-gray-100 px-4 py-2 text-center text-sm text-gray-700">Reset</a>
    </form>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Balita</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Dosis</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($riwayat as $item)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3">{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $item->balita->nama }}</td>
                        <td class="px-4 py-3">{{ $item->label_jenis }}</td>
                        <td class="px-4 py-3">{{ $item->dosis }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada catatan suplementasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $riwayat->links() }}</div>
@endsection
