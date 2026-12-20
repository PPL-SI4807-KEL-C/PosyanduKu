@extends('layouts.guest')

@section('title', 'Daftar — PosyanduKu')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Daftar Akun Orang Tua</h2>
        <p class="mt-1.5 text-sm text-slate-500">Buat akun untuk memantau tumbuh kembang anak Anda.</p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-3.5" role="alert">
            <ul class="list-inside list-disc text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Nama --}}
        <div class="mb-5">
            <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-xs">
        </div>

        {{-- Email --}}
        <div class="mb-5">
            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-xs">
        </div>

        {{-- Posyandu --}}
        <div class="mb-5">
            <label for="posyandu_id" class="mb-1.5 block text-sm font-medium text-slate-700">Posyandu</label>
            <select id="posyandu_id" name="posyandu_id" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-xs">
                <option value="">— Pilih Posyandu —</option>
                @foreach ($posyandu as $p)
                    <option value="{{ $p->id }}" {{ old('posyandu_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Telepon --}}
        <div class="mb-5">
            <label for="telepon" class="mb-1.5 block text-sm font-medium text-slate-700">No. Telepon <span class="font-normal text-slate-400">(opsional)</span></label>
            <input id="telepon" type="text" name="telepon" value="{{ old('telepon') }}"
                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-xs">
        </div>

        {{-- Alamat --}}
        <div class="mb-5">
            <label for="alamat" class="mb-1.5 block text-sm font-medium text-slate-700">Alamat <span class="font-normal text-slate-400">(opsional)</span></label>
            <textarea id="alamat" name="alamat" rows="2"
                      class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-xs">{{ old('alamat') }}</textarea>
        </div>

        {{-- Password --}}
        <div class="mb-5">
            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Kata Sandi</label>
            <input id="password" type="password" name="password" required
                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-xs">
        </div>

        {{-- Konfirmasi Password --}}
        <div class="mb-6">
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-xs">
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full rounded-lg bg-emerald-600 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 active:bg-emerald-800">
            Daftar
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">Login di sini</a>
    </p>

    <p class="mt-3 rounded-lg bg-slate-50 px-3 py-2 text-center text-xs text-slate-500">
        Setelah mendaftar, akun Anda perlu diverifikasi oleh kader posyandu.
    </p>
@endsection

