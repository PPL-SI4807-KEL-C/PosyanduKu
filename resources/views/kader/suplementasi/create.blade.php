@extends('layouts.app')

@section('title', 'Catat Pemberian Suplementasi — PosyanduKu')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Catat Pemberian</h1>
            <a href="{{ route('kader.suplementasi.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali</a>
        </div>
        @include('kader.suplementasi._form', ['action' => route('kader.suplementasi.store'), 'method' => 'POST'])
    </div>
@endsection
