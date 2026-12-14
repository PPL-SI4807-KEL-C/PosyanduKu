<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f4339">

    <title>@yield('title', config('app.name', 'PosyanduKu'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans text-slate-800 antialiased">

    <div class="grid min-h-screen lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
        {{-- Panel merek (hanya layar lebar) --}}
        <aside class="relative hidden overflow-hidden bg-emerald-900 text-white lg:flex lg:flex-col lg:justify-between lg:p-12">
            <div class="pointer-events-none absolute -right-24 -top-24 size-96 rounded-full bg-emerald-700/40 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-20 size-96 rounded-full bg-amber-300/10 blur-3xl"></div>

            <a href="{{ url('/') }}" class="relative inline-flex items-center gap-2.5 text-xl font-bold tracking-tight">
                <span class="flex size-10 items-center justify-center rounded-xl bg-emerald-500 shadow-sm">
                    <x-ikon nama="hati" class="size-6" />
                </span>
                PosyanduKu
            </a>

            <div class="relative max-w-md">
                <h2 class="text-3xl font-extrabold leading-tight tracking-tight xl:text-4xl">
                    Tumbuh kembang balita, terpantau <span class="text-amber-300">bulan demi bulan.</span>
                </h2>
                <p class="mt-4 text-emerald-100/90">
                    Satu tempat untuk bidan, kader, dan orang tua mencatat pemeriksaan, imunisasi, dan jadwal posyandu.
                </p>

                <ul class="mt-8 space-y-4 text-sm text-emerald-50">
                    <li class="flex items-center gap-3">
                        <span class="flex size-9 items-center justify-center rounded-lg bg-white/10"><x-ikon nama="aktivitas" class="size-5 text-amber-300" /></span>
                        Pantau status gizi dan deteksi dini stunting
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex size-9 items-center justify-center rounded-lg bg-white/10"><x-ikon nama="kalender" class="size-5 text-amber-300" /></span>
                        Jadwal posyandu dan konfirmasi kehadiran
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex size-9 items-center justify-center rounded-lg bg-white/10"><x-ikon nama="perisai" class="size-5 text-amber-300" /></span>
                        Riwayat imunisasi yang selalu tercatat
                    </li>
                </ul>
            </div>

            <p class="relative text-xs text-emerald-200/80">Kelompok C PPL-SI4807</p>
        </aside>

        {{-- Panel form --}}
        <div class="flex items-center justify-center bg-slate-50 px-4 py-10 sm:px-8 lg:bg-white">
            <div class="w-full max-w-md">
                {{-- Logo (layar kecil) --}}
                <div class="mb-8 text-center lg:hidden">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-2xl font-bold tracking-tight text-emerald-900">
                        <span class="flex size-10 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm">
                            <x-ikon nama="hati" class="size-6" />
                        </span>
                        PosyanduKu
                    </a>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-md sm:p-9 lg:border-0 lg:p-0 lg:shadow-none">
                    @yield('content')
                </div>

                <p class="mt-6 text-center text-xs text-slate-400 lg:hidden">Kelompok C PPL-SI4807</p>
            </div>
        </div>
    </div>

</body>
</html>
