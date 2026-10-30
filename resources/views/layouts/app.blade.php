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
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-2 px-4 py-3">
            <a href="{{ url('/') }}" class="text-lg font-semibold">{{ config('app.name', 'PosyanduKu') }}</a>

            {{-- Navigasi admin. Navigasi per role ditambahkan setelah autentikasi (FR-08) tersedia. --}}
            <nav class="flex flex-wrap gap-1 text-sm">
                <a href="{{ route('admin.posyandu.index') }}"
                   @class([
                       'rounded px-3 py-1.5',
                       'bg-emerald-800' => request()->routeIs('admin.posyandu.*'),
                       'hover:bg-emerald-700' => ! request()->routeIs('admin.posyandu.*'),
                   ])>
                    Posyandu
                </a>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-6">
        @if (session('sukses'))
            <div class="mb-4 rounded border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                {{ session('sukses') }}
            </div>
        @endif

        @if (session('gagal'))
            <div class="mb-4 rounded border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                {{ session('gagal') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
