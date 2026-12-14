{{--
    Petak menu di dashboard. Tanpa href, petak tampil sebagai "segera hadir" (tidak bisa diklik).
    Pemakaian: <x-menu-kartu :href="route('skdn.index')" ikon="berkas" warna="emerald"
                             judul="Laporan SKDN" keterangan="Kelola laporan bulanan SKDN" />
    warna: emerald | sky | amber | rose
--}}
@props(['href' => null, 'ikon' => 'kisi', 'judul', 'keterangan' => null, 'warna' => 'emerald'])

@php
    $warnaIkon = [
        'emerald' => 'bg-emerald-100 text-emerald-700 group-hover:bg-emerald-600 group-hover:text-white',
        'sky' => 'bg-sky-100 text-sky-700 group-hover:bg-sky-600 group-hover:text-white',
        'amber' => 'bg-amber-100 text-amber-700 group-hover:bg-amber-500 group-hover:text-white',
        'rose' => 'bg-rose-100 text-rose-700 group-hover:bg-rose-600 group-hover:text-white',
    ][$warna] ?? 'bg-emerald-100 text-emerald-700 group-hover:bg-emerald-600 group-hover:text-white';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class('group flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md') }}>
        <span class="flex size-12 shrink-0 items-center justify-center rounded-xl transition {{ $warnaIkon }}">
            <x-ikon :nama="$ikon" class="size-6" />
        </span>
        <span class="min-w-0 flex-1">
            <span class="block font-semibold text-slate-900">{{ $judul }}</span>
            @if ($keterangan)
                <span class="mt-0.5 block text-sm text-slate-500">{{ $keterangan }}</span>
            @endif
        </span>
        <x-ikon nama="panah" class="size-4 shrink-0 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-emerald-600" />
    </a>
@else
    <div {{ $attributes->class('flex items-center gap-4 rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-5') }}>
        <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-slate-200/70 text-slate-400">
            <x-ikon :nama="$ikon" class="size-6" />
        </span>
        <span class="min-w-0 flex-1">
            <span class="block font-semibold text-slate-400">{{ $judul }}</span>
            @if ($keterangan)
                <span class="mt-0.5 block text-sm text-slate-400">{{ $keterangan }}</span>
            @endif
        </span>
    </div>
@endif
