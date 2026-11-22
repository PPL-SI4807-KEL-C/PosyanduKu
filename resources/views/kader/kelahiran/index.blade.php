@extends('layouts.app')

@section('title', 'Data Kelahiran')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold">Data Kelahiran Balita</h1>
            <p class="text-sm text-slate-600">Catatan riwayat kelahiran serta penanda Berat Badan Lahir Rendah (BBLR &lt; 2.500 gram).</p>
        </div>

        <x-tombol :href="route('kader.kelahiran.create')">Catat Data Kelahiran</x-tombol>
    </div>

    <form method="GET" action="{{ route('kader.kelahiran.index') }}" class="mb-4 flex flex-wrap gap-2">
        <label for="kategori" class="sr-only">Kategori Berat Lahir</label>
        <select id="kategori" name="kategori"
                class="rounded border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
            <option value="">Semua kategori</option>
            <option value="bblr" @selected($kategori === 'bblr')>BBLR (&lt; 2.500 gram)</option>
            <option value="normal" @selected($kategori === 'normal')>Normal (&ge; 2.500 gram)</option>
        </select>

        <label for="cari" class="sr-only">Cari nama balita atau orang tua</label>
        <input type="search" id="cari" name="cari" value="{{ $cari }}" placeholder="Cari nama balita atau orang tua"
               class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">

        <x-tombol varian="sekunder">Tampilkan</x-tombol>
    </form>

    <x-tabel :data="$daftarKelahiran"
             :kolom="[
                 'Nama Balita',
                 'Berat Lahir',
                 ['label' => 'Panjang & Usia Kehamilan', 'kelas' => 'hidden md:table-cell'],
                 ['label' => 'Tempat Lahir', 'kelas' => 'hidden lg:table-cell'],
                 ''
             ]"
             kosong="Belum ada data kelahiran yang dicatat.">
        @foreach ($daftarKelahiran as $item)
            <tr>
                <td class="px-4 py-2">
                    <div class="font-medium">
                        <a href="{{ route('kader.balita.show', $item->balita) }}" class="hover:text-emerald-700 hover:underline">
                            {{ $item->balita->nama }}
                        </a>
                    </div>
                    <div class="text-xs text-slate-500">Ortu: {{ $item->balita->orangTua->user->name }}</div>
                </td>
                <td class="px-4 py-2">
                    <div class="font-medium">{{ number_format($item->berat_lahir_gram) }} gram</div>
                    @if ($item->isBBLR())
                        <span class="mt-0.5 inline-block rounded-full bg-rose-100 px-2 py-0.5 text-xs font-semibold text-rose-800">
                            BBLR (&lt; 2.500 g)
                        </span>
                    @else
                        <span class="mt-0.5 inline-block rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800">
                            Normal
                        </span>
                    @endif
                </td>
                <td class="hidden px-4 py-2 md:table-cell">
                    <div>{{ $item->panjang_lahir_cm }} cm</div>
                    <div class="text-xs text-slate-500">{{ $item->usia_kehamilan_minggu }} minggu kehamilan</div>
                </td>
                <td class="hidden px-4 py-2 lg:table-cell">
                    {{ $item->tempat_lahir ?: '-' }}
                </td>
                <td class="px-4 py-2">
                    <div class="flex flex-wrap justify-end gap-2">
                        <x-tombol :href="route('kader.kelahiran.edit', $item)" varian="sekunder" ukuran="kecil">Ubah</x-tombol>
                        <x-hapus :action="route('kader.kelahiran.destroy', $item)" :nama="'data kelahiran '.$item->balita->nama" />
                    </div>
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection