{{--
    Kotak konten berjudul. Pemakaian: <x-kartu judul="Status Gizi">...</x-kartu>
--}}
@props(['judul' => null])

<section {{ $attributes->class('rounded border border-slate-200 bg-white p-4') }}>
    @if ($judul)
        <h2 class="mb-3 text-base font-semibold">{{ $judul }}</h2>
    @endif
    {{ $slot }}
</section>
