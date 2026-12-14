@extends('layouts.app')

@section('title', 'Perkembangan Anak (KPSP)')

@section('content')
    <div class="mb-4">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Riwayat Skrining Perkembangan Anak</h1>
        <p class="text-xs text-slate-500">Hasil skrining KPSP anak Anda yang dicatat kader posyandu.</p>
    </div>

    <x-catatan-medis />

    @if ($anakList->isEmpty())
        <div class="mt-4 rounded-lg border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">
            Belum ada balita yang terdaftar pada akun Anda.
        </div>
    @else
        @if ($anakList->count() > 1)
            <div class="my-4 flex flex-wrap gap-2">
                <a href="{{ route('orang-tua.skrining-kpsp.index') }}"
                   @class([
                       'rounded-full px-4 py-1.5 text-sm font-medium',
                       'bg-emerald-600 text-white' => $balitaTerpilih === null,
                       'bg-white border border-slate-300 text-slate-700 hover:bg-slate-50' => $balitaTerpilih !== null,
                   ])>
                    Semua anak
                </a>
                @foreach ($anakList as $anak)
                    <a href="{{ route('orang-tua.skrining-kpsp.index', ['balita_id' => $anak->id]) }}"
                       @class([
                           'rounded-full px-4 py-1.5 text-sm font-medium',
                           'bg-emerald-600 text-white' => $balitaTerpilih?->id === $anak->id,
                           'bg-white border border-slate-300 text-slate-700 hover:bg-slate-50' => $balitaTerpilih?->id !== $anak->id,
                       ])>
                        {{ $anak->nama }}
                    </a>
                @endforeach
            </div>
        @endif

        <div class="mt-4 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Nama Anak</th>
                        <th class="px-4 py-3">Kelompok Usia</th>
                        <th class="px-4 py-3">Jawaban "Ya"</th>
                        <th class="px-4 py-3">Hasil</th>
                        <th class="px-4 py-3">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($skrining as $item)
                        <tr>
                            <td class="px-4 py-3">{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('D MMM YYYY') }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $item->balita?->nama }}</td>
                            <td class="px-4 py-3">{{ $item->kelompok_usia_bulan }} bulan</td>
                            <td class="px-4 py-3">{{ $item->jumlah_ya }} / 10</td>
                            <td class="px-4 py-3">
                                <span @class([
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    'bg-emerald-100 text-emerald-800' => $item->hasil === 'sesuai',
                                    'bg-amber-100 text-amber-800' => $item->hasil === 'meragukan',
                                    'bg-red-100 text-red-800' => $item->hasil === 'penyimpangan',
                                ])>
                                    {{ $item->labelHasil() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->catatan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data skrining KPSP.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $skrining->links() }}</div>
    @endif
@endsection
