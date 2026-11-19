@extends('layouts.app')

@section('title', 'Dashboard Orang Tua — PosyanduKu')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Orang Tua</h1>
            <p class="text-gray-500 mt-1">Selamat datang, {{ $user->name }}.</p>
        </div>

        @php
            $orangTua = $user->orangTua;
        @endphp

        @if ($orangTua && $orangTua->status_verifikasi === 'menunggu')
            <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                <p class="text-amber-800 text-sm font-medium">⏳ Akun Anda sedang menunggu verifikasi dari kader posyandu.</p>
                <p class="text-amber-600 text-xs mt-1">Beberapa fitur mungkin belum tersedia sampai akun diverifikasi.</p>
            </div>
        @elseif ($orangTua && $orangTua->status_verifikasi === 'ditolak')
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                <p class="text-red-800 text-sm font-medium">❌ Verifikasi akun Anda ditolak.</p>
                @if ($orangTua->alasan_penolakan)
                    <p class="text-red-600 text-xs mt-1">Alasan: {{ $orangTua->alasan_penolakan }}</p>
                @endif
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-emerald-400">
                <p class="text-sm text-gray-500">Role</p>
                <p class="text-xl font-semibold text-gray-800">Orang Tua</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-400">
                <p class="text-sm text-gray-500">Posyandu</p>
                <p class="text-xl font-semibold text-gray-800">{{ $orangTua?->posyandu?->nama ?? '-' }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-amber-400">
                <p class="text-sm text-gray-500">Status Verifikasi</p>
                <p class="text-xl font-semibold text-gray-800">
                    {{ ucfirst($orangTua?->status_verifikasi ?? '-') }}
                </p>
            </div>
        </div>

        <div class="mt-8 bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Menu Orang Tua</h2>
            <p class="text-gray-500 text-sm">Fitur melihat data anak, riwayat pemeriksaan, jadwal posyandu, dan konsultasi akan tersedia setelah PBI masing-masing diimplementasikan.</p>
        </div>
    </div>
@endsection

