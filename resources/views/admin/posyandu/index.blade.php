@extends('layouts.app')

@section('title', 'Data Posyandu')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-semibold">Data Posyandu</h1>

        <a href="{{ route('admin.posyandu.create') }}"
           class="rounded bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
            Tambah Posyandu
        </a>
    </div>

    <form method="GET" action="{{ route('admin.posyandu.index') }}" class="mb-4 flex gap-2">
        <label for="cari" class="sr-only">Cari nama posyandu</label>
        <input type="search" id="cari" name="cari" value="{{ $cari }}" placeholder="Cari nama posyandu"
               class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none sm:max-w-xs">
        <button type="submit" class="rounded border border-slate-300 bg-white px-4 py-2 text-sm hover:bg-slate-100">
            Cari
        </button>
    </form>

    @if ($posyandu->isEmpty())
        <p class="rounded border border-dashed border-slate-300 bg-white px-4 py-8 text-center text-sm text-slate-500">
            @if ($cari !== '')
                Tidak ada posyandu dengan nama "{{ $cari }}".
            @else
                Belum ada data posyandu.
            @endif
        </p>
    @else
        <div class="overflow-x-auto rounded border border-slate-200 bg-white">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-4 py-2 font-medium">Nama</th>
                        <th class="px-4 py-2 font-medium">Wilayah</th>
                        <th class="hidden px-4 py-2 font-medium md:table-cell">Alamat</th>
                        <th class="px-4 py-2 font-medium">Status</th>
                        <th class="px-4 py-2 font-medium"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($posyandu as $item)
                        <tr>
                            <td class="px-4 py-2 font-medium">{{ $item->nama }}</td>
                            <td class="px-4 py-2">{{ $item->wilayah }}</td>
                            <td class="hidden px-4 py-2 md:table-cell">{{ $item->alamat }}</td>
                            <td class="px-4 py-2">
                                <span @class([
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    'bg-emerald-100 text-emerald-800' => $item->isAktif(),
                                    'bg-slate-200 text-slate-700' => ! $item->isAktif(),
                                ])>
                                    {{ $item->isAktif() ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.posyandu.edit', $item) }}"
                                       class="rounded border border-slate-300 px-3 py-1 text-xs hover:bg-slate-100">
                                        Ubah
                                    </a>
                                    <form method="POST" action="{{ route('admin.posyandu.destroy', $item) }}"
                                          onsubmit="return confirm({{ Js::from('Hapus posyandu '.$item->nama.'? Data yang dihapus tidak dapat dikembalikan.') }})">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded border border-red-300 px-3 py-1 text-xs text-red-700 hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $posyandu->links() }}
        </div>
    @endif
@endsection
