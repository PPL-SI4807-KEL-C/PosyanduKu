@extends('layouts.app')

@section('title', 'Tulis Artikel Edukasi')

@section('content')
    <h1 class="mb-5 text-2xl font-bold tracking-tight text-slate-900">Tulis Artikel Edukasi</h1>

    <form method="POST" action="{{ route('kader.artikel.store') }}"
          class="max-w-3xl rounded-xl border border-slate-200 bg-white shadow-sm p-4" enctype="multipart/form-data">
        @csrf

        @include('kader.artikel._form')

        <div class="mt-6 flex gap-2">
            <button type="submit"
                    class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                Simpan sebagai Draft
            </button>
            <a href="{{ route('kader.artikel.index') }}"
               class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
@endsection
