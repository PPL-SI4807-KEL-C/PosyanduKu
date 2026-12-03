@extends('layouts.app')

@section('title', 'Ubah Artikel – ' . $artikel->judul)

@section('content')
    <h1 class="mb-4 text-xl font-semibold">Ubah Artikel</h1>

    <form method="POST" action="{{ route('kader.artikel.update', $artikel) }}"
          class="max-w-3xl rounded border border-slate-200 bg-white p-4" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('kader.artikel._form')

        <div class="mt-6 flex gap-2">
            <button type="submit"
                    class="rounded bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                Perbarui
            </button>
            <a href="{{ route('kader.artikel.index') }}"
               class="rounded border border-slate-300 px-4 py-2 text-sm hover:bg-slate-100">
                Batal
            </a>
        </div>
    </form>
@endsection
