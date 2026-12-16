@php
    /** @var \App\Models\StandarAntropometri|null $standar */
    $standar ??= null;
@endphp

<div class="space-y-4">
    @if (! $standar)
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="indeks" class="mb-1 block text-sm font-medium">Indeks Standar</label>
                <select id="indeks" name="indeks" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                    <option value="">-- Pilih Indeks --</option>
                    @foreach (\App\Models\StandarAntropometri::INDEKS as $idx)
                        <option value="{{ $idx }}" @selected(old('indeks') === $idx)>
                            {{ $idx }} ({{ \App\Models\StandarAntropometri::LABEL_INDEKS[$idx] }})
                        </option>
                    @endforeach
                </select>
                @error('indeks')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jenis_kelamin" class="mb-1 block text-sm font-medium">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki (L)</option>
                    <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan (P)</option>
                </select>
                @error('jenis_kelamin')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="umur_bulan" class="mb-1 block text-sm font-medium">Umur (Bulan)</label>
                <input type="number" id="umur_bulan" name="umur_bulan" min="0" max="60"
                       value="{{ old('umur_bulan') }}" placeholder="Wajib untuk BB/U & TB/U (0-60)"
                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
                <p class="mt-1 text-xs text-slate-500">Khusus indeks BB/U dan TB/U.</p>
                @error('umur_bulan')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tinggi_cm" class="mb-1 block text-sm font-medium">Tinggi Badan (cm)</label>
                <input type="number" step="0.1" id="tinggi_cm" name="tinggi_cm" min="45" max="120"
                       value="{{ old('tinggi_cm') }}" placeholder="Wajib untuk BB/TB (contoh: 65.5)"
                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
                <p class="mt-1 text-xs text-slate-500">Khusus indeks BB/TB.</p>
                @error('tinggi_cm')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
        </div>
    @else
        <div class="rounded-lg bg-slate-50 p-3 text-sm text-slate-700">
            <span class="font-semibold">{{ $standar->labelIndeks() }} ({{ $standar->indeks }})</span> ·
            {{ $standar->labelJenisKelamin() }} ·
            @if ($standar->indeks === 'BB/TB')
                Tinggi: {{ $standar->tinggi_cm }} cm
            @else
                Umur: {{ $standar->umur_bulan }} bulan
            @endif
        </div>
    @endif

    <div class="border-t border-slate-200 pt-4">
        <h3 class="mb-2 text-sm font-semibold text-slate-800">Nilai Standar Deviasi (Wajib berurutan naik)</h3>
        <p class="mb-3 text-xs text-slate-500">Pastikan nilai −3 SD &lt; −2 SD &lt; −1 SD &lt; Median &lt; +1 SD &lt; +2 SD &lt; +3 SD.</p>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div>
                <label for="sd_min3" class="mb-1 block text-xs font-medium text-slate-600">−3 SD</label>
                <input type="number" step="0.01" id="sd_min3" name="sd_min3" required
                       value="{{ old('sd_min3', $standar?->sd_min3) }}"
                       class="w-full rounded-lg border border-slate-300 bg-white px-2 py-1.5 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
            </div>
            <div>
                <label for="sd_min2" class="mb-1 block text-xs font-medium text-slate-600">−2 SD</label>
                <input type="number" step="0.01" id="sd_min2" name="sd_min2" required
                       value="{{ old('sd_min2', $standar?->sd_min2) }}"
                       class="w-full rounded-lg border border-slate-300 bg-white px-2 py-1.5 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
            </div>
            <div>
                <label for="sd_min1" class="mb-1 block text-xs font-medium text-slate-600">−1 SD</label>
                <input type="number" step="0.01" id="sd_min1" name="sd_min1" required
                       value="{{ old('sd_min1', $standar?->sd_min1) }}"
                       class="w-full rounded-lg border border-slate-300 bg-white px-2 py-1.5 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
            </div>
            <div>
                <label for="median" class="mb-1 block text-xs font-medium text-slate-800">Median (0)</label>
                <input type="number" step="0.01" id="median" name="median" required
                       value="{{ old('median', $standar?->median) }}"
                       class="w-full rounded-lg border border-emerald-400 bg-emerald-50/30 px-2 py-1.5 text-sm font-semibold focus:border-emerald-600 focus:outline-none">
            </div>
            <div>
                <label for="sd_plus1" class="mb-1 block text-xs font-medium text-slate-600">+1 SD</label>
                <input type="number" step="0.01" id="sd_plus1" name="sd_plus1" required
                       value="{{ old('sd_plus1', $standar?->sd_plus1) }}"
                       class="w-full rounded-lg border border-slate-300 bg-white px-2 py-1.5 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
            </div>
            <div>
                <label for="sd_plus2" class="mb-1 block text-xs font-medium text-slate-600">+2 SD</label>
                <input type="number" step="0.01" id="sd_plus2" name="sd_plus2" required
                       value="{{ old('sd_plus2', $standar?->sd_plus2) }}"
                       class="w-full rounded-lg border border-slate-300 bg-white px-2 py-1.5 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
            </div>
            <div>
                <label for="sd_plus3" class="mb-1 block text-xs font-medium text-slate-600">+3 SD</label>
                <input type="number" step="0.01" id="sd_plus3" name="sd_plus3" required
                       value="{{ old('sd_plus3', $standar?->sd_plus3) }}"
                       class="w-full rounded-lg border border-slate-300 bg-white px-2 py-1.5 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
            </div>
        </div>
        @error('sd_min3')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>
</div>
