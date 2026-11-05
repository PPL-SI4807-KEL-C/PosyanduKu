{{--
    Pesan status. Pemakaian: <x-alert jenis="sukses">Data tersimpan.</x-alert>
    jenis: sukses | gagal | info
--}}
@props(['jenis' => 'info'])

<div {{ $attributes->class([
    'mb-4 rounded border px-4 py-3 text-sm',
    'border-emerald-300 bg-emerald-50 text-emerald-800' => $jenis === 'sukses',
    'border-red-300 bg-red-50 text-red-800' => $jenis === 'gagal',
    'border-sky-300 bg-sky-50 text-sky-800' => $jenis === 'info',
]) }} role="{{ $jenis === 'gagal' ? 'alert' : 'status' }}">
    {{ $slot }}
</div>
