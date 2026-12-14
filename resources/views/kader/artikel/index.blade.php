@extends('layouts.app')

@section('title', 'Kelola Artikel Edukasi')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Artikel Edukasi</h1>

        <a href="{{ route('kader.artikel.create') }}"
           class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
            Tulis Artikel
        </a>
    </div>

    {{-- Filter kategori --}}
    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('kader.artikel.index') }}"
           @class([
               'rounded-full border px-3 py-1 text-xs font-medium',
               'border-emerald-600 bg-emerald-600 text-white' => $kategoriAktif === '',
               'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $kategoriAktif !== '',
           ])>
            Semua
        </a>
        @foreach ($kategoriList as $key => $label)
            <a href="{{ route('kader.artikel.index', ['kategori' => $key]) }}"
               @class([
                   'rounded-full border px-3 py-1 text-xs font-medium',
                   'border-emerald-600 bg-emerald-600 text-white' => $kategoriAktif === $key,
                   'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $kategoriAktif !== $key,
               ])>
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if ($artikel->isEmpty())
        <p class="rounded-lg border border-dashed border-slate-300 bg-white px-4 py-8 text-center text-sm text-slate-500">
            Belum ada artikel.
        </p>
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-4 py-2 font-medium">Judul</th>
                        <th class="px-4 py-2 font-medium">Gambar</th>
                        <th class="px-4 py-2 font-medium">Kategori</th>
                        <th class="hidden px-4 py-2 font-medium md:table-cell">Penulis</th>
                        <th class="px-4 py-2 font-medium">Status</th>
                        <th class="px-4 py-2 font-medium"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($artikel as $item)
                        <tr>
                            <td class="max-w-xs px-4 py-2 font-medium">
                                <a href="{{ route('kader.artikel.show', $item) }}"
                                   class="hover:text-emerald-700 hover:underline">
                                    {{ $item->judul }}
                                </a>
                            </td>
                            <td class="px-4 py-2">
                                @if ($item->gambar)
                                    <img src="{{ asset('storage/'.$item->gambar) }}"
                                         alt="{{ $item->judul }}"
                                         class="h-12 w-16 rounded-lg border object-cover">
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-2">
                                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-700">
                                    {{ $item->labelKategori() }}
                                </span>
                            </td>
                            <td class="hidden px-4 py-2 text-slate-600 md:table-cell">
                                {{ $item->penulis?->name ?? '-' }}
                            </td>
                            <td class="px-4 py-2">
                                <span @class([
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    'bg-slate-200 text-slate-700' => $item->status === 'draft',
                                    'bg-emerald-100 text-emerald-800' => $item->status === 'terbit',
                                    'bg-amber-100 text-amber-800' => $item->status === 'arsip',
                                ])>
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('kader.artikel.edit', $item) }}"
                                       class="rounded-lg border border-slate-300 bg-white px-3 py-1 shadow-xs text-xs hover:bg-slate-100">
                                        Ubah
                                    </a>
                                    @if ($item->isDraft())
                                        <form method="POST" action="{{ route('kader.artikel.destroy', $item) }}"
                                              onsubmit="return confirm({{ Js::from('Hapus artikel "'.$item->judul.'"? Data yang dihapus tidak dapat dikembalikan.') }})">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg border border-red-300 px-3 py-1 text-xs text-red-700 hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $artikel->links() }}
        </div>
    @endif
@endsection
