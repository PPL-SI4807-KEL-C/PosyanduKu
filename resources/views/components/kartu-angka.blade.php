{{--
    Kartu ringkasan berisi satu angka utama di dashboard.
    Pemakaian:
        <x-kartu-angka label="Total balita" :nilai="128" keterangan="+6 bulan ini" data-ringkasan="jumlah-balita" />
    nada  : warna keterangan, salah satu dari emerald | amber | red | slate.
    href  : jika diisi, keterangan menjadi tautan.
    Atribut data-ringkasan dipasang pada angka agar mudah diuji.
--}}
@props(['label', 'nilai', 'keterangan' => null, 'nada' => 'emerald', 'href' => null])

@php
    $warnaKeterangan = [
        'emerald' => 'text-emerald-700',
        'amber' => 'text-amber-700',
        'red' => 'text-red-600',
        'slate' => 'text-slate-500',
    ][$nada] ?? 'text-emerald-700';
@endphp

<div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
    <p class="text-sm text-slate-500">{{ $label }}</p>
    <p class="mt-1 truncate text-3xl font-extrabold tracking-tight text-slate-900" {{ $attributes->only('data-ringkasan') }}>{{ $nilai }}</p>
    @if ($keterangan)
        @if ($href)
            <a href="{{ $href }}" class="mt-1 inline-block text-xs font-semibold {{ $warnaKeterangan }} hover:underline">{{ $keterangan }}</a>
        @else
            <p class="mt-1 text-xs font-medium {{ $warnaKeterangan }}">{{ $keterangan }}</p>
        @endif
    @endif
</div>
