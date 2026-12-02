@extends('layouts.app')

@section('title', 'Ubah Data Orang Tua')

@section('content')
    <h1 class="mb-4 text-xl font-semibold">Lengkapi / Ubah Data Orang Tua</h1>

    <form method="POST" action="{{ route('kader.orang-tua.update', $orangTua) }}" class="max-w-xl rounded border border-slate-200 bg-white p-4">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Posyandu</label>
                <input type="text" value="{{ $orangTua->posyandu->nama }}" disabled
                       class="w-full rounded border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-600">
            </div>

            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-slate-700">Nama Lengkap Orang Tua / Wali <span class="text-rose-600">*</span></label>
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
                       placeholder="Contoh: 081234567890"
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                @error('telepon')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="alamat" class="mb-1 block text-sm font-medium text-slate-700">Alamat Lengkap <span class="text-rose-600">*</span></label>
                <textarea id="alamat" name="alamat" rows="3" required
                          placeholder="Masukkan alamat lengkap tempat tinggal"
                          class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">{{ old('alamat', $orangTua->alamat) }}</textarea>
                @error('alamat')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex gap-2">
            <x-tombol>Simpan Perubahan</x-tombol>
            <x-tombol :href="route('kader.orang-tua.index')" varian="sekunder">Batal</x-tombol>
        </div>
    </form>
@endsection