@php
    /** @var \App\Models\JadwalPosyandu|null $jadwal */
    $jadwal ??= null;
    /** @var \App\Models\Posyandu|null $posyandu */
    $posyandu ??= $jadwal?->posyandu;
@endphp

<div class="space-y-4">
    {{-- Info Posyandu Terkait --}}
    @if ($posyandu)
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-xs text-emerald-800">
            <span class="font-semibold">Posyandu:</span> {{ $posyandu->nama }} ({{ $posyandu->wilayah }})
            <p class="mt-0.5 text-emerald-700">Kegiatan ini akan otomatis didaftarkan dan terhubung ke posyandu Anda.</p>
        </div>
    @endif

    {{-- Tanggal Kegiatan --}}
    <div>
        <label for="tanggal" class="mb-1 block text-sm font-medium">Tanggal Kegiatan <span class="text-red-500">*</span></label>
        <input type="date" id="tanggal" name="tanggal" required
               min="{{ today()->toDateString() }}"
               value="{{ old('tanggal', $jadwal?->tanggal?->format('Y-m-d')) }}"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
        <p class="mt-1 text-xs text-slate-500">Tanggal tidak boleh di masa lampau.</p>
        @error('tanggal')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    {{-- Jam Kegiatan --}}
    <div>
        <label for="jam" class="mb-1 block text-sm font-medium">Jam Pelaksanaan <span class="text-red-500">*</span></label>
        <input type="time" id="jam" name="jam" required
               value="{{ old('jam', $jadwal?->jam_formatted ?? substr($jadwal?->jam ?? '', 0, 5)) }}"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
        <p class="mt-1 text-xs text-slate-500">Format waktu JJ:MM (contoh: 08:30 WIB).</p>
        @error('jam')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    {{-- Lokasi Kegiatan --}}
    <div>
        <label for="lokasi" class="mb-1 block text-sm font-medium">Lokasi Kegiatan <span class="text-red-500">*</span></label>
        <input type="text" id="lokasi" name="lokasi" maxlength="255" required
               placeholder="Contoh: Balai Warga RW 05 / Pos RT 02"
               value="{{ old('lokasi', $jadwal?->lokasi) }}"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">
        @error('lokasi')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    {{-- Deskripsi / Rencana Kegiatan --}}
    <div>
        <label for="kegiatan" class="mb-1 block text-sm font-medium">Rencana / Agenda Kegiatan <span class="text-red-500">*</span></label>
        <textarea id="kegiatan" name="kegiatan" rows="4" maxlength="1000" required
                  placeholder="Deskripsi kegiatan posyandu, misalnya: Penimbangan balita rutin, pengukuran tinggi badan, imunisasi campak & DPT, serta pemberian vitamin A dan PMT biskuit."
                  class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm focus:border-emerald-600 focus:outline-none">{{ old('kegiatan', $jadwal?->kegiatan) }}</textarea>
        <p class="mt-1 text-xs text-slate-500">Maksimal 1000 karakter.</p>
        @error('kegiatan')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status (hanya tampil saat update jika diperlukan) --}}
    @if ($jadwal)
        <div>
            <label for="status" class="mb-1 block text-sm font-medium">Status Kegiatan</label>
            <select id="status" name="status"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
                <option value="{{ \App\Models\JadwalPosyandu::STATUS_DIJADWALKAN }}" @selected(old('status', $jadwal->status) === \App\Models\JadwalPosyandu::STATUS_DIJADWALKAN)>Dijadwalkan</option>
                <option value="{{ \App\Models\JadwalPosyandu::STATUS_DIBATALKAN }}" @selected(old('status', $jadwal->status) === \App\Models\JadwalPosyandu::STATUS_DIBATALKAN)>Dibatalkan</option>
            </select>
            @error('status')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
    @endif
</div>

