@extends('layouts.app')

@section('title', 'Jadwal Kegiatan Posyandu')

@section('content')
    <div class="mb-5">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Jadwal Kegiatan Posyandu</h1>
        <p class="text-sm text-slate-600">
            Agenda kegiatan penimbangan, imunisasi, dan pemeriksaan balita di
            <span class="font-medium text-emerald-800">{{ $posyandu->nama ?? 'Posyandu' }}</span>
            @if ($posyandu?->wilayah)
                ({{ $posyandu->wilayah }})
            @endif
        </p>
    </div>

    {{-- Panduan Singkat untuk Orang Tua --}}
    <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50/70 p-4 text-xs text-emerald-900 sm:text-sm">
        <div class="flex items-start gap-2.5">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
            </svg>
            <div>
                <p class="font-semibold">Informasi untuk Orang Tua:</p>
                <p class="mt-0.5 text-emerald-800">
                    Mohon membawa <strong>Buku KIA (Kesehatan Ibu dan Anak)</strong> atau <strong>Buku KMS</strong> saat menghadiri posyandu. Datang tepat waktu sesuai jam pelaksanaan agar balita tidak terlalu lama menunggu antrean pemeriksaan.
                </p>
            </div>
        </div>
    </div>

    @if ($jadwal->isEmpty())
        <div class="rounded-lg border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
            <svg class="mx-auto h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.253M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
            </svg>
            <h3 class="mt-2 text-sm font-semibold text-slate-800">Belum Ada Agenda Mendatang</h3>
            <p class="mt-1 text-xs text-slate-500">Kader posyandu belum menjadwalkan kegiatan terbaru. Silakan periksa kembali secara berkala.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach ($jadwal as $item)
                <div class="flex flex-col justify-between rounded-lg border border-slate-200 bg-white p-4 shadow-sm transition hover:border-emerald-300">
                    <div>
                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-2.5">
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                Akan Datang
                            </span>
                            <span class="text-xs font-medium text-slate-500">
                                Pukul {{ $item->jam_formatted }} WIB
                            </span>
                        </div>

                        <div class="mt-3">
                            <h2 class="text-base font-semibold text-slate-900">
                                {{ $item->tanggal->translatedFormat('l, d F Y') }}
                            </h2>
                            <p class="mt-1 flex items-start gap-1.5 text-xs text-slate-600">
                                <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                                <span>{{ $item->lokasi }}</span>
                            </p>
                        </div>

                        <div class="mt-3 rounded-lg bg-slate-50 p-3 text-xs leading-relaxed text-slate-700">
                            <span class="font-semibold text-slate-800">Agenda:</span>
                            <p class="mt-0.5 whitespace-pre-line">{{ $item->kegiatan }}</p>
                        </div>
                    </div>

                    <div class="mt-4 border-t border-slate-100 pt-3 text-right">
                        <span class="text-xs text-slate-400">
                            Diselenggarakan oleh {{ $item->posyandu?->nama ?? 'Posyandu' }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($jadwal->hasPages())
            <div class="mt-4">
                {{ $jadwal->links() }}
            </div>
        @endif
    @endif
@endsection

