@php
    $pengguna = auth()->user();
    $menu = \App\Support\Navigasi::untuk($pengguna);
    $labelRole = \App\Support\Navigasi::labelRole($pengguna);

    // Pengguna yang login dan punya menu mendapat sidebar; selain itu hanya bilah atas.
    $punyaSidebar = $pengguna && $menu !== [];
    $layoutPenuh = View::hasSection('layout_penuh');

    // Semua role yang login (termasuk orang tua) kini punya dashboard sendiri.
    $beranda = Route::has('dashboard') && $pengguna ? route('dashboard') : url('/');

    $inisial = $pengguna
        ? \Illuminate\Support\Str::of($pengguna->name)->trim()->explode(' ')->filter()->take(2)
            ->map(fn ($kata) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($kata, 0, 1)))->implode('')
        : '';

    // Ikon sidebar dipilih dari kata kunci pada label menu (menu sendiri diatur di App\Support\Navigasi).
    $ikonMenu = function (string $label): string {
        $k = \Illuminate\Support\Str::lower($label);

        return match (true) {
            str_contains($k, 'dashboard'), str_contains($k, 'beranda') => 'kisi',
            str_contains($k, 'posyandu') => 'beranda',
            str_contains($k, 'kader'), str_contains($k, 'orang tua'), str_contains($k, 'orangtua') => 'orang',
            str_contains($k, 'balita'), str_contains($k, 'kelahiran'), str_contains($k, 'anak') => 'balita',
            str_contains($k, 'jadwal') => 'kalender',
            str_contains($k, 'rsvp') => 'centang',
            str_contains($k, 'hadir'), str_contains($k, 'skrining'), str_contains($k, 'kpsp') => 'papan',
            str_contains($k, 'riksa'), str_contains($k, 'antropometri'), str_contains($k, 'gizi') => 'aktivitas',
            str_contains($k, 'imunisasi'), str_contains($k, 'vaksin') => 'perisai',
            str_contains($k, 'suplement'), str_contains($k, 'phbs') => 'hati',
            str_contains($k, 'artikel'), str_contains($k, 'edukasi') => 'buku',
            str_contains($k, 'inventaris'), str_contains($k, 'alat') => 'kotak',
            str_contains($k, 'kunjungan') => 'lokasi',
            str_contains($k, 'skdn'), str_contains($k, 'laporan') => 'berkas',
            str_contains($k, 'rujukan') => 'kirim',
            str_contains($k, 'konsultasi'), str_contains($k, 'pesan') => 'pesan',
            str_contains($k, 'profil'), str_contains($k, 'akun') => 'pengguna',
            default => 'kisi',
        };
    };
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f4339">

    <title>@hasSection('title')@yield('title') - @endif{{ config('app.name', 'PosyanduKu') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    @if ($punyaSidebar)
        {{-- Lapisan gelap di belakang sidebar pada layar kecil. --}}
        <div id="lapisan-menu" class="fixed inset-0 z-30 hidden bg-slate-900/50 backdrop-blur-[2px] lg:hidden"></div>

        <aside id="sidebar"
               class="fixed inset-y-0 left-0 z-40 flex w-72 max-w-[85vw] -translate-x-full flex-col bg-emerald-900 text-emerald-50 shadow-xl transition-transform duration-200 lg:w-64 lg:max-w-none lg:translate-x-0 lg:shadow-none">
            <div class="flex h-16 shrink-0 items-center justify-between px-5">
                <a href="{{ $beranda }}" class="flex items-center gap-2.5 text-lg font-bold tracking-tight text-white">
                    <span class="flex size-9 items-center justify-center rounded-xl bg-emerald-500 text-white shadow-sm">
                        <x-ikon nama="hati" class="size-5" />
                    </span>
                    {{ config('app.name', 'PosyanduKu') }}
                </a>
                <button type="button" id="tutup-menu" class="rounded-lg p-1.5 text-emerald-200 hover:bg-white/10 hover:text-white lg:hidden" aria-label="Tutup menu">
                    <x-ikon nama="tutup" />
                </button>
            </div>

            {{-- Navigasi per role (PSKC-32). Menu diatur di App\Support\Navigasi. --}}
            <nav aria-label="Menu utama" class="scroll-halus flex-1 space-y-0.5 overflow-y-auto px-3 py-3 text-sm">
                @if ($labelRole)
                    <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-emerald-300/80">{{ $labelRole }}</p>
                @endif
                @foreach ($menu as $item)
                    <a href="{{ $item['url'] }}"
                       @if ($item['aktif']) aria-current="page" @endif
                       @unless ($item['tersedia']) title="Fitur sedang dikembangkan" @endunless
                       @class([
                           'group relative flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition',
                           'bg-emerald-600 text-white shadow-sm' => $item['aktif'],
                           'text-emerald-100 hover:bg-white/5 hover:text-white' => ! $item['aktif'] && $item['tersedia'],
                           'text-emerald-300/70 hover:bg-white/5' => ! $item['aktif'] && ! $item['tersedia'],
                       ])>
                        <x-ikon :nama="$ikonMenu($item['label'])" class="size-[18px] {{ $item['aktif'] ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}" />
                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="shrink-0 border-t border-white/10 p-3">
                <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-emerald-700 text-sm font-bold text-white">{{ $inisial }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-white">{{ $pengguna->name }}</p>
                        @if ($labelRole)
                            <span class="mt-0.5 inline-block rounded-full bg-amber-300/90 px-2 py-0.5 text-[11px] font-semibold text-emerald-950">{{ $labelRole }}</span>
                        @endif
                    </div>
                </div>
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-emerald-100 transition hover:bg-white/5 hover:text-white">
                            <x-ikon nama="keluar" class="size-[18px] text-emerald-300" />
                            Keluar
                        </button>
                    </form>
                @endif
            </div>
        </aside>
    @endif

    <div @class(['flex min-h-screen flex-col', 'lg:pl-64' => $punyaSidebar])>
        <header @class([
            'sticky top-0 z-20 border-b border-slate-200 bg-white/90 backdrop-blur',
            'lg:hidden' => $punyaSidebar,
        ])>
            <div @class(['flex h-16 items-center justify-between gap-3 px-4 sm:px-6', 'mx-auto max-w-6xl xl:max-w-7xl 2xl:max-w-[88rem] lg:px-8' => ! $punyaSidebar])>
                <div class="flex items-center gap-2">
                    @if ($punyaSidebar)
                        <button type="button" id="tombol-menu" class="-ml-1.5 rounded-lg p-2 text-slate-600 hover:bg-slate-100" aria-label="Buka menu" aria-controls="sidebar">
                            <x-ikon nama="menu" class="size-6" />
                        </button>
                    @endif
                    <a href="{{ $beranda }}" class="flex items-center gap-2.5 text-lg font-bold tracking-tight text-emerald-900">
                        <span class="flex size-9 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm">
                            <x-ikon nama="hati" class="size-5" />
                        </span>
                        {{ config('app.name', 'PosyanduKu') }}
                    </a>
                </div>

                <div class="flex items-center gap-2 text-sm">
                    @if ($pengguna && ! $punyaSidebar)
                        <span class="hidden font-medium text-slate-700 sm:inline">{{ $pengguna->name }}</span>
                        @if ($labelRole)
                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">{{ $labelRole }}</span>
                        @endif
                        @if (Route::has('logout'))
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="rounded-lg px-3 py-2 font-medium text-slate-600 hover:bg-slate-100">Keluar</button>
                            </form>
                        @endif
                    @elseif ($pengguna)
                        <span class="flex size-9 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-800">{{ $inisial }}</span>
                    @elseif (Route::has('login'))
                        <a href="{{ route('login') }}" class="rounded-lg px-3.5 py-2 font-semibold text-slate-700 hover:bg-slate-100">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-lg bg-emerald-600 px-3.5 py-2 font-semibold text-white shadow-sm hover:bg-emerald-700">Daftar</a>
                        @endif
                    @endif
                </div>
            </div>
        </header>

        @if ($layoutPenuh)
            @if (session('sukses') || session('success') || session('gagal') || session('error'))
                <div class="mx-auto w-full max-w-6xl xl:max-w-7xl 2xl:max-w-[88rem] px-4 pt-6 sm:px-6 lg:px-8">
                    @if (session('sukses') || session('success'))
                        <x-alert jenis="sukses">{{ session('sukses') ?? session('success') }}</x-alert>
                    @endif

                    @if (session('gagal') || session('error'))
                        <x-alert jenis="gagal">{{ session('gagal') ?? session('error') }}</x-alert>
                    @endif
                </div>
            @endif

            <main class="flex-1">
                @yield('content')
            </main>
        @else
            <main class="mx-auto w-full max-w-6xl xl:max-w-7xl 2xl:max-w-[88rem] flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                @if (session('sukses') || session('success'))
                    <x-alert jenis="sukses">{{ session('sukses') ?? session('success') }}</x-alert>
                @endif

                @if (session('gagal') || session('error'))
                    <x-alert jenis="gagal">{{ session('gagal') ?? session('error') }}</x-alert>
                @endif

                @yield('content')
            </main>
        @endif

        <footer class="border-t border-slate-200 bg-white">
            <div class="mx-auto flex max-w-6xl xl:max-w-7xl 2xl:max-w-[88rem] flex-wrap justify-between gap-2 px-4 py-5 text-xs text-slate-500 sm:px-6 lg:px-8">
                <p>&copy; {{ now()->year }} {{ config('app.name', 'PosyanduKu') }} · Pemantauan gizi dan imunisasi balita</p>
                <p>Kelompok C PPL-SI4807</p>
            </div>
        </footer>
    </div>

    @if ($punyaSidebar)
        <script>
            (function () {
                var sidebar = document.getElementById('sidebar');
                var lapisan = document.getElementById('lapisan-menu');
                if (!sidebar || !lapisan) { return; }

                function buka() {
                    sidebar.classList.remove('-translate-x-full');
                    lapisan.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                }

                function tutup() {
                    sidebar.classList.add('-translate-x-full');
                    lapisan.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                }

                var tombolBuka = document.getElementById('tombol-menu');
                var tombolTutup = document.getElementById('tutup-menu');
                if (tombolBuka) { tombolBuka.addEventListener('click', buka); }
                if (tombolTutup) { tombolTutup.addEventListener('click', tutup); }
                lapisan.addEventListener('click', tutup);
                document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { tutup(); } });
            })();
        </script>
    @endif
</body>
</html>
