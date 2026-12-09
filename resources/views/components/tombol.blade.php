{{--
    Tombol atau tautan bergaya tombol.
    Pemakaian: <x-tombol>Simpan</x-tombol>
               <x-tombol :href="route('admin.posyandu.create')">Tambah</x-tombol>
               <x-tombol varian="bahaya" ukuran="kecil">Hapus</x-tombol>
    varian: primer | sekunder | bahaya     ukuran: normal | kecil
--}}
@props(['href' => null, 'varian' => 'primer', 'ukuran' => 'normal', 'type' => 'submit'])

@php
    $kelas = [
        'inline-flex items-center justify-center gap-1.5 rounded-lg font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2',
        'px-4 py-2 text-sm' => $ukuran === 'normal',
        'px-3 py-1.5 text-xs' => $ukuran === 'kecil',
        'bg-emerald-600 text-white shadow-sm hover:bg-emerald-700 active:bg-emerald-800' => $varian === 'primer',
        'border border-slate-300 bg-white text-slate-700 shadow-xs hover:border-slate-400 hover:bg-slate-50' => $varian === 'sekunder',
        'border border-red-300 bg-white text-red-700 shadow-xs hover:bg-red-50' => $varian === 'bahaya',
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($kelas) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($kelas) }}>{{ $slot }}</button>
@endif
