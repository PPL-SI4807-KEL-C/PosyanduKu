@extends('layouts.app')

@section('title', 'Skrining Perkembangan Anak (KPSP)')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Skrining Perkembangan Anak (KPSP)</h1>

        <a href="{{ route('kader.skrining-kpsp.create') }}"
           class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
            Catat Skrining
        </a>
    </div>

    {{-- Filter per balita --}}
    <form method="GET" action="{{ route('kader.skrining-kpsp.index') }}" class="mb-4 flex gap-2">
        <label for="balita_id" class="sr-only">Filter balita</label>
        <select id="balita_id" name="balita_id"
                class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
            <option value="">-- Semua balita --</option>
            @foreach ($balitaList as $balita)
                <option value="{{ $balita->id }}" @selected($balitaAktif === $balita->id)>
                    {{ $balita->nama }}
                </option>
            @endforeach
        </select>
        <button type="submit"
                class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm hover:bg-slate-100">
            Filter
        </button>
        @if ($balitaAktif)
            <a href="{{ route('kader.skrining-kpsp.index') }}"
               class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm hover:bg-slate-100">
                Reset
            </a>
        @endif
    </form>

    @if ($skrining->isEmpty())
        <p class="rounded-lg border border-dashed border-slate-300 bg-white px-4 py-8 text-center text-sm text-slate-500">
            Belum ada data skrining KPSP.
        </p>
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-4 py-2 font-medium">Balita</th>
                        <th class="px-4 py-2 font-medium">Tanggal</th>
                        <th class="hidden px-4 py-2 font-medium md:table-cell">Kelompok Usia</th>
                        <th class="px-4 py-2 font-medium">Jml. Ya</th>
                        <th class="px-4 py-2 font-medium">Hasil</th>
                        <th class="px-4 py-2 font-medium"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($skrining as $item)
                        <tr>
                            <td class="px-4 py-2 font-medium">{{ $item->balita?->nama ?? '-' }}</td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('D MMM YYYY') }}</td>
                            <td class="hidden px-4 py-2 md:table-cell">{{ $item->kelompok_usia_bulan }} bulan</td>
                            <td class="px-4 py-2 text-center">{{ $item->jumlah_ya }}/10</td>
                            <td class="px-4 py-2">
                                <span @class([
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    'bg-emerald-100 text-emerald-800' => $item->hasil === 'sesuai',
                                    'bg-amber-100 text-amber-800' => $item->hasil === 'meragukan',
                                    'bg-red-100 text-red-800' => $item->hasil === 'penyimpangan',
                                ])>
                                    {{ $item->labelHasil() }}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('kader.skrining-kpsp.show', $item) }}"
                                       class="rounded-lg border border-slate-300 bg-white px-3 py-1 shadow-xs text-xs hover:bg-slate-100">
                                        Detail
                                    </a>
                                    <a href="{{ route('kader.skrining-kpsp.edit', $item) }}"
                                       class="rounded-lg border border-slate-300 bg-white px-3 py-1 shadow-xs text-xs hover:bg-slate-100">
                                        Ubah
                                    </a>
                                    <form method="POST" action="{{ route('kader.skrining-kpsp.destroy', $item) }}"
                                          onsubmit="return confirm({{ Js::from('Hapus data skrining KPSP '.$item->balita?->nama.'? Data yang dihapus tidak dapat dikembalikan.') }})">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg border border-red-300 px-3 py-1 text-xs text-red-700 hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $skrining->links() }}
        </div>
    @endif
@endsection
