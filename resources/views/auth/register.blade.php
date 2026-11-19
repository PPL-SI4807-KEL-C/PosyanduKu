@extends('layouts.guest')

@section('title', 'Daftar — PosyanduKu')

@section('content')
    <h2 class="text-xl font-semibold text-gray-800 mb-6 text-center">Daftar Akun Orang Tua</h2>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
            <ul class="list-disc list-inside text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Nama --}}
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
        </div>

        {{-- Email --}}
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
        </div>

        {{-- Posyandu --}}
        <div class="mb-4">
            <label for="posyandu_id" class="block text-sm font-medium text-gray-700 mb-1">Posyandu</label>
            <select id="posyandu_id" name="posyandu_id" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none bg-white">
                <option value="">— Pilih Posyandu —</option>
                @foreach ($posyandu as $p)
                    <option value="{{ $p->id }}" {{ old('posyandu_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Telepon --}}
        <div class="mb-4">
            <label for="telepon" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon <span class="text-gray-400">(opsional)</span></label>
            <input id="telepon" type="text" name="telepon" value="{{ old('telepon') }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
        </div>

        {{-- Alamat --}}
        <div class="mb-4">
            <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat <span class="text-gray-400">(opsional)</span></label>
            <textarea id="alamat" name="alamat" rows="2"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">{{ old('alamat') }}</textarea>
        </div>

        {{-- Password --}}
        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
            <input id="password" type="password" name="password" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
        </div>

        {{-- Konfirmasi Password --}}
        <div class="mb-6">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full py-2.5 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 focus:ring-4 focus:ring-emerald-200">
            Daftar
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-emerald-600 hover:underline font-medium">Login di sini</a>
    </p>

    <p class="mt-3 text-center text-xs text-gray-400">
        Setelah mendaftar, akun Anda perlu diverifikasi oleh kader posyandu.
    </p>
@endsection

