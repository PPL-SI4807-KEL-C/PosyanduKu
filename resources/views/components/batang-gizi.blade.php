{{--
    Batang persentase status gizi balita (pemeriksaan terakhir tiap balita).
    Pemakaian: <x-batang-gizi :status-gizi="$ringkasan['status_gizi']" />
--}}
@props(['statusGizi'])

@php
    $warna = [
        'Gizi baik' => 'bg-emerald-500',
        'Gizi kurang' => 'bg-amber-400',
        'Gizi buruk' => 'bg-red-500',
        'Risiko gizi lebih' => 'bg-sky-300',
        'Gizi lebih' => 'bg-sky-500',
    ];
@endphp

@if ($statusGizi === [])
    <p class="text-sm text-slate-500">Belum ada data pemeriksaan.</p>
@else
    <ul class="space-y-3">
        @foreach ($statusGizi as $baris)
            <li>
                <div class="flex justify-between gap-3 text-sm">
                    <span class="font-medium text-slate-700">{{ $baris['status'] }}</span>
                    <span class="text-slate-500">{{ $baris['jumlah'] }} balita · <span class="font-semibold text-slate-700">{{ $baris['persen'] }}%</span></span>
                </div>
                <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-2 rounded-full {{ $warna[$baris['status']] ?? 'bg-slate-400' }}" style="width: {{ $baris['persen'] }}%"></div>
                </div>
            </li>
        @endforeach
    </ul>
@endif
