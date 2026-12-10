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
        {{ $attributes->class('rounded-lg border border-red-300 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 shadow-xs transition hover:bg-red-50') }}>
    {{ $label }}
</button>

<dialog id="{{ $idDialog }}" aria-labelledby="{{ $idDialog }}-judul"
        class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl border border-slate-200 p-0 text-left text-slate-800 shadow-lg backdrop:bg-slate-900/50">
    <form method="POST" action="{{ $action }}" class="p-6">
        @csrf
        @method('DELETE')

        <div class="mb-4 flex size-11 items-center justify-center rounded-full bg-red-100 text-red-600">
            <x-ikon nama="tanda" class="size-6" />
        </div>

        <h2 id="{{ $idDialog }}-judul" class="mb-1.5 text-lg font-semibold text-slate-900">Konfirmasi hapus</h2>
        <p class="mb-5 text-sm leading-relaxed text-slate-600">{{ $pesan }}</p>

        @if ($slot->isNotEmpty())
            <div class="mb-5 space-y-3">{{ $slot }}</div>
        @endif

        <div class="flex justify-end gap-2">
            <button type="button" onclick="this.closest('dialog').close()"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Batal
            </button>
            <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700">
                Ya, hapus
            </button>
        </div>
    </form>
</dialog>
