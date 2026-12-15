{{--
    Pilihan (select) berlabel dengan pesan galat validasi, gayanya sama dengan <x-input>.
    Pemakaian:
        <x-pilihan name="kondisi" label="Kondisi" required>
            <option value="baik">Baik</option>
        </x-pilihan>
--}}
@props(['name', 'label', 'keterangan' => null])

<div>
    <label for="{{ $attributes->get('id', $name) }}" class="mb-1.5 block text-sm font-medium text-slate-700">{{ $label }}</label>
    <select id="{{ $attributes->get('id', $name) }}" name="{{ $name }}"
            {{ $attributes->except('id')->class([
                'w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm shadow-xs',
                'border-slate-300' => ! $errors->has($name),
                'border-red-400' => $errors->has($name),
            ]) }}>
        {{ $slot }}
    </select>
    @if ($keterangan)
        <p class="mt-1.5 text-xs text-slate-500">{{ $keterangan }}</p>
    @endif
    @error($name)
        <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
