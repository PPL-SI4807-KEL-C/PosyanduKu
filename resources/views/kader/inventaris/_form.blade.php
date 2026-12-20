@php
    /** @var \App\Models\InventarisAlat|null $alat */
    $alat ??= null;
@endphp

<div class="grid gap-x-5 gap-y-4 sm:grid-cols-2">
    <x-input name="nama" label="Nama alat" :value="$alat?->nama" maxlength="100" required
             placeholder="Contoh: Dacin 25 kg" />

    <div>
        <x-input name="jenis" label="Jenis alat" :value="$alat?->jenis" maxlength="50" required list="saran-jenis"
                 placeholder="Contoh: Timbangan dacin" keterangan="Pilih dari saran atau ketik jenis lain." />
        <datalist id="saran-jenis">
            @foreach (\App\Models\InventarisAlat::SARAN_JENIS as $jenis)
                <option value="{{ $jenis }}"></option>
            @endforeach
        </datalist>
    </div>

    <x-input name="jumlah" label="Jumlah" type="number" :value="$alat?->jumlah ?? 1" min="1" max="999" required />

    <x-pilihan name="kondisi" label="Kondisi" required>
        <option value="{{ \App\Models\InventarisAlat::KONDISI_BAIK }}"
                @selected(old('kondisi', $alat?->kondisi ?? \App\Models\InventarisAlat::KONDISI_BAIK) === \App\Models\InventarisAlat::KONDISI_BAIK)>
            Baik
        </option>
        <option value="{{ \App\Models\InventarisAlat::KONDISI_RUSAK }}"
                @selected(old('kondisi', $alat?->kondisi) === \App\Models\InventarisAlat::KONDISI_RUSAK)>
            Rusak
        </option>
    </x-pilihan>

    <x-input name="tanggal_kalibrasi" label="Tanggal kalibrasi terakhir" type="date"
             :value="$alat?->tanggal_kalibrasi?->toDateString()" max="{{ today()->toDateString() }}"
             keterangan="Kosongkan jika belum pernah dikalibrasi. Alat ditandai jika kalibrasi lebih dari 1 tahun lalu." />
</div>
