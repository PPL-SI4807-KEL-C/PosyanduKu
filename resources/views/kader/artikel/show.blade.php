@extends('layouts.app')

@section('title', $artikel->judul)

@section('content')
    @php($routeDaftar = auth()->user()->isOrangTua() ? 'kader.artikel.publik' : 'kader.artikel.index')

    <div class="mb-4 flex items-center gap-2 text-sm text-slate-500">
        <a href="{{ route($routeDaftar) }}" class="hover:text-emerald-700 hover:underline">
            Artikel Edukasi
        </a>
        <span>/</span>
        <span class="truncate">{{ $artikel->judul }}</span>
    </div>

    <article class="max-w-3xl rounded-xl border border-slate-200 bg-white shadow-sm p-6">
        <div class="mb-2 flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-700">
                {{ $artikel->labelKategori() }}
            </span>
            <span @class([
                'rounded-full px-2 py-0.5 text-xs font-medium',
                'bg-slate-200 text-slate-700' => $artikel->status === 'draft',
                'bg-emerald-100 text-emerald-800' => $artikel->status === 'terbit',
                'bg-amber-100 text-amber-800' => $artikel->status === 'arsip',
            ])>
                {{ ucfirst($artikel->status) }}
            </span>
        </div>

        <h1 class="mb-2 text-2xl font-bold tracking-tight text-slate-900">{{ $artikel->judul }}</h1>

        <p class="mb-6 text-sm text-slate-500">
            Ditulis oleh {{ $artikel->penulis?->name ?? '-' }} &bull;
            {{ $artikel->updated_at->isoFormat('D MMMM YYYY') }}
        </p>

        @if ($artikel->gambar)
            <img src="{{ asset('storage/'.$artikel->gambar) }}"
                 alt="{{ $artikel->judul }}"
                 class="mb-6 max-h-[420px] w-full rounded-lg border object-cover">
        @endif

        <div class="prose prose-sm max-w-none text-slate-700">
            {!! nl2br(e($artikel->isi)) !!}
        </div>

        <div class="mt-8 flex gap-2 border-t border-slate-100 pt-4">
            @if (! auth()->user()->isOrangTua())
                <a href="{{ route('kader.artikel.edit', $artikel) }}"
                   class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50">
                    Ubah
                </a>
            @endif
            <a href="{{ route($routeDaftar) }}"
               class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50">
                Kembali
            </a>
        </div>
    </article>
@endsection
