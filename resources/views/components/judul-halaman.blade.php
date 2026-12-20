{{--
    Judul halaman beserta keterangan singkat di bawahnya.
    Pemakaian: <x-judul-halaman judul="Data Posyandu" subjudul="Kelola posyandu binaan puskesmas." />
--}}
@props(['judul', 'subjudul' => null])

<div {{ $attributes->class('mb-5') }}>
    <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $judul }}</h1>
    @if ($subjudul)
        <p class="mt-1 text-sm text-slate-500">{{ $subjudul }}</p>
    @endif
</div>
