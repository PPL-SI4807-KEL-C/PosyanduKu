{{--
    Tabel data dengan pesan kosong dan pagination otomatis.
    Pemakaian:
        <x-tabel :data="$posyandu" :kolom="['Nama', 'Wilayah', ['label' => 'Alamat', 'kelas' => 'hidden md:table-cell'], '']"
                 kosong="Belum ada data posyandu.">
            @foreach ($posyandu as $item)
                <tr>...</tr>
            @endforeach
        </x-tabel>
    kolom : daftar judul kolom; berupa teks, atau ['label' => ..., 'kelas' => ...] untuk kelas tambahan.
            Judul kosong ('') dipakai untuk kolom aksi.
    data  : paginator atau koleksi; pagination tampil otomatis jika data berupa paginator.
--}}
@props(['data', 'kolom' => [], 'kosong' => 'Belum ada data.'])

@if ($data->isEmpty())
    <div {{ $attributes->class('flex flex-col items-center gap-2 rounded-xl border border-dashed border-slate-300 bg-white px-4 py-12 text-center') }}>
        <span class="flex size-11 items-center justify-center rounded-full bg-slate-100 text-slate-400">
            <x-ikon nama="kotak" class="size-6" />
        </span>
        <p class="text-sm text-slate-500">{{ $kosong }}</p>
    </div>
@else
    <div {{ $attributes->class('scroll-halus overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm') }}>
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    @foreach ($kolom as $judul)
                        @php
                            $label = is_array($judul) ? $judul['label'] : $judul;
                            $kelas = is_array($judul) ? ($judul['kelas'] ?? '') : '';
                        @endphp
                        <th class="px-4 py-3 font-semibold {{ $kelas }}">
                            @if ($label === '')
                                <span class="sr-only">Aksi</span>
                            @else
                                {{ $label }}
                            @endif
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-emerald-50/40">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @if ($data instanceof \Illuminate\Contracts\Pagination\Paginator && $data->hasPages())
        <div class="mt-4">
            {{ $data->links() }}
        </div>
    @endif
@endif
