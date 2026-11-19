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
    <p {{ $attributes->class('rounded border border-dashed border-slate-300 bg-white px-4 py-8 text-center text-sm text-slate-500') }}>
        {{ $kosong }}
    </p>
@else
    <div {{ $attributes->class('overflow-x-auto rounded border border-slate-200 bg-white') }}>
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-100 text-slate-600">
                <tr>
                    @foreach ($kolom as $judul)
                        @php
                            $label = is_array($judul) ? $judul['label'] : $judul;
                            $kelas = is_array($judul) ? ($judul['kelas'] ?? '') : '';
                        @endphp
                        <th class="px-4 py-2 font-medium {{ $kelas }}">
                            @if ($label === '')
                                <span class="sr-only">Aksi</span>
                            @else
                                {{ $label }}
                            @endif
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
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
