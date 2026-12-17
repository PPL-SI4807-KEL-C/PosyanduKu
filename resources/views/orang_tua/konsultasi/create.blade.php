@extends('layouts.app')

@section('title', 'Ajukan Pertanyaan')

@section('content')
    <div class="max-w-2xl space-y-5">
        <x-tombol :href="route('orang-tua.konsultasi.index')" varian="sekunder" ukuran="kecil">Kembali</x-tombol>
        <x-kartu judul="Ajukan Pertanyaan kepada Bidan">
            <form method="POST" action="{{ route('orang-tua.konsultasi.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="balita_id" class="mb-1 block text-sm font-medium">Anak Terkait</label>
                    <select id="balita_id" name="balita_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs">
                        <option value="">Pilih anak</option>
                        @foreach ($balita as $anak)
                            <option value="{{ $anak->id }}" @selected(old('balita_id') == $anak->id)>{{ $anak->nama }}</option>
                        @endforeach
                    </select>
                    @error('balita_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <x-input name="judul" label="Judul Pertanyaan" :value="old('judul')" maxlength="150" required />
                <div>
                    <label for="pertanyaan" class="mb-1 block text-sm font-medium">Isi Pertanyaan</label>
                    <textarea id="pertanyaan" name="pertanyaan" rows="6" required maxlength="5000" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-xs">{{ old('pertanyaan') }}</textarea>
                    @error('pertanyaan')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex gap-2">
                    <x-tombol type="submit">Kirim Pertanyaan</x-tombol>
                    <x-tombol :href="route('orang-tua.konsultasi.index')" varian="sekunder">Batal</x-tombol>
                </div>
            </form>
        </x-kartu>
    </div>
@endsection
