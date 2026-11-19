@extends('layouts.app')

@section('title', 'PosyanduKu — Sistem Informasi Posyandu')

@section('content')
    {{-- Hero --}}
    <section class="bg-gradient-to-br from-emerald-600 to-emerald-800 text-white">
        <div class="max-w-7xl mx-auto px-4 py-20 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl sm:text-5xl font-bold mb-4">
                Selamat Datang di <span class="text-emerald-200">PosyanduKu</span>
            </h1>
            <p class="text-lg sm:text-xl text-emerald-100 max-w-2xl mx-auto mb-8">
                Sistem informasi terpadu untuk memantau tumbuh kembang balita,
                jadwal posyandu, imunisasi, dan layanan kesehatan lainnya.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @guest
                    <a href="{{ route('register') }}"
                       class="px-8 py-3 bg-white text-emerald-700 font-semibold rounded-lg hover:bg-emerald-50 shadow-lg">
                        Daftar Sekarang
                    </a>
                    <a href="{{ route('login') }}"
                       class="px-8 py-3 border-2 border-white text-white font-semibold rounded-lg hover:bg-white/10">
                        Login
                    </a>
                @else
                    <a href="{{ url('/dashboard') }}"
                       class="px-8 py-3 bg-white text-emerald-700 font-semibold rounded-lg hover:bg-emerald-50 shadow-lg">
                        Buka Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </section>

    {{-- Fitur --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Fitur Utama</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                {{-- Kartu 1 --}}
                <div class="bg-emerald-50 rounded-xl p-6 text-center">
                    <div class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Kelola Data Balita</h3>
                    <p class="text-gray-600 text-sm">Pantau data balita, orang tua, dan riwayat pemeriksaan secara terpusat.</p>
                </div>

                {{-- Kartu 2 --}}
                <div class="bg-blue-50 rounded-xl p-6 text-center">
                    <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Jadwal & Kehadiran</h3>
                    <p class="text-gray-600 text-sm">Atur jadwal posyandu, RSVP kehadiran, dan catat daftar hadir otomatis.</p>
                </div>

                {{-- Kartu 3 --}}
                <div class="bg-amber-50 rounded-xl p-6 text-center">
                    <div class="w-14 h-14 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Pemantauan Gizi</h3>
                    <p class="text-gray-600 text-sm">Hitung z-score otomatis, deteksi dini stunting, dan pantau pertumbuhan balita.</p>
                </div>

            </div>
        </div>
    </section>

    {{-- Peran --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Siapa yang Menggunakan?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="bg-white rounded-xl shadow-sm p-6 border-t-4 border-red-400">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">👩‍⚕️ Admin (Bidan)</h3>
                    <p class="text-gray-600 text-sm">Kelola seluruh data posyandu, verifikasi laporan SKDN, dan tanggapi rujukan balita berisiko.</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border-t-4 border-blue-400">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">🧑‍🤝‍🧑 Kader</h3>
                    <p class="text-gray-600 text-sm">Catat pemeriksaan bulanan, imunisasi, suplementasi, dan buat laporan SKDN.</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border-t-4 border-emerald-400">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">👪 Orang Tua</h3>
                    <p class="text-gray-600 text-sm">Lihat data anak, riwayat pemeriksaan, jadwal posyandu, dan konsultasi dengan kader.</p>
                </div>

            </div>
        </div>
    </section>
@endsection

