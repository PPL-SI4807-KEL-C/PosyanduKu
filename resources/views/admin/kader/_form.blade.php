@php
    /** @var \App\Models\Kader|null $kader */
    $kader ??= null;
@endphp

<div class="grid gap-x-5 gap-y-4 sm:grid-cols-2">
    <x-pilihan name="posyandu_id" label="Posyandu tempat bertugas" required>
        <option value="">Pilih posyandu</option>
        @foreach ($daftarPosyandu as $pilihan)
            <option value="{{ $pilihan->id }}" @selected((int) old('posyandu_id', $kader?->posyandu_id) === $pilihan->id)>
                {{ $pilihan->nama }} · {{ $pilihan->wilayah }}
            </option>
        @endforeach
    </x-pilihan>

    @if ($kader)
        <x-pilihan name="aktif" label="Status akun">
            <option value="1" @selected((string) old('aktif', (int) $kader->isAktif()) === '1')>Aktif</option>
            <option value="0" @selected((string) old('aktif', (int) $kader->isAktif()) === '0')>Nonaktif (tidak dapat login)</option>
        </x-pilihan>
    @endif

    <x-input name="name" label="Nama kader" maxlength="100" required :value="$kader?->user->name" />

    <x-input name="email" type="email" label="Email (dipakai untuk login)" maxlength="100" required :value="$kader?->user->email" />

    <x-input name="telepon" type="tel" label="Nomor telepon" maxlength="20" required :value="$kader?->telepon" />

    <x-input name="password" type="password" :label="$kader ? 'Kata sandi baru' : 'Kata sandi'" autocomplete="new-password"
             :required="! $kader" :keterangan="$kader ? 'Kosongkan jika tidak diganti. Minimal 8 karakter.' : 'Minimal 8 karakter.'" />

    <x-input name="password_confirmation" type="password" label="Ulangi kata sandi" autocomplete="new-password" :required="! $kader" />
</div>
