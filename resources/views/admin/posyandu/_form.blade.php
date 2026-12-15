@php
    /** @var \App\Models\Posyandu|null $posyandu */
    $posyandu ??= null;
@endphp

<div class="grid gap-x-5 gap-y-4 sm:grid-cols-2">
    <x-input name="nama" label="Nama posyandu" maxlength="100" required :value="$posyandu?->nama"
             placeholder="Contoh: Posyandu Melati 01" />

    <x-input name="wilayah" label="Wilayah" maxlength="100" required :value="$posyandu?->wilayah"
             placeholder="Contoh: Kelurahan Sukamaju" />

    <div @class(['sm:col-span-2' => ! $posyandu])>
        <label for="alamat" class="mb-1.5 block text-sm font-medium text-slate-700">Alamat</label>
        <textarea id="alamat" name="alamat" rows="3" required placeholder="Contoh: Balai Warga RW 01"
                  @class([
                      'w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm shadow-xs',
                      'border-slate-300' => ! $errors->has('alamat'),
                      'border-red-400' => $errors->has('alamat'),
                  ])>{{ old('alamat', $posyandu?->alamat) }}</textarea>
        @error('alamat')
            <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    @if ($posyandu)
        <x-pilihan name="status" label="Status">
            <option value="{{ \App\Models\Posyandu::STATUS_AKTIF }}" @selected(old('status', $posyandu->status) === \App\Models\Posyandu::STATUS_AKTIF)>Aktif</option>
            <option value="{{ \App\Models\Posyandu::STATUS_NONAKTIF }}" @selected(old('status', $posyandu->status) === \App\Models\Posyandu::STATUS_NONAKTIF)>Nonaktif</option>
        </x-pilihan>
    @endif
</div>
