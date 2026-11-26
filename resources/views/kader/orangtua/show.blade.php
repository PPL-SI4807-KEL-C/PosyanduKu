@extends('layouts.app')

@section('title', 'Detail & Verifikasi Orang Tua')

@section('content')
    <div class="mb-4 flex items-center justify-between gap-2">
        <h1 class="text-xl font-semibold">Detail & Verifikasi Orang Tua / Wali</h1>
        <x-tombol :href="route('kader.orang-tua.index')" varian="sekunder">Kembali</x-tombol>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="rounded border border-slate-200 bg-white p-4">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="font-semibold text-slate-800">Informasi Keluarga</h2>
                <span @class([
                    'rounded-full px-2.5 py-0.5 text-xs font-medium',
                    'bg-amber-100 text-amber-800' => $orangTua->isMenunggu(),
                    'bg-emerald-100 text-emerald-800' => $orangTua->isTerverifikasi(),
                    'bg-rose-100 text-rose-800' => $orangTua->isDitolak(),
                ])>
                    {{ ucfirst($orangTua->status_verifikasi) }}
                </span>
            </div>

            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-slate-500">Nama Lengkap</dt>
                    <dd class="font-medium">{{ $orangTua->user->name }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Email</dt>
                    <dd class="font-medium">{{ $orangTua->user->email }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Posyandu Terdaftar</dt>
                    <dd class="font-medium">{{ $orangTua->posyandu->nama }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Nomor Telepon</dt>
                    <dd class="font-medium">{{ $orangTua->telepon ?: 'Belum dilengkapi' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Alamat Lengkap</dt>
                    <dd class="font-medium">{{ $orangTua->alamat ?: 'Belum dilengkapi' }}</dd>
                </div>
                @if ($orangTua->verifikator)
                    <div>
                        <dt class="text-slate-500">Diproses Oleh</dt>
                        <dd class="font-medium">{{ $orangTua->verifikator->name }}</dd>
                    </div>
                @endif
                @if ($orangTua->isDitolak() && $orangTua->alasan_penolakan)
                    <div class="rounded border border-rose-200 bg-rose-50 p-2.5 text-rose-800">
                        <dt class="text-xs font-semibold uppercase">Alasan Penolakan</dt>
                        <dd class="mt-0.5">{{ $orangTua->alasan_penolakan }}</dd>
                    </div>
                @endif
            </dl>

            <div class="mt-5 flex gap-2 border-t border-slate-100 pt-4">
                <x-tombol :href="route('kader.orang-tua.edit', $orangTua)" varian="sekunder">Lengkapi / Ubah Data</x-tombol>
            </div>
        </div>

        <div class="space-y-4">
            <div class="rounded border border-slate-200 bg-white p-4">
                <h2 class="mb-2 font-semibold text-slate-800">Setujui & Verifikasi Akun</h2>
                <p class="mb-4 text-sm text-slate-600">
                    Pastikan nama, nomor telepon, dan alamat orang tua sesuai dengan warga di wilayah posyandu Anda. Akun yang terverifikasi dapat melihat data balitanya.
                </p>

                <form method="POST" action="{{ route('kader.orang-tua.verifikasi', $orangTua) }}">
                    @csrf
                    @method('PATCH')
                    <x-tombol>Verifikasi Akun Orang Tua</x-tombol>
                </form>
            </div>

            <div class="rounded border border-slate-200 bg-white p-4">
                <h2 class="mb-2 font-semibold text-rose-700">Tolak Pendaftaran Akun</h2>
                <p class="mb-3 text-sm text-slate-600">
                    Jika data tidak sesuai atau bukan warga posyandu ini, tuliskan alasan penolakan yang jelas untuk diketahui orang tua.
                </p>

                <form method="POST" action="{{ route('kader.orang-tua.tolak', $orangTua) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="alasan_penolakan" class="mb-1 block text-sm font-medium text-slate-700">
                            Alasan Penolakan <span class="text-rose-600">*</span>
                        </label>
                        <textarea id="alasan_penolakan" name="alasan_penolakan" rows="3" required
                                  placeholder="Contoh: Alamat berada di luar wilayah RW posyandu ini."
                                  class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">{{ old('alasan_penolakan', $orangTua->alasan_penolakan) }}</textarea>
                        @error('alasan_penolakan')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="rounded bg-rose-600 px-4 py-2 text-sm font-medium text-white hover:bg-rose-700">
                        Tolak Akun
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection