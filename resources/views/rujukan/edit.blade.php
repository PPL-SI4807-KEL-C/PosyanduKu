@extends('layouts.app')

@section('title', 'Ubah Rujukan Balita')

@section('content')
    <div class="mb-4">
        <a href="{{ route('kader.rujukan.show', $rujukan) }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali ke detail</a>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Ubah Rujukan Balita</h1>
        <p class="text-sm text-slate-500">{{ $rujukan->balita->nama }}</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('kader.rujukan.update', $rujukan) }}" class="max-w-xl space-y-4 rounded-xl border border-slate-200 bg-white shadow-sm p-4">
        @csrf
        @method('PUT')

        <div>
            <label for="alasan" class="mb-1 block text-sm font-medium">Alasan rujukan</label>
            <textarea id="alasan" name="alasan" rows="4" required maxlength="5000"
                      class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs text-sm">{{ old('alasan', $rujukan->alasan) }}</textarea>
            @error('alasan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('kader.rujukan.show', $rujukan) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50">Batal</a>
        </div>
    </form>
@endsection
