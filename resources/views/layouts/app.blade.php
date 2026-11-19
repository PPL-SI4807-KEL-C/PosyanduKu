<<<<<<< HEAD
@php
    $pengguna = auth()->user();
    $menu = \App\Support\Navigasi::untuk($pengguna);
    $labelRole = \App\Support\Navigasi::labelRole($pengguna);
@endphp
=======
>>>>>>> Radja_Branch
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

<<<<<<< HEAD
    <title>@hasSection('title')@yield('title') - @endif{{ config('app.name', 'PosyanduKu') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800 antialiased">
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
                           @if ($item['aktif']) aria-current="page" @endif
                           @unless ($item['tersedia']) title="Fitur sedang dikembangkan" @endunless
                           @class([
                               'shrink-0 rounded px-3 py-1.5',
                               'bg-emerald-800' => $item['aktif'],
                               'hover:bg-emerald-700' => ! $item['aktif'],
                               'text-emerald-100' => ! $item['tersedia'] && ! $item['aktif'],
                           ])>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            @endif
        </div>
    </header>

    <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-6">
        @if (session('sukses'))
            <x-alert jenis="sukses">{{ session('sukses') }}</x-alert>
        @endif

        @if (session('gagal'))
            <x-alert jenis="gagal">{{ session('gagal') }}</x-alert>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-5xl flex-wrap justify-between gap-2 px-4 py-4 text-xs text-slate-500">
            <p>&copy; {{ now()->year }} {{ config('app.name', 'PosyanduKu') }} · Pemantauan gizi dan imunisasi balita</p>
            <p>Kelompok C PPL-SI4807</p>
        </div>
    </footer>
</body>
</html>
=======
    <title>@yield('title', config('app.name', 'PosyanduKu'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    {{-- Navigasi --}}
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                {{-- Logo & Links --}}
                <div class="flex items-center gap-8">
                    <a href="{{ url('/') }}" class="flex items-center gap-2 text-xl font-semibold text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        PosyanduKu
                    </a>

                    @auth
                        <div class="hidden sm:flex items-center gap-4 text-sm font-medium">
                            <a href="{{ route('dashboard') }}"
                               class="{{ request()->routeIs('dashboard') ? 'text-emerald-600 font-semibold' : 'text-gray-600 hover:text-gray-900' }}">
                                Dashboard
                            </a>

                            @if (Auth::user()->isAdmin() || Auth::user()->isKader())
                                <a href="{{ route('skdn.index') }}"
                                   class="{{ request()->routeIs('skdn.*') ? 'text-emerald-600 font-semibold' : 'text-gray-600 hover:text-gray-900' }}">
                                    Laporan SKDN
                                </a>
                                <a href="{{ route('kunjungan.index') }}"
                                   class="{{ request()->routeIs('kunjungan.*') ? 'text-emerald-600 font-semibold' : 'text-gray-600 hover:text-gray-900' }}">
                                    Kunjungan Rumah
                                </a>
                            @endif
                        </div>
                    @endauth
                </div>

                {{-- Menu kanan --}}
                <div class="flex items-center gap-4">
                    @auth
                        <span class="text-sm text-gray-600">
                            {{ Auth::user()->name }}
                            <span class="inline-block px-2 py-0.5 ml-1 text-xs rounded-full
                                {{ Auth::user()->role === 'admin' ? 'bg-red-100 text-red-700' : '' }}
                                {{ Auth::user()->role === 'kader' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ Auth::user()->role === 'orang_tua' ? 'bg-emerald-100 text-emerald-700' : '' }}
                            ">
                                {{ str_replace('_', ' ', ucfirst(Auth::user()->role)) }}
                            </span>
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="text-sm text-gray-500 hover:text-gray-700 underline underline-offset-4">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm text-gray-600 hover:text-gray-800">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                           class="text-sm px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Konten --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} PosyanduKu &mdash; Kelompok C PPL-SI4807
        </div>
    </footer>

</body>
</html>

>>>>>>> Radja_Branch
