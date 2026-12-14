@php
    /** @var \App\Models\Posyandu|null $posyandu */
    $posyandu ??= null;
@endphp

<div class="space-y-4">
    <div>
        <label for="nama" class="mb-1 block text-sm font-medium">Nama posyandu</label>
        <input type="text" id="nama" name="nama" maxlength="100" required
               value="{{ old('nama', $posyandu?->nama) }}"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
        @error('nama')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="wilayah" class="mb-1 block text-sm font-medium">Wilayah</label>
        <input type="text" id="wilayah" name="wilayah" maxlength="100" required placeholder="Contoh: Kelurahan Sukamaju"
               value="{{ old('wilayah', $posyandu?->wilayah) }}"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
        @error('wilayah')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="alamat" class="mb-1 block text-sm font-medium">Alamat</label>
        <textarea id="alamat" name="alamat" rows="3" required
                  class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">{{ old('alamat', $posyandu?->alamat) }}</textarea>
        @error('alamat')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    @if ($posyandu)
        <div>
            <label for="status" class="mb-1 block text-sm font-medium">Status</label>
            <select id="status" name="status"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
                <option value="{{ \App\Models\Posyandu::STATUS_AKTIF }}" @selected(old('status', $posyandu->status) === \App\Models\Posyandu::STATUS_AKTIF)>Aktif</option>
                <option value="{{ \App\Models\Posyandu::STATUS_NONAKTIF }}" @selected(old('status', $posyandu->status) === \App\Models\Posyandu::STATUS_NONAKTIF)>Nonaktif</option>
            </select>
            @error('status')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
    @endif
</div>
