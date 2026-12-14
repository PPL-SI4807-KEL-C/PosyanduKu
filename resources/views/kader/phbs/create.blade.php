@extends('layouts.app')
@section('title', 'Tambah Pendataan PHBS')
@section('content')
    <h1 class="mb-5 text-2xl font-bold tracking-tight text-slate-900">Tambah Pendataan PHBS</h1>
    <form method="POST" action="{{ route('kader.phbs.store') }}" class="max-w-3xl rounded-xl border border-slate-200 bg-white shadow-sm p-4">
        @csrf
        @include('kader.phbs._form')
        <div class="mt-6 flex gap-2">
            <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm text-white">Simpan</button>
            <a href="{{ route('kader.phbs.index') }}" class="rounded-lg border px-4 py-2 text-sm">Batal</a>
        </div>
    </form>
@endsection
