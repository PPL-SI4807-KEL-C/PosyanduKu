@extends('layouts.app')

@section('title', 'Ubah Posyandu')

@section('content')
    <h1 class="mb-4 text-xl font-semibold">Ubah Posyandu</h1>

    <form method="POST" action="{{ route('admin.posyandu.update', $posyandu) }}" class="max-w-xl rounded border border-slate-200 bg-white p-4">
        @csrf
        @method('PUT')

        @include('admin.posyandu._form', ['posyandu' => $posyandu])

        <div class="mt-6 flex gap-2">
            <button type="submit" class="rounded bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.posyandu.index') }}" class="rounded border border-slate-300 px-4 py-2 text-sm hover:bg-slate-100">
                Batal
            </a>
        </div>
    </form>
@endsection
