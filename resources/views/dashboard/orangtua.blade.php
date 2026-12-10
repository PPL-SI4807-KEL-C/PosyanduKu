@extends('layouts.app')

@section('title', 'Dashboard Orang Tua — PosyanduKu')

@section('content')
    <x-sapaan judul="Dashboard Orang Tua" :nama="$user->name" />

    @php
        $orangTua = $user->orangTua;
    @endphp

    @if ($orangTua && $orangTua->status_verifikasi === 'menunggu')
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4" role="status">
            <x-ikon nama="jam" class="mt-0.5 size-5 text-amber-600" />
            <div>
                <p class="text-sm font-semibold text-amber-900">Akun Anda sedang menunggu verifikasi dari kader posyandu.</p>
                <p class="mt-1 text-xs text-amber-700">Beberapa fitur mungkin belum tersedia sampai akun diverifikasi.</p>
            </div>
        </div>
    @elseif ($orangTua && $orangTua->status_verifikasi === 'ditolak')
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4" role="alert">
            <x-ikon nama="tanda" class="mt-0.5 size-5 text-red-600" />
            <div>
                <p class="text-sm font-semibold text-red-900">Verifikasi akun Anda ditolak.</p>
                @if ($orangTua->alasan_penolakan)
                    <p class="mt-1 text-xs text-red-700">Alasan: {{ $orangTua->alasan_penolakan }}</p>
                @endif
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <x-ringkas label="Role" ikon="hati" warna="emerald">Orang Tua</x-ringkas>
        <x-ringkas label="Posyandu" ikon="beranda" warna="sky">{{ $orangTua?->posyandu?->nama ?? '-' }}</x-ringkas>
        <x-ringkas label="Status Verifikasi" ikon="centang" warna="amber">{{ ucfirst($orangTua?->status_verifikasi ?? '-') }}</x-ringkas>
    </div>

    <div class="mt-10 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-2 text-lg font-bold text-slate-900">Menu Orang Tua</h2>
        <p class="text-sm leading-relaxed text-slate-500">Fitur melihat data anak, riwayat pemeriksaan, jadwal posyandu, dan konsultasi akan tersedia setelah PBI masing-masing diimplementasikan.</p>
    </div>
@endsection
