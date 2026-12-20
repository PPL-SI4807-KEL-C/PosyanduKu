{{--
    Kotak ringkasan satu angka/teks di dashboard.
    Pemakaian: <x-ringkas label="Status" warna="emerald" ikon="centang">Aktif</x-ringkas>
    warna: emerald | sky | amber | rose
--}}
@props(['label', 'ikon' => 'kisi', 'warna' => 'emerald'])

@php
    $warnaIkon = [
        'emerald' => 'bg-emerald-100 text-emerald-700',
        'sky' => 'bg-sky-100 text-sky-700',
        'amber' => 'bg-amber-100 text-amber-700',
        'rose' => 'bg-rose-100 text-rose-700',
    ][$warna] ?? 'bg-emerald-100 text-emerald-700';
@endphp

<div {{ $attributes->class('flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm') }}>
    <span class="flex size-12 shrink-0 items-center justify-center rounded-xl {{ $warnaIkon }}">
        <x-ikon :nama="$ikon" class="size-6" />
    </span>
    <div class="min-w-0">
        <p class="text-sm text-slate-500">{{ $label }}</p>
        <p class="truncate text-lg font-bold text-slate-900">{{ $slot }}</p>
    </div>
</div>
