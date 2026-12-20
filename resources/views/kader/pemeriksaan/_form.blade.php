@php
    /** @var \App\Models\Pemeriksaan|null $pemeriksaan */
    $pemeriksaan ??= null;
@endphp

<div class="space-y-4">
    @if (! $pemeriksaan)
        <div>
            <label for="balita_id" class="mb-1 block text-sm font-medium">Balita</label>
            <select id="balita_id" name="balita_id" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                <option value="">-- Pilih Balita --</option>
                @foreach ($balitaList as $b)
                    <option value="{{ $b->id }}" @selected(old('balita_id') == $b->id)>
                        {{ $b->nama }} ({{ $b->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}, lahir {{ \Carbon\Carbon::parse($b->tgl_lahir)->isoFormat('D MMM Y') }})
                    </option>
                @endforeach
            </select>
            @error('balita_id')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
    @else
        <div class="rounded-lg bg-slate-50 p-3 text-sm text-slate-700">
            Balita: <span class="font-semibold">{{ $pemeriksaan->balita?->nama }}</span> ·
            {{ $pemeriksaan->balita?->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} ·
            Umur saat ini: {{ $pemeriksaan->umur_bulan }} bulan
        </div>
    @endif

    <div>
        <label for="tanggal" class="mb-1 block text-sm font-medium">Tanggal Pemeriksaan</label>
        <input type="date" id="tanggal" name="tanggal" max="{{ today()->toDateString() }}" required
               value="{{ old('tanggal', $pemeriksaan?->tanggal?->toDateString() ?? today()->toDateString()) }}"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
        @error('tanggal')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
            <label for="berat" class="mb-1 block text-sm font-medium">Berat Badan (kg)</label>
            <input type="number" step="0.01" min="0.1" max="50" id="berat" name="berat" required placeholder="Contoh: 8.5"
                   value="{{ old('berat', $pemeriksaan?->berat) }}"
                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
            @error('berat')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="tinggi" class="mb-1 block text-sm font-medium">Tinggi Badan (cm)</label>
            <input type="number" step="0.1" min="1" max="200" id="tinggi" name="tinggi" required placeholder="Contoh: 72.0"
                   value="{{ old('tinggi', $pemeriksaan?->tinggi) }}"
                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
            @error('tinggi')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="lingkar_kepala" class="mb-1 block text-sm font-medium">Lingkar Kepala (cm)</label>
            <input type="number" step="0.1" min="1" max="60" id="lingkar_kepala" name="lingkar_kepala" placeholder="Opsional"
                   value="{{ old('lingkar_kepala', $pemeriksaan?->lingkar_kepala) }}"
                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
            @error('lingkar_kepala')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    @if ($pemeriksaan)
        <div>
            <label for="alasan_koreksi" class="mb-1 block text-sm font-medium">Alasan Koreksi <span class="text-red-600">*</span></label>
            <textarea id="alasan_koreksi" name="alasan_koreksi" rows="2" required placeholder="Jelaskan alasan koreksi data..."
                      class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">{{ old('alasan_koreksi', $pemeriksaan->alasan_koreksi) }}</textarea>
            @error('alasan_koreksi')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
    @endif
</div>
