<form action="{{ $action }}" method="POST" class="space-y-5 rounded-xl bg-white p-6 shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="balita_id" class="mb-1 block text-sm font-medium text-gray-700">Balita</label>
        <select id="balita_id" name="balita_id" required class="w-full rounded-lg border-gray-300">
            <option value="">Pilih balita</option>
            @foreach ($balitaList as $balita)
                <option value="{{ $balita->id }}" @selected(old('balita_id', $suplementasi->balita_id ?? '') == $balita->id)>
                    {{ $balita->nama }} ({{ $balita->tgl_lahir?->format('d/m/Y') ?? 'arsip' }})
                </option>
            @endforeach
        </select>
        @error('balita_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="jenis" class="mb-1 block text-sm font-medium text-gray-700">Jenis Pemberian</label>
        <select id="jenis" name="jenis" required class="w-full rounded-lg border-gray-300">
            <option value="">Pilih jenis</option>
            @foreach (\App\Models\Suplementasi::JENIS_LABEL as $jenis => $label)
                <option value="{{ $jenis }}" @selected(old('jenis', $suplementasi->jenis ?? '') === $jenis)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="mt-1 text-xs text-gray-500">Vitamin A biru untuk usia 6–11 bulan; merah untuk usia 12–59 bulan.</p>
        @error('jenis')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="tanggal" class="mb-1 block text-sm font-medium text-gray-700">Tanggal Pemberian</label>
        <input id="tanggal" type="date" name="tanggal" required max="{{ today()->toDateString() }}"
               value="{{ old('tanggal', isset($suplementasi) ? $suplementasi->tanggal->toDateString() : today()->toDateString()) }}"
               class="w-full rounded-lg border-gray-300">
        @error('tanggal')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="dosis" class="mb-1 block text-sm font-medium text-gray-700">Dosis</label>
        <input id="dosis" type="text" name="dosis" maxlength="50" required
               value="{{ old('dosis', $suplementasi->dosis ?? '') }}"
               placeholder="Contoh: sesuai catatan pemberian"
               class="w-full rounded-lg border-gray-300">
        @error('dosis')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="flex justify-end gap-2">
        <a href="{{ route('kader.suplementasi.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700">Batal</a>
        <button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2 text-sm font-medium text-white hover:bg-emerald-700">
            {{ $method === 'POST' ? 'Simpan' : 'Perbarui' }}
        </button>
    </div>
</form>
