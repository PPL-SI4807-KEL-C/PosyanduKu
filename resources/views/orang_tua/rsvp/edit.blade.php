@extends('layouts.app')

@section('title', 'Ubah Konfirmasi Kehadiran')

@section('content')
    <div class="mb-5">
        <a href="{{ route('orang-tua.rsvp.index') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-500 hover:text-slate-800 hover:underline">
            &larr; Kembali ke Jadwal &amp; RSVP
        </a>
        <h1 class="mt-2 text-xl font-semibold">Ubah Konfirmasi Kehadiran</h1>
        <p class="text-sm text-slate-600">
            Perbarui status konfirmasi kehadiran atau catatan untuk agenda posyandu ini.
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
                        Perubahan RSVP ini dapat Anda simpan paling lambat <strong>H-1 (sehari sebelum kegiatan)</strong>.
                    </span>
                </div>
            </div>

            {{-- Ringkasan Informasi Terkunci --}}
            <div class="mb-5 rounded-lg border border-slate-200 bg-slate-50 p-4 text-xs sm:text-sm">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <span class="block font-medium text-slate-500">Nama Balita:</span>
                        <span class="text-sm font-semibold text-slate-900">{{ $rsvp->balita->nama ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="block font-medium text-slate-500">Agenda Kegiatan:</span>
                        <span class="text-sm font-semibold text-slate-900">{{ $rsvp->jadwal->deskripsi_kegiatan ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="block font-medium text-slate-500">Waktu Pelaksanaan:</span>
                        <span class="font-medium text-slate-800">
                            {{ $rsvp->jadwal?->tanggal?->translatedFormat('l, d F Y') }} &middot; {{ $rsvp->jadwal?->jam_formatted }} WIB
                        </span>
                    </div>
                    <div>
                        <span class="block font-medium text-slate-500">Lokasi:</span>
                        <span class="font-medium text-slate-800">{{ $rsvp->jadwal->lokasi ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('orang-tua.rsvp.update', $rsvp) }}" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Status Kehadiran --}}
                <div>
                    <span class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Konfirmasi Kehadiran <span class="text-rose-500">*</span>
                    </span>
                    <div class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 p-3.5 transition hover:bg-slate-50 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50/50">
                            <input type="radio" name="status" id="status_hadir" value="{{ \App\Models\Rsvp::STATUS_HADIR }}"
                                   @checked(old('status', $rsvp->status) === \App\Models\Rsvp::STATUS_HADIR)
                                   class="mt-0.5 text-emerald-600 focus:ring-emerald-500">
                            <div>
                                <span class="block text-sm font-semibold text-slate-800">Hadir</span>
                                <span class="block text-xs text-slate-500">Balita akan hadir ke posyandu untuk penimbangan/imunisasi.</span>
                            </div>
                        </label>

                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 p-3.5 transition hover:bg-slate-50 has-[:checked]:border-rose-500 has-[:checked]:bg-rose-50/50">
                            <input type="radio" name="status" id="status_tidak_hadir" value="{{ \App\Models\Rsvp::STATUS_TIDAK_HADIR }}"
                                   @checked(old('status', $rsvp->status) === \App\Models\Rsvp::STATUS_TIDAK_HADIR)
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
                              class="mt-1.5 block w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none @error('catatan') border-rose-400 bg-rose-50/30 @enderror">{{ old('catatan', $rsvp->catatan) }}</textarea>
                    @error('catatan')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
                    <x-tombol :href="route('orang-tua.rsvp.index')" varian="sekunder">
                        Batal
                    </x-tombol>
                    <x-tombol type="submit">
                        Simpan Perubahan
                    </x-tombol>
                </div>
            </form>
        </x-kartu>
    </div>
@endsection
