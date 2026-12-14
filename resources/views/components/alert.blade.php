{{--
    Pesan status. Pemakaian: <x-alert jenis="sukses">Data tersimpan.</x-alert>
    jenis: sukses | gagal | info
--}}
@props(['jenis' => 'info'])

<div {{ $attributes->class([
    'mb-4 flex items-start gap-3 rounded-xl border px-4 py-3 text-sm shadow-xs',
    'border-emerald-200 bg-emerald-50 text-emerald-900' => $jenis === 'sukses',
    'border-red-200 bg-red-50 text-red-900' => $jenis === 'gagal',
    'border-sky-200 bg-sky-50 text-sky-900' => $jenis === 'info',
]) }} role="{{ $jenis === 'gagal' ? 'alert' : 'status' }}">
    @php
        $warnaIkon = match ($jenis) {
            'sukses' => 'text-emerald-600',
            'gagal' => 'text-red-600',
            default => 'text-sky-600',
        };
    @endphp
    <x-ikon :nama="$jenis === 'sukses' ? 'centang' : 'tanda'" class="mt-0.5 size-5 {{ $warnaIkon }}" />
    <div class="min-w-0 flex-1">{{ $slot }}</div>
</div>
