@php
    /** @var \App\Models\Artikel|null $artikel */
    $artikel ??= null;

    /** @var array<string, string> $kategoriList */
@endphp

<div class="space-y-4">
    <div>
        <label for="judul" class="mb-1 block text-sm font-medium">Judul artikel</label>
        <input type="text" id="judul" name="judul" maxlength="255" required
               value="{{ old('judul', $artikel?->judul) }}"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
        @error('judul')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="kategori" class="mb-1 block text-sm font-medium">Kategori</label>
        <select id="kategori" name="kategori" required
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategoriList as $key => $label)
                <option value="{{ $key }}" @selected(old('kategori', $artikel?->kategori) === $key)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('kategori')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    @if ($artikel && ! auth()->user()->isAdmin())
        {{-- Hanya admin yang mempublikasikan atau mengarsipkan; kader mempertahankan status saat ini. --}}
        <input type="hidden" name="status" value="{{ $artikel->status }}">
        <p class="text-sm text-slate-600">
            Status: <span class="font-medium">{{ ucfirst($artikel->status) }}</span>.
            Hanya admin yang dapat mempublikasikan atau mengarsipkan artikel.
        </p>
        @error('status')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    @elseif ($artikel)
        <div>
            <label for="status" class="mb-1 block text-sm font-medium">Status</label>
            <select id="status" name="status"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
                <option value="{{ \App\Models\Artikel::STATUS_DRAFT }}"
                        @selected(old('status', $artikel->status) === \App\Models\Artikel::STATUS_DRAFT)>
                    Draft
                </option>
                <option value="{{ \App\Models\Artikel::STATUS_TERBIT }}"
                        @selected(old('status', $artikel->status) === \App\Models\Artikel::STATUS_TERBIT)>
                    Terbit (Publikasikan)
                </option>
                <option value="{{ \App\Models\Artikel::STATUS_ARSIP }}"
                        @selected(old('status', $artikel->status) === \App\Models\Artikel::STATUS_ARSIP)>
                    Arsip
                </option>
            </select>
            @error('status')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
    @endif

    <div>
        <label for="isi" class="mb-1 block text-sm font-medium">Isi artikel</label>
        <textarea id="isi" name="isi" rows="12" required
                  class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">{{ old('isi', $artikel?->isi) }}</textarea>
        @error('isi')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>
</div>
