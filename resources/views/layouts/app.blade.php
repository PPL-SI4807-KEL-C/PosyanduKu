@php
    $pengguna = auth()->user();
    $menu = \App\Support\Navigasi::untuk($pengguna);
    $labelRole = \App\Support\Navigasi::labelRole($pengguna);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') - @endif{{ config('app.name', 'PosyanduKu') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <header class="border-b border-emerald-700 bg-emerald-600 text-white">
        <div class="mx-auto max-w-5xl px-4 py-3">
            <div class="flex items-center justify-between gap-2">
                <a href="{{ Route::has('dashboard') && $pengguna?->role !== \App\Support\Navigasi::ROLE_ORANG_TUA ? route('dashboard') : url('/') }}"
                   class="text-lg font-semibold">{{ config('app.name', 'PosyanduKu') }}</a>

                <div class="flex items-center gap-2 text-sm">
                    @if ($pengguna)
                        <span class="hidden sm:inline">{{ $pengguna->name }}</span>
                        @if ($labelRole)
                            <span class="rounded-full bg-emerald-800 px-2 py-0.5 text-xs">{{ $labelRole }}</span>
                        @endif
                        @if (Route::has('logout'))
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="rounded px-3 py-1.5 hover:bg-emerald-700">Keluar</button>
                            </form>
                        @endif
                    @elseif (Route::has('login'))
                        <a href="{{ route('login') }}" class="rounded px-3 py-1.5 hover:bg-emerald-700">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded bg-white px-3 py-1.5 font-medium text-emerald-700 hover:bg-emerald-50">Daftar</a>
                        @endif
                    @endif
                </div>
            </div>

            @if ($menu !== [])
                {{-- Navigasi per role (PSKC-32). Menu diatur di App\Support\Navigasi. --}}
                <nav aria-label="Menu utama" class="mt-3 flex gap-1 overflow-x-auto pb-1 text-sm">
                    @foreach ($menu as $item)
                        <a href="{{ $item['url'] }}"
                           @if (request()->routeIs($item['aktif'])) aria-current="page" @endif
                           @class([
                               'shrink-0 rounded px-3 py-1.5',
                               'bg-emerald-800' => request()->routeIs($item['aktif']),
                               'hover:bg-emerald-700' => ! request()->routeIs($item['aktif']),
                           ])>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            @endif
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-6">
        @if (session('sukses'))
            <x-alert jenis="sukses">{{ session('sukses') }}</x-alert>
        @endif

        @if (session('gagal'))
            <x-alert jenis="gagal">{{ session('gagal') }}</x-alert>
        @endif

        @yield('content')
    </main>
</body>
</html>
