{{--
    Input form berlabel dengan pesan galat validasi.
    Pemakaian: <x-input name="nama" label="Nama posyandu" :value="$posyandu?->nama" required />
    Nilai lama (old()) otomatis dipakai setelah validasi gagal.
--}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'keterangan' => null])

<div>
    <label for="{{ $attributes->get('id', $name) }}" class="mb-1 block text-sm font-medium">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $attributes->get('id', $name) }}" name="{{ $name }}"
           value="{{ old($name, $value) }}"
           {{ $attributes->except('id')->class([
               'w-full rounded border px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none',
               'border-slate-300' => ! $errors->has($name),
               'border-red-400' => $errors->has($name),
           ]) }}>
    @if ($keterangan)
        <p class="mt-1 text-xs text-slate-500">{{ $keterangan }}</p>
    @endif
    @error($name)
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
