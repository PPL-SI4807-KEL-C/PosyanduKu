@extends('layouts.app')

@section('title', 'Riwayat Kehadiran Balita')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold">Riwayat Kehadiran Balita</h1>
            <p class="text-sm text-slate-600">
                Catatan kehadiran aktual balita Anda pada kegiatan posyandu di
                <span class="font-medium text-emerald-800">{{ $posyandu->nama ?? 'Posyandu' }}</span>.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <x-tombol :href="route('orang-tua.rsvp.index')" varian="sekunder">
                Jadwal & RSVP
            </x-tombol>
        </div>
    </div>

    @if ($daftarBalita->count() > 1)
        <div class="mb-4 flex flex-wrap items-center gap-2">
            <a href="{{ route('orang-tua.daftar-hadir.index') }}"
               @class([
                   'rounded-full border px-3 py-1 text-xs font-medium',
                   'border-emerald-600 bg-emerald-600 text-white' => $balitaIdDipilih === 0,
                   'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $balitaIdDipilih !== 0,
               ])>
                Semua Anak
            </a>
            @foreach ($daftarBalita as $balita)
                <a href="{{ route('orang-tua.daftar-hadir.index', ['balita_id' => $balita->id]) }}"
                   @class([
                       'rounded-full border px-3 py-1 text-xs font-medium',
                       'border-emerald-600 bg-emerald-600 text-white' => $balitaIdDipilih === $balita->id,
                       'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $balitaIdDipilih !== $balita->id,
                   ])>
                    {{ $balita->nama }}
                </a>
            @endforeach
        </div>
    @endif

    <x-kartu judul="Daftar Riwayat Kehadiran Anak">
        <x-tabel :data="$riwayatHadir"
                 :kolom="['Balita', 'Kegiatan & Tanggal', 'Posyandu & Lokasi', 'Status Kehadiran', 'Dicatat Oleh']"
                 kosong="Belum ada catatan riwayat kehadiran kegiatan posyandu untuk balita Anda.">
            @foreach ($riwayatHadir as $item)
                <tr class="hover:bg-slate-50/80">
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">
                        {{ $item->balita?->nama ?? '-' }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-slate-900">{{ $item->jadwal?->kegiatan ?? '-' }}</div>
                        <div class="text-xs text-slate-500">
                            {{ $item->jadwal?->tanggal?->translatedFormat('d M Y') }} &middot; {{ $item->jadwal?->jam_formatted }} WIB
                        </div>
                    </td>
                    <td class="px-4 py-3 text-slate-700">
                        <div>{{ $item->jadwal?->posyandu?->nama ?? '-' }}</div>
                        <div class="text-xs text-slate-500">{{ $item->jadwal?->lokasi ?? '-' }}</div>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        @if ($item->hadir)
                            <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                Hadir
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800">
                                Tidak Hadir
                            </span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-600">
                        {{ $item->kader?->user?->name ?? '-' }}
                    </td>
                </tr>
            @endforeach
        </x-tabel>
    </x-kartu>
@endsection
