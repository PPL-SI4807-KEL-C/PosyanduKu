@php
    /** @var \App\Models\InventarisAlat|null $alat */
    $alat ??= null;
@endphp

<div class="space-y-4">
    <x-input name="nama" label="Nama alat" :value="$alat?->nama" maxlength="100" required
             placeholder="Contoh: Dacin 25 kg" />

    <div>
        <x-input name="jenis" label="Jenis alat" :value="$alat?->jenis" maxlength="50" required list="saran-jenis"
                 keterangan="Pilih dari saran atau ketik jenis lain." />
        <datalist id="saran-jenis">
            @foreach (\App\Models\InventarisAlat::SARAN_JENIS as $jenis)
                <option value="{{ $jenis }}"></option>
            @endforeach
        </datalist>
    </div>

    <x-input name="jumlah" label="Jumlah" type="number" :value="$alat?->jumlah ?? 1" min="1" max="999" required class="sm:max-w-[8rem]" />

    <div>
        <label for="kondisi" class="mb-1 block text-sm font-medium">Kondisi</label>
        <select id="kondisi" name="kondisi" required
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
            <option value="{{ \App\Models\InventarisAlat::KONDISI_BAIK }}"
                    @selected(old('kondisi', $alat?->kondisi ?? \App\Models\InventarisAlat::KONDISI_BAIK) === \App\Models\InventarisAlat::KONDISI_BAIK)>
                Baik
            </option>
            <option value="{{ \App\Models\InventarisAlat::KONDISI_RUSAK }}"
                    @selected(old('kondisi', $alat?->kondisi) === \App\Models\InventarisAlat::KONDISI_RUSAK)>
                Rusak
            </option>
        </select>
        @error('kondisi')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <x-input name="tanggal_kalibrasi" label="Tanggal kalibrasi terakhir" type="date"
             :value="$alat?->tanggal_kalibrasi?->toDateString()" max="{{ today()->toDateString() }}" class="sm:max-w-xs"
             keterangan="Kosongkan jika belum pernah dikalibrasi. Alat ditandai jika kalibrasi lebih dari 1 tahun lalu." />
</div>
