@php
    /** @var \App\Models\SkriningKpsp|null $skrining */
    $skrining ??= null;

    /** @var \Illuminate\Database\Eloquent\Collection $balitaList */
    /** @var list<int> $kelompokUsia */
@endphp

<div class="space-y-4">
    <div>
        <label for="balita_id" class="mb-1 block text-sm font-medium">Balita</label>
        <select id="balita_id" name="balita_id" required
                @disabled($skrining !== null)
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none sm:max-w-sm disabled:bg-slate-100 disabled:text-slate-500">
            <option value="">-- Pilih balita --</option>
            @foreach ($balitaList as $balita)
                <option value="{{ $balita->id }}"
                        @selected(old('balita_id', $skrining?->balita_id) == $balita->id)>
                    {{ $balita->nama }}
                </option>
            @endforeach
        </select>
        @if ($skrining)
            <p class="mt-1 text-xs text-slate-500">Balita tidak dapat diubah setelah skrining dicatat.</p>
        @endif
        @error('balita_id')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="tanggal" class="mb-1 block text-sm font-medium">Tanggal skrining</label>
        <input type="date" id="tanggal" name="tanggal" required
               max="{{ today()->toDateString() }}"
               value="{{ old('tanggal', $skrining?->tanggal) }}"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
        @error('tanggal')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="kelompok_usia_bulan" class="mb-1 block text-sm font-medium">Kelompok usia KPSP (bulan)</label>
        <select id="kelompok_usia_bulan" name="kelompok_usia_bulan" required
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
            <option value="">-- Pilih kelompok usia --</option>
            @foreach ($kelompokUsia as $usia)
                <option value="{{ $usia }}"
                        @selected(old('kelompok_usia_bulan', $skrining?->kelompok_usia_bulan) == $usia)>
                    {{ $usia }} bulan
                </option>
            @endforeach
        </select>
        @error('kelompok_usia_bulan')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="jumlah_ya" class="mb-1 block text-sm font-medium">
            Jumlah jawaban "Ya" (0–10)
        </label>
        <input type="number" id="jumlah_ya" name="jumlah_ya" min="0" max="10" required
               value="{{ old('jumlah_ya', $skrining?->jumlah_ya) }}"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
        <p class="mt-1 text-xs text-slate-500">
            9–10 = Sesuai &bull; 7–8 = Meragukan &bull; ≤6 = Penyimpangan
        </p>
        @error('jumlah_ya')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="catatan" class="mb-1 block text-sm font-medium">Catatan (opsional)</label>
        <textarea id="catatan" name="catatan" rows="3" maxlength="255"
                  class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">{{ old('catatan', $skrining?->catatan) }}</textarea>
        @error('catatan')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>
</div>
