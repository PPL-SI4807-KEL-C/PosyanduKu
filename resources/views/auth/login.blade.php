@extends('layouts.guest')

@section('title', 'Login — PosyanduKu')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Login</h2>
        <p class="mt-1.5 text-sm text-slate-500">Masuk untuk melanjutkan ke akun PosyanduKu Anda.</p>
    </div>

    @if ($errors->any())
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-3.5" role="alert">
            <x-ikon nama="tanda" class="mt-0.5 size-5 text-red-600" />
            <div>
                @foreach ($errors->all() as $error)
                    <p class="text-sm text-red-700">{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-5">
            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                   placeholder="nama@email.com"
                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-xs">
        </div>

        {{-- Password --}}
        <div class="mb-5">
            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="Masukkan kata sandi"
                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-xs">
        </div>

        {{-- Remember --}}
        <div class="mb-6 flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                       class="size-4 rounded-lg border-slate-300">
                Ingat saya
            </label>
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full rounded-lg bg-emerald-600 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 active:bg-emerald-800">
            Login
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">Daftar di sini</a>
    </p>
@endsection
