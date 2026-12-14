@extends('layouts.app')

@section('title', 'Ubah Posyandu')

@section('content')
    <h1 class="mb-5 text-2xl font-bold tracking-tight text-slate-900">Ubah Posyandu</h1>

    <form method="POST" action="{{ route('admin.posyandu.update', $posyandu) }}" class="max-w-xl rounded-xl border border-slate-200 bg-white shadow-sm p-4">
        @csrf
        @method('PUT')

        @include('admin.posyandu._form', ['posyandu' => $posyandu])

        <div class="mt-6 flex gap-2">
            <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.posyandu.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
@endsection
