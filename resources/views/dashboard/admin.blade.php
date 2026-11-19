@extends('layouts.app')

@section('title', 'Dashboard Admin — PosyanduKu')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Admin</h1>
            <p class="text-gray-500 mt-1">Selamat datang, {{ $user->name }}.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-red-400">
                <p class="text-sm text-gray-500">Role</p>
                <p class="text-xl font-semibold text-gray-800">Admin (Bidan)</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-400">
                <p class="text-sm text-gray-500">Email</p>
                <p class="text-xl font-semibold text-gray-800">{{ $user->email }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-emerald-400">
                <p class="text-sm text-gray-500">Status</p>
                <p class="text-xl font-semibold text-gray-800">{{ $user->aktif ? 'Aktif' : 'Nonaktif' }}</p>
            </div>
        </div>

        {{-- Menu Admin --}}
        <div class="mt-8">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Menu Admin</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                {{-- PSKC-16 Laporan SKDN (Verifikasi) --}}
                <a href="{{ route('skdn.index') }}"
                   class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:border-emerald-300 hover:shadow-md transition group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center group-hover:bg-emerald-200 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Laporan SKDN</p>
                            <p class="text-sm text-gray-500">Tinjau dan verifikasi laporan posyandu</p>
                        </div>
                    </div>
                </a>

                {{-- PSKC-17 Kunjungan Rumah --}}
                <a href="{{ route('kunjungan.index') }}"
                   class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:border-emerald-300 hover:shadow-md transition group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center group-hover:bg-blue-200 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Kunjungan Rumah</p>
                            <p class="text-sm text-gray-500">Pantau catatan kunjungan kader</p>
                        </div>
                    </div>
                </a>

                {{-- Placeholder PBI lain --}}
                <div class="bg-gray-50 rounded-xl p-6 border border-dashed border-gray-300">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-400">Data Posyandu & Kader</p>
                            <p class="text-sm text-gray-400">PBI-01 & 02 (Ferrer)</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-xl p-6 border border-dashed border-gray-300">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-400">Rujukan Balita</p>
                            <p class="text-sm text-gray-400">PBI-09 (Abdurrahman)</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

