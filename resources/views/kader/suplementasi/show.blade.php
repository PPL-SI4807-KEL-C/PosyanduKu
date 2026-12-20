@extends('layouts.app')

@section('title', 'Detail Catatan Suplementasi — PosyanduKu')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Detail Pemberian</h1>
            <a href="{{ route('kader.suplementasi.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali</a>
        </div>
        <dl class="space-y-4 rounded-xl bg-white p-6 shadow-sm">
            <div><dt class="text-sm text-gray-500">Balita</dt><dd class="font-medium">{{ $suplementasi->balita->nama }}</dd></div>
            <div><dt class="text-sm text-gray-500">Jenis</dt><dd class="font-medium">{{ $suplementasi->label_jenis }}</dd></div>
            <div><dt class="text-sm text-gray-500">Tanggal</dt><dd class="font-medium">{{ $suplementasi->tanggal->format('d/m/Y') }}</dd></div>
            <div><dt class="text-sm text-gray-500">Dosis</dt><dd class="font-medium">{{ $suplementasi->dosis }}</dd></div>
            <div><dt class="text-sm text-gray-500">Dicatat oleh</dt><dd class="font-medium">{{ $suplementasi->kader->user->name ?? '-' }}</dd></div>
        </dl>
        <div class="mt-4 flex gap-2">
            <a href="{{ route('kader.suplementasi.edit', $suplementasi) }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white">Ubah</a>
            <form action="{{ route('kader.suplementasi.destroy', $suplementasi) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus catatan pemberian ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white">Hapus</button>
            </form>
        </div>
    </div>
@endsection
