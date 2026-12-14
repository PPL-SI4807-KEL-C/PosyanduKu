<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="orang_tua_id" class="mb-1 block text-sm font-medium">Keluarga</label>
        <select id="orang_tua_id" name="orang_tua_id" required
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs">
            <option value="">-- Pilih keluarga --</option>
            @foreach ($keluarga as $item)
                <option value="{{ $item->id }}"
                    @selected(old('orang_tua_id', $pendataan->orang_tua_id ?? null) == $item->id)>
                    {{ $item->user?->name ?? 'Keluarga #' . $item->id }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="bulan" class="mb-1 block text-sm font-medium">Bulan</label>
        <select id="bulan" name="bulan" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs">
            @for ($bulan = 1; $bulan <= 12; $bulan++)
                <option value="{{ $bulan }}"
                    @selected(old('bulan', $pendataan->bulan ?? (int) date('n')) == $bulan)>
                    {{ \Carbon\Carbon::create(null, $bulan, 1)->isoFormat('MMMM') }}
                </option>
            @endfor
        </select>
    </div>
    <div>
        <label for="tahun" class="mb-1 block text-sm font-medium">Tahun</label>
        <input id="tahun" name="tahun" type="number" min="2020" max="{{ date('Y') }}" required
               value="{{ old('tahun', $pendataan->tahun ?? date('Y')) }}"
               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs">
    </div>
</div>

<fieldset class="mt-6">
    <legend class="mb-2 font-medium">Indikator PHBS Rumah Tangga</legend>
    <div class="grid gap-2 sm:grid-cols-2">
        @foreach ($indikator as $nama => $label)
            <label class="flex items-start gap-2 rounded-lg border border-slate-200 p-3">
                <input type="checkbox" name="{{ $nama }}" value="1"
                       @checked(old($nama, $pendataan->{$nama} ?? false))
                       class="mt-1 rounded-lg border-slate-300 text-emerald-600">
                <span class="text-sm">{{ $label }}</span>
            </label>
        @endforeach
    </div>
</fieldset>

@if ($errors->any())
    <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
