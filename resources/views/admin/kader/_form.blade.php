@php
    /** @var \App\Models\Kader|null $kader */
    $kader ??= null;
@endphp

<div class="space-y-4">
    <x-input name="name" label="Nama kader" maxlength="100" required :value="$kader?->user->name" />

    <x-input name="email" type="email" label="Email (dipakai untuk login)" maxlength="100" required :value="$kader?->user->email" />

    <div>
        <label for="posyandu_id" class="mb-1 block text-sm font-medium">Posyandu tempat bertugas</label>
        <select id="posyandu_id" name="posyandu_id" required
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
            <option value="">Pilih posyandu</option>
            @foreach ($daftarPosyandu as $pilihan)
                <option value="{{ $pilihan->id }}" @selected((int) old('posyandu_id', $kader?->posyandu_id) === $pilihan->id)>
                    {{ $pilihan->nama }} · {{ $pilihan->wilayah }}
                </option>
            @endforeach
        </select>
        @error('posyandu_id')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <x-input name="telepon" type="tel" label="Nomor telepon" maxlength="20" required :value="$kader?->telepon" />

    <x-input name="password" type="password" :label="$kader ? 'Kata sandi baru' : 'Kata sandi'" autocomplete="new-password"
             :required="! $kader" :keterangan="$kader ? 'Kosongkan jika tidak diganti. Minimal 8 karakter.' : 'Minimal 8 karakter.'" />

    <x-input name="password_confirmation" type="password" label="Ulangi kata sandi" autocomplete="new-password" :required="! $kader" />

    @if ($kader)
        <div>
            <label for="aktif" class="mb-1 block text-sm font-medium">Status akun</label>
            <select id="aktif" name="aktif"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
                <option value="1" @selected((string) old('aktif', (int) $kader->isAktif()) === '1')>Aktif</option>
                <option value="0" @selected((string) old('aktif', (int) $kader->isAktif()) === '0')>Nonaktif (tidak dapat login)</option>
            </select>
            @error('aktif')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
    @endif
</div>
