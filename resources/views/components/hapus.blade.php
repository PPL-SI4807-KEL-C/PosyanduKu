{{--
    Tombol hapus dengan dialog konfirmasi. Mengirim form DELETE beserta token CSRF.
    Pemakaian:
        <x-hapus :action="route('admin.posyandu.destroy', $item)" :nama="$item->nama" />
    Isi slot ikut terkirim bersama form, mis. kolom alasan hapus yang wajib (PBI-08):
        <x-hapus :action="..." :nama="...">
            <x-input name="alasan_hapus" label="Alasan hapus" required />
        </x-hapus>
    pesan : kalimat konfirmasi pengganti (opsional).
    label : teks tombol pembuka (default "Hapus").
--}}
@props(['action', 'nama' => null, 'pesan' => null, 'label' => 'Hapus'])

@php
    $idDialog = 'dialog-hapus-'.\Illuminate\Support\Str::random(8);
    $pesan ??= ($nama ? "Hapus {$nama}?" : 'Hapus data ini?').' Data yang dihapus tidak dapat dikembalikan.';
@endphp

<button type="button" onclick="document.getElementById('{{ $idDialog }}').showModal()"
        {{ $attributes->class('rounded border border-red-300 bg-white px-3 py-1 text-xs text-red-700 hover:bg-red-50') }}>
    {{ $label }}
</button>

<dialog id="{{ $idDialog }}" aria-labelledby="{{ $idDialog }}-judul"
        class="m-auto w-[calc(100%-2rem)] max-w-sm rounded border border-slate-200 p-0 text-left text-slate-800 shadow-lg backdrop:bg-slate-900/50">
    <form method="POST" action="{{ $action }}" class="p-4">
        @csrf
        @method('DELETE')

        <h2 id="{{ $idDialog }}-judul" class="mb-2 text-base font-semibold">Konfirmasi hapus</h2>
        <p class="mb-4 text-sm text-slate-600">{{ $pesan }}</p>

        @if ($slot->isNotEmpty())
            <div class="mb-4 space-y-3">{{ $slot }}</div>
        @endif

        <div class="flex justify-end gap-2">
            <button type="button" onclick="this.closest('dialog').close()"
                    class="rounded border border-slate-300 bg-white px-4 py-2 text-sm hover:bg-slate-100">
                Batal
            </button>
            <button type="submit" class="rounded bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                Ya, hapus
            </button>
        </div>
    </form>
</dialog>
