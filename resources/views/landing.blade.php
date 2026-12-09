@extends('layouts.app')

@section('title', 'PosyanduKu — Sistem Informasi Posyandu')
@section('layout_penuh', '1')

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-emerald-50 via-white to-white">
        <div class="pointer-events-none absolute -left-32 -top-32 size-[28rem] rounded-full bg-emerald-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 top-20 size-80 rounded-full bg-amber-200/40 blur-3xl"></div>

        <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)] lg:gap-8 lg:px-8 lg:py-24">
            <div class="text-center lg:text-left">
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-emerald-800 shadow-xs">
                    <x-ikon nama="daun" class="size-4 text-emerald-600" />
                    Sistem Informasi Posyandu
                </span>

                <h1 class="mt-6 text-4xl font-extrabold leading-[1.1] tracking-tight text-slate-900 sm:text-5xl lg:text-[3.4rem]">
                    Selamat Datang di <span class="text-emerald-600">PosyanduKu</span>
                </h1>
                <p class="mx-auto mt-5 max-w-xl text-lg leading-relaxed text-slate-600 lg:mx-0">
                    Sistem informasi terpadu untuk memantau tumbuh kembang balita,
                    jadwal posyandu, imunisasi, dan layanan kesehatan lainnya.
                </p>

                <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row lg:justify-start">
                    @guest
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-7 py-3.5 font-semibold text-white shadow-md transition hover:bg-emerald-700 hover:shadow-lg">
                            Daftar Sekarang
                            <x-ikon nama="panah" class="size-4" />
                        </a>
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-7 py-3.5 font-semibold text-slate-800 shadow-xs transition hover:border-slate-400 hover:bg-slate-50">
                            Login
                        </a>
                    @else
                        <a href="{{ url('/dashboard') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-7 py-3.5 font-semibold text-white shadow-md transition hover:bg-emerald-700 hover:shadow-lg">
                            Buka Dashboard
                            <x-ikon nama="panah" class="size-4" />
                        </a>
                    @endguest
                </div>

                <div class="mt-9 flex items-center justify-center gap-3 text-sm text-slate-500 lg:justify-start">
                    <div class="flex -space-x-2" aria-hidden="true">
                        <span class="flex size-9 items-center justify-center rounded-full border-2 border-white bg-emerald-100 text-emerald-700"><x-ikon nama="pengguna" class="size-4" /></span>
                        <span class="flex size-9 items-center justify-center rounded-full border-2 border-white bg-sky-100 text-sky-700"><x-ikon nama="orang" class="size-4" /></span>
                        <span class="flex size-9 items-center justify-center rounded-full border-2 border-white bg-amber-100 text-amber-700"><x-ikon nama="balita" class="size-4" /></span>
                    </div>
                    Dipakai bersama oleh bidan, kader, dan orang tua
                </div>
            </div>

            {{-- Ilustrasi pratinjau aplikasi (dekoratif) --}}
            <div class="relative mx-auto w-full max-w-md lg:max-w-none" aria-hidden="true">
                <div class="relative rounded-3xl border border-slate-200 bg-white p-6 shadow-lg">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Pertumbuhan balita</p>
                            <p class="mt-1 text-lg font-bold text-slate-900">Berat badan menurut umur</p>
                        </div>
                        <span class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">
                            <span class="size-1.5 rounded-full bg-emerald-500"></span> Gizi baik
                        </span>
                    </div>

                    <svg viewBox="0 0 320 150" class="mt-4 w-full" role="presentation">
                        <g stroke="#dde6e1" stroke-width="1">
                            <path d="M0 30H320M0 70H320M0 110H320"/>
                        </g>
                        <path d="M10 112C70 84 130 64 200 50S290 30 310 26V66C290 70 250 82 200 92S70 122 10 138Z" fill="#d4f2e8" opacity=".75"/>
                        <path d="M10 125C70 98 130 78 200 66S290 48 310 44" fill="none" stroke="#75cfb5" stroke-width="2" stroke-dasharray="5 5"/>
                        <path d="M10 124C55 104 100 92 150 78S250 52 310 40" fill="none" stroke="#137f68" stroke-width="3.5" stroke-linecap="round"/>
                        <g fill="#fff" stroke="#137f68" stroke-width="3">
                            <circle cx="10" cy="124" r="5"/>
                            <circle cx="80" cy="97" r="5"/>
                            <circle cx="150" cy="78" r="5"/>
                            <circle cx="230" cy="58" r="5"/>
                        </g>
                        <circle cx="310" cy="40" r="7" fill="#f5b83d" stroke="#fff" stroke-width="3"/>
                    </svg>

                    <div class="mt-4 grid grid-cols-3 gap-3 text-center">
                        <div class="rounded-xl bg-slate-50 px-2 py-3">
                            <p class="text-xs text-slate-500">Umur</p>
                            <p class="mt-0.5 font-bold text-slate-900">18 bln</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 px-2 py-3">
                            <p class="text-xs text-slate-500">Berat</p>
                            <p class="mt-0.5 font-bold text-slate-900">10,2 kg</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 px-2 py-3">
                            <p class="text-xs text-slate-500">Tinggi</p>
                            <p class="mt-0.5 font-bold text-slate-900">79 cm</p>
                        </div>
                    </div>
                </div>

                <div class="absolute -bottom-6 -left-3 hidden items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-lg sm:-left-8 sm:flex">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-sky-100 text-sky-700"><x-ikon nama="kalender" /></span>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Jadwal posyandu</p>
                        <p class="text-xs text-slate-500">Pengingat kehadiran</p>
                    </div>
                </div>

                <div class="absolute -right-2 -top-12 hidden items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-lg sm:-right-6 sm:flex">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700"><x-ikon nama="perisai" /></span>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Imunisasi</p>
                        <p class="text-xs text-slate-500">Tercatat lengkap</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur --}}
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto mb-12 max-w-2xl text-center">
                <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600">Layanan</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Fitur Utama</h2>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <div class="group rounded-2xl border border-slate-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:border-emerald-300 hover:shadow-lg">
                    <span class="flex size-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white">
                        <x-ikon nama="orang" class="size-7" />
                    </span>
                    <h3 class="mt-5 text-lg font-bold text-slate-900">Kelola Data Balita</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Pantau data balita, orang tua, dan riwayat pemeriksaan secara terpusat.</p>
                </div>

                <div class="group rounded-2xl border border-slate-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:border-sky-300 hover:shadow-lg">
                    <span class="flex size-14 items-center justify-center rounded-2xl bg-sky-100 text-sky-700 transition group-hover:bg-sky-600 group-hover:text-white">
                        <x-ikon nama="kalender" class="size-7" />
                    </span>
                    <h3 class="mt-5 text-lg font-bold text-slate-900">Jadwal &amp; Kehadiran</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Atur jadwal posyandu, RSVP kehadiran, dan catat daftar hadir otomatis.</p>
                </div>

                <div class="group rounded-2xl border border-slate-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:border-amber-300 hover:shadow-lg">
                    <span class="flex size-14 items-center justify-center rounded-2xl bg-amber-100 text-amber-700 transition group-hover:bg-amber-500 group-hover:text-white">
                        <x-ikon nama="aktivitas" class="size-7" />
                    </span>
                    <h3 class="mt-5 text-lg font-bold text-slate-900">Pemantauan Gizi</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Hitung z-score otomatis, deteksi dini stunting, dan pantau pertumbuhan balita.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Peran --}}
    <section class="bg-slate-50 py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto mb-12 max-w-2xl text-center">
                <p class="text-sm font-semibold uppercase tracking-wider text-emerald-600">Pengguna</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Siapa yang Menggunakan?</h2>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
                    <span class="absolute inset-x-0 top-0 h-1.5 bg-amber-400"></span>
                    <span class="flex size-12 items-center justify-center rounded-xl bg-amber-100 text-amber-700"><x-ikon nama="perisai" class="size-6" /></span>
                    <h3 class="mt-4 text-lg font-bold text-slate-900">Admin (Bidan)</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Kelola seluruh data posyandu, verifikasi laporan SKDN, dan tanggapi rujukan balita berisiko.</p>
                </div>

                <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
                    <span class="absolute inset-x-0 top-0 h-1.5 bg-sky-400"></span>
                    <span class="flex size-12 items-center justify-center rounded-xl bg-sky-100 text-sky-700"><x-ikon nama="papan" class="size-6" /></span>
                    <h3 class="mt-4 text-lg font-bold text-slate-900">Kader</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Catat pemeriksaan bulanan, imunisasi, suplementasi, dan buat laporan SKDN.</p>
                </div>

                <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
                    <span class="absolute inset-x-0 top-0 h-1.5 bg-emerald-500"></span>
                    <span class="flex size-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700"><x-ikon nama="hati" class="size-6" /></span>
                    <h3 class="mt-4 text-lg font-bold text-slate-900">Orang Tua</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Lihat data anak, riwayat pemeriksaan, jadwal posyandu, dan konsultasi dengan kader.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Ajakan --}}
    <section class="bg-white pb-16 sm:pb-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-emerald-900 px-6 py-12 text-center text-white shadow-lg sm:px-12 sm:py-14">
                <div class="pointer-events-none absolute -right-20 -top-20 size-72 rounded-full bg-emerald-700/50 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-16 size-72 rounded-full bg-amber-300/15 blur-3xl"></div>

                <h2 class="relative text-2xl font-extrabold tracking-tight sm:text-3xl">Pantau tumbuh kembang si kecil dari satu tempat</h2>
                <p class="relative mx-auto mt-3 max-w-xl text-emerald-100">Catatan pemeriksaan, imunisasi, dan jadwal posyandu selalu rapi dan mudah dibuka kapan saja.</p>

                <div class="relative mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                    @guest
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl bg-amber-300 px-7 py-3.5 font-semibold text-emerald-950 shadow-md transition hover:bg-amber-200">
                            Daftar Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-white/30 px-7 py-3.5 font-semibold text-white transition hover:bg-white/10">
                            Login
                        </a>
                    @else
                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center rounded-xl bg-amber-300 px-7 py-3.5 font-semibold text-emerald-950 shadow-md transition hover:bg-amber-200">
                            Buka Dashboard
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>
@endsection
