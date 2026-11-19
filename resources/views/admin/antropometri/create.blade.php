@extends('layouts.app')

@section('title', 'Tambah Standar Antropometri')

@section('content')
    <h1 class="mb-4 text-xl font-semibold">Tambah Baris Standar Antropometri</h1>

    <form method="POST" action="{{ route('admin.antropometri.store') }}" class="max-w-xl rounded border border-slate-200 bg-white p-4">
        @csrf

        @include('admin.antropometri._form')

        <div class="mt-6 flex gap-2">
            <button type="submit" class="rounded bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                Simpan Baris
            </button>
            <a href="{{ route('admin.antropometri.index') }}" class="rounded border border-slate-300 px-4 py-2 text-sm hover:bg-slate-100">
                Batal
            </a>
        </div>
    </form>
@endsection
