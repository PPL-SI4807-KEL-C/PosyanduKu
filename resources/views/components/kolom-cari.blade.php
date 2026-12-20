{{--
    Kolom pencarian berikon untuk baris alat di atas tabel.
    Pemakaian: <x-kolom-cari :value="$cari" placeholder="Cari nama posyandu" />
--}}
@props(['name' => 'cari', 'value' => '', 'placeholder' => 'Cari...', 'label' => null])

<div {{ $attributes->class('relative w-full sm:w-72') }}>
    <label for="{{ $name }}" class="sr-only">{{ $label ?? $placeholder }}</label>
    <x-ikon nama="cari" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
    <input type="search" id="{{ $name }}" name="{{ $name }}" value="{{ $value }}" placeholder="{{ $placeholder }}"
           class="w-full rounded-lg border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm shadow-xs">
</div>
