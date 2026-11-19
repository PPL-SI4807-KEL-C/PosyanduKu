@extends('layouts.app')

@section('title', 'Impor Standar Antropometri CSV')

@section('content')
    <h1 class="mb-2 text-xl font-semibold">Impor Standar Antropometri via CSV</h1>
    <p class="mb-4 text-sm text-slate-600">Unggah file CSV tabel standar acuan resmi WHO / Permenkes. Format kolom: [Umur/Tinggi], [−3 SD], [−2 SD], [−1 SD], [Median], [+1 SD], [+2 SD], [+3 SD].</p>

    <form method="POST" action="{{ route('admin.antropometri.proses-impor') }}" enctype="multipart/form-data" class="max-w-xl rounded border border-slate-200 bg-white p-4">
        @csrf

        <div class="space-y-4">
            <div>
                <label for="indeks" class="mb-1 block text-sm font-medium">Indeks Standar</label>
                <select id="indeks" name="indeks" required
                        class="w-full rounded border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                    <option value="">-- Pilih Indeks --</option>
                    @foreach (\App\Models\StandarAntropometri::INDEKS as $idx)
                        <option value="{{ $idx }}" @selected(old('indeks') === $idx)>
                            {{ $idx }} ({{ \App\Models\StandarAntropometri::LABEL_INDEKS[$idx] }})
                        </option>
                    @endforeach
                </select>
                @error('indeks')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jenis_kelamin" class="mb-1 block text-sm font-medium">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required
                        class="w-full rounded border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki (L)</option>
                    <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan (P)</option>
                </select>
                @error('jenis_kelamin')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="file_csv" class="mb-1 block text-sm font-medium">File CSV</label>
                <input type="file" id="file_csv" name="file_csv" accept=".csv,text/csv" required
                       class="w-full rounded border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
                <p class="mt-1 text-xs text-slate-500">Baris pertama dianggap sebagai header dan otomatis dilewati.</p>
                @error('file_csv')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex gap-2">
            <button type="submit" class="rounded bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                Unggah & Proses Impor
            </button>
            <a href="{{ route('admin.antropometri.index') }}" class="rounded border border-slate-300 px-4 py-2 text-sm hover:bg-slate-100">
                Batal
            </a>
        </div>
    </form>
@endsection
