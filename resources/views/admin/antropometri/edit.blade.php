@extends('layouts.app')

@section('title', 'Ubah Standar Antropometri')

@section('content')
    <h1 class="mb-4 text-xl font-semibold">Ubah Nilai Standar Antropometri</h1>

    <form method="POST" action="{{ route('admin.antropometri.update', $standar) }}" class="max-w-xl rounded border border-slate-200 bg-white p-4">
        @csrf
        @method('PUT')

        @include('admin.antropometri._form', ['standar' => $standar])

        <div class="mt-6 flex gap-2">
            <button type="submit" class="rounded bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.antropometri.index') }}" class="rounded border border-slate-300 px-4 py-2 text-sm hover:bg-slate-100">
                Batal
            </a>
        </div>
    </form>
@endsection
