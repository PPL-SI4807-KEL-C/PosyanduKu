{{--
    Lencana kondisi dan penanda kalibrasi satu alat inventaris (PBI-03).
    Pemakaian: <x-status-alat :alat="$item" />
--}}
@props(['alat'])

<div class="flex flex-wrap gap-1.5">
    <span @class([
        'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium',
        'bg-emerald-100 text-emerald-800' => ! $alat->isRusak(),
        'bg-red-100 text-red-800' => $alat->isRusak(),
    ])>
        <span @class(['size-1.5 rounded-full', 'bg-emerald-500' => ! $alat->isRusak(), 'bg-red-500' => $alat->isRusak()])></span>
        {{ $alat->isRusak() ? 'Rusak' : 'Baik' }}
    </span>

    @if ($alat->isPerluKalibrasi())
        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800">
            {{ $alat->tanggal_kalibrasi ? 'Kalibrasi > 1 tahun' : 'Belum dikalibrasi' }}
        </span>
    @endif
</div>
