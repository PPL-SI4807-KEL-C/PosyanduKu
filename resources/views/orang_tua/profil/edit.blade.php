@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <h1 class="mb-4 text-xl font-semibold">Profil Orang Tua / Wali</h1>

    @if ($orangTua->isMenunggu())
        <div class="mb-4 rounded border border-amber-300 bg-amber-50 p-3 text-sm text-amber-900">
            <strong>Status Akun: Menunggu Verifikasi Kader.</strong> Silakan lengkapi data profil dan kontak Anda di bawah ini agar kader posyandu dapat segera memverifikasi akun Anda.
        </div>
    @elseif ($orangTua->isDitolak())
        <div class="mb-4 rounded border border-rose-300 bg-rose-50 p-3 text-sm text-rose-900">
            <strong>Status Akun: Ditolak.</strong>
            @if ($orangTua->alasan_penolakan)
                Alasan: {{ $orangTua->alasan_penolakan }}.
            @endif
            Silakan perbaiki data profil Anda dan hubungi kader posyandu setempat.
        </div>
    @else
        <div class="mb-4 rounded border border-emerald-300 bg-emerald-50 p-3 text-sm text-emerald-900">
            <strong>Status Akun: Terverifikasi.</strong> Akun Anda telah diverifikasi oleh kader {{ $orangTua->posyandu->nama }}.
        </div>
    @endif

    <form method="POST" action="{{ route('orang-tua.profil.update') }}" class="max-w-xl rounded border border-slate-200 bg-white p-4">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Posyandu Terdaftar</label>
                <input type="text" value="{{ $orangTua->posyandu->nama }}" disabled
                       class="w-full rounded border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-600">
            </div>

            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-slate-700">Nama Lengkap <span class="text-rose-600">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $orangTua->user->name) }}" required
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                @error('name')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-slate-700">Email <span class="text-rose-600">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email', $orangTua->user->email) }}" required
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                @error('email')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="telepon" class="mb-1 block text-sm font-medium text-slate-700">Nomor Telepon / WhatsApp <span class="text-rose-600">*</span></label>
                <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $orangTua->telepon) }}" required
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                @error('telepon')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="alamat" class="mb-1 block text-sm font-medium text-slate-700">Alamat Lengkap <span class="text-rose-600">*</span></label>
                <textarea id="alamat" name="alamat" rows="3" required
                          class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">{{ old('alamat', $orangTua->alamat) }}</textarea>
                @error('alamat')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6">
            <x-tombol>Simpan Profil</x-tombol>
        </div>
    </form>
@endsection