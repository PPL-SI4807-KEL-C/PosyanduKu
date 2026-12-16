@extends('layouts.app')

@section('title', 'Vitamin A dan Obat Cacing — PosyanduKu')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Vitamin A dan Obat Cacing</h1>
            <p class="mt-1 text-sm text-gray-500">Riwayat pemberian dan rekap suplementasi balita.</p>
        </div>
        <a href="{{ route('kader.suplementasi.create') }}"
           class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
            + Catat Pemberian
        </a>
    </div>

    <section class="mb-6 rounded-lg bg-white p-4 shadow-sm">
        <h2 class="mb-3 text-sm font-semibold text-gray-700">Rekap Periode {{ \Illuminate\Support\Carbon::parse($periode.'-01')->translatedFormat('F Y') }}</h2>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            @foreach (\App\Models\Suplementasi::JENIS_LABEL as $jenis => $label)
                <div class="rounded-lg border border-gray-100 bg-gray-50 p-3">
                    <p class="text-sm text-gray-600">{{ $label }}</p>
                    <p class="mt-1 text-xl font-semibold text-emerald-700">{{ $rekap[$jenis] ?? 0 }}</p>
                    <p class="text-xs text-gray-500">pemberian</p>
                </div>
            @endforeach
        </div>
    </section>

    <form method="GET" action="{{ route('kader.suplementasi.index') }}" class="mb-4 flex flex-col gap-3 sm:flex-row">
        <label class="flex flex-1 flex-col gap-1 text-sm text-gray-600">
            Periode
            <input type="month" name="periode" value="{{ $periode }}"
                   class="rounded-lg border-gray-300 px-3 py-2 shadow-sm">
        </label>
        <label class="flex flex-1 flex-col gap-1 text-sm text-gray-600">
            Balita
            <select name="balita_id" class="rounded-lg border-gray-300 px-3 py-2 shadow-sm">
                <option value="">Semua balita</option>
                @foreach ($balitaList as $balita)
                    <option value="{{ $balita->id }}" @selected(request('balita_id') == $balita->id)>{{ $balita->nama }}</option>
                @endforeach
            </select>
        </label>
        <div class="flex items-end gap-2">
            <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">Filter</button>
            <a href="{{ route('kader.suplementasi.index') }}" class="rounded-lg bg-gray-100 px-4 py-2 text-sm text-gray-700 hover:bg-gray-200">Reset</a>
        </div>
    </form>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Balita</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Dosis</th>
                    <th class="px-4 py-3">Kader</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($riwayat as $item)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3">{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $item->balita->nama }}</td>
                        <td class="px-4 py-3">{{ $item->label_jenis }}</td>
                        <td class="px-4 py-3">{{ $item->dosis }}</td>
                        <td class="px-4 py-3">{{ $item->kader->user->name ?? '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <a href="{{ route('kader.suplementasi.show', $item) }}" class="font-medium text-emerald-700 hover:underline">Detail</a>
                            <a href="{{ route('kader.suplementasi.edit', $item) }}" class="ml-2 font-medium text-blue-700 hover:underline">Ubah</a>
                            <form action="{{ route('kader.suplementasi.destroy', $item) }}" method="POST" class="ml-2 inline"
                                  onsubmit="return confirm('Yakin ingin menghapus catatan pemberian ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada catatan pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $riwayat->links() }}</div>
@endsection
