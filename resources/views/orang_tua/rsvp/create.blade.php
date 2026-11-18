@extends('layouts.app')

@section('title', 'Konfirmasi Kehadiran (RSVP)')

@section('content')
    <div class="mb-5">
        <a href="{{ route('orang-tua.rsvp.index') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-500 hover:text-slate-800 hover:underline">
            &larr; Kembali ke Jadwal &amp; RSVP
        </a>
        <h1 class="mt-2 text-xl font-semibold">Konfirmasi Kehadiran (RSVP)</h1>
        <p class="text-sm text-slate-600">
            Pilih agenda kegiatan posyandu dan balita yang akan hadir untuk konfirmasi pelayanan.
        </p>
    </div>

    <div class="max-w-2xl">
        <x-kartu>
            {{-- Info H-1 --}}
            <div class="mb-5 rounded-lg border border-amber-200 bg-amber-50/70 p-3.5 text-xs text-amber-900">
                <div class="flex items-start gap-2">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <span>
                        Konfirmasi kehadiran ini dapat Anda ubah atau batalkan kembali paling lambat <strong>H-1 (sehari sebelum kegiatan)</strong>.
                    </span>
                </div>
            </div>

            <form method="POST" action="{{ route('orang-tua.rsvp.store') }}" class="space-y-5">
                @csrf

                {{-- Pilih Jadwal Kegiatan --}}
                <div>
                    <label for="jadwal_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Agenda Kegiatan Posyandu <span class="text-rose-500">*</span>
                    </label>
                    <select id="jadwal_id" name="jadwal_id"
                            class="mt-1.5 block w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none @error('jadwal_id') border-rose-400 bg-rose-50/30 @enderror"
                            required>
                        <option value="">-- Pilih Jadwal Kegiatan --</option>
                        @foreach ($jadwalList as $item)
                            <option value="{{ $item->id }}" @selected(old('jadwal_id', $jadwalDipilih?->id) == $item->id)>
                                {{ $item->tanggal->translatedFormat('d F Y') }} ({{ $item->jam_formatted }} WIB) - {{ $item->deskripsi_kegiatan }}
                            </option>
                        @endforeach
                    </select>
                    @error('jadwal_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                    @if ($jadwalList->isEmpty())
                        <p class="mt-1 text-xs text-amber-600">Saat ini belum ada agenda kegiatan mendatang yang dijadwalkan.</p>
                    @endif
                </div>

                {{-- Pilih Balita --}}
                <div>
                    <label for="balita_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Pilih Balita <span class="text-rose-500">*</span>
                    </label>
                    <select id="balita_id" name="balita_id"
                            class="mt-1.5 block w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none @error('balita_id') border-rose-400 bg-rose-50/30 @enderror"
                            required>
                        <option value="">-- Pilih Balita Anda --</option>
                        @foreach ($balitaList as $balita)
                            <option value="{{ $balita->id }}" @selected(old('balita_id') == $balita->id)>
                                {{ $balita->nama }} ({{ $balita->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}{{ $balita->tanggal_lahir ? ', lahir ' . $balita->tanggal_lahir->translatedFormat('d M Y') : '' }})
                            </option>
                        @endforeach
                    </select>
                    @error('balita_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                    @if ($balitaList->isEmpty())
                        <p class="mt-1 text-xs text-amber-600">Data balita Anda belum terdaftar. Silakan hubungi kader posyandu.</p>
                    @endif
                </div>

                {{-- Status Kehadiran --}}
                <div>
                    <span class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Konfirmasi Kehadiran <span class="text-rose-500">*</span>
                    </span>
                    <div class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 p-3.5 transition hover:bg-slate-50 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50/50">
                            <input type="radio" name="status" id="status_hadir" value="{{ \App\Models\Rsvp::STATUS_HADIR }}"
                                   @checked(old('status', \App\Models\Rsvp::STATUS_HADIR) === \App\Models\Rsvp::STATUS_HADIR)
                                   class="mt-0.5 text-emerald-600 focus:ring-emerald-500">
                            <div>
                                <span class="block text-sm font-semibold text-slate-800">Hadir</span>
                                <span class="block text-xs text-slate-500">Balita akan hadir ke posyandu untuk penimbangan/imunisasi.</span>
                            </div>
                        </label>

                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 p-3.5 transition hover:bg-slate-50 has-[:checked]:border-rose-500 has-[:checked]:bg-rose-50/50">
                            <input type="radio" name="status" id="status_tidak_hadir" value="{{ \App\Models\Rsvp::STATUS_TIDAK_HADIR }}"
                                   @checked(old('status') === \App\Models\Rsvp::STATUS_TIDAK_HADIR)
                                   class="mt-0.5 text-rose-600 focus:ring-rose-500">
                            <div>
                                <span class="block text-sm font-semibold text-slate-800">Tidak Hadir</span>
                                <span class="block text-xs text-slate-500">Balita berhalangan hadir (sakit, ke luar kota, dll).</span>
                            </div>
                        </label>
                    </div>
                    @error('status')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Catatan / Alasan --}}
                <div>
                    <label for="catatan" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Catatan / Alasan (Opsional)
                    </label>
                    <textarea id="catatan" name="catatan" rows="3"
                              placeholder="Misal: Mohon info antrean, atau berhalangan karena demam..."
                              class="mt-1.5 block w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none @error('catatan') border-rose-400 bg-rose-50/30 @enderror">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
                    <x-tombol :href="route('orang-tua.rsvp.index')" varian="sekunder">
                        Batal
                    </x-tombol>
                    <x-tombol type="submit">
                        Simpan Konfirmasi
                    </x-tombol>
                </div>
            </form>
        </x-kartu>
    </div>
@endsection
