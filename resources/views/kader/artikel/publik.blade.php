@extends('layouts.app')

@section('title', 'Artikel Edukasi')

@section('content')
    <div class="mb-4">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Artikel Edukasi</h1>
        <p class="mt-1 text-sm text-slate-500">Informasi kesehatan anak dari tim posyandu.</p>
    </div>

    {{-- Filter kategori --}}
    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('kader.artikel.publik') }}"
           @class([
               'rounded-full border px-3 py-1 text-xs font-medium',
               'border-emerald-600 bg-emerald-600 text-white' => $kategoriAktif === '',
               'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $kategoriAktif !== '',
           ])>
            Semua
        </a>
        @foreach ($kategoriList as $key => $label)
            <a href="{{ route('kader.artikel.publik', ['kategori' => $key]) }}"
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
            Belum ada artikel yang diterbitkan.
        </p>
    @else
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($artikel as $item)
                <a href="{{ route('kader.artikel.show', $item) }}"
                   class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm hover:border-emerald-400 hover:shadow-sm">
                    @if ($item->gambar)
                        <img src="{{ asset('storage/'.$item->gambar) }}"
                             alt="{{ $item->judul }}"
                             class="h-44 w-full object-cover">
                    @endif
                    <div class="flex flex-1 flex-col p-4">
                    <div class="mb-2">
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600">
                            {{ $item->labelKategori() }}
                        </span>
                    </div>
                    <h2 class="mb-1 font-semibold text-slate-900">{{ $item->judul }}</h2>
                    <p class="mt-auto text-xs text-slate-400">
                        {{ $item->updated_at->isoFormat('D MMM YYYY') }} &bull;
                        {{ $item->penulis?->name ?? '-' }}
                    </p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $artikel->links() }}
        </div>
    @endif
@endsection
