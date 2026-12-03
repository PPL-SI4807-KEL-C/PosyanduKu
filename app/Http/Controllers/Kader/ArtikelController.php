<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArtikelRequest;
use App\Http\Requests\UpdateArtikelRequest;
use App\Models\Artikel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * PBI-19 Kelola Artikel Edukasi (PSKC-19).
 *
 * Akses:
 *   - admin & kader: CRUD (tambah, ubah, hapus draft)
 *   - admin saja: publikasikan atau arsipkan
 *   - orang_tua: baca artikel terbit saja (via route tersendiri)
 */
class ArtikelController extends Controller
{
    /**
     * Daftar artikel dengan filter kategori dan pagination.
     */
    public function index(Request $request): View
    {
        $kategori = $request->string('kategori')->trim()->toString();

        $artikel = Artikel::query()
            ->with('penulis')
            ->kategori($kategori ?: null)
            ->orderByDesc('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('kader.artikel.index', [
            'artikel' => $artikel,
            'kategoriAktif' => $kategori,
            'kategoriList' => Artikel::KATEGORI_LABEL,
        ]);
    }

    /**
     * Daftar artikel terbit untuk dibaca orang tua.
     */
    public function daftarPublik(Request $request): View
    {
        $kategori = $request->string('kategori')->trim()->toString();

        $artikel = Artikel::query()
            ->terbit()
            ->kategori($kategori ?: null)
            ->orderByDesc('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('kader.artikel.publik', [
            'artikel' => $artikel,
            'kategoriAktif' => $kategori,
            'kategoriList' => Artikel::KATEGORI_LABEL,
        ]);
    }

    /**
     * Detail artikel (orang tua hanya dapat membaca artikel terbit).
     */
    public function show(Request $request, Artikel $artikel): View
    {
        if ($request->user()?->isOrangTua() === true && ! $artikel->isTerbit()) {
            abort(404);
        }

        return view('kader.artikel.show', [
            'artikel' => $artikel->load('penulis'),
        ]);
    }

    public function create(): View
    {
        return view('kader.artikel.create', [
            'kategoriList' => Artikel::KATEGORI_LABEL,
        ]);
    }

    public function store(StoreArtikelRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $gambar = $request->file('gambar');

        if ($gambar) {
            $data['gambar'] = $gambar->store('artikel', 'public');
        }

        $artikel = Artikel::create([
            ...$data,
            'penulis_id' => $request->user()->id,
            'status' => Artikel::STATUS_DRAFT,
        ]);

        return redirect()
            ->route('kader.artikel.index')
            ->with('sukses', "Artikel \"{$artikel->judul}\" berhasil disimpan sebagai draft.");
    }

    public function edit(Artikel $artikel): View
    {
        return view('kader.artikel.edit', [
            'artikel' => $artikel,
            'kategoriList' => Artikel::KATEGORI_LABEL,
        ]);
    }

    public function update(UpdateArtikelRequest $request, Artikel $artikel): RedirectResponse
    {
        $data = $request->validated();
        $gambar = $request->file('gambar');

        if ($gambar) {
            if ($artikel->gambar) {
                Storage::disk('public')->delete($artikel->gambar);
            }
            $data['gambar'] = $gambar->store('artikel', 'public');
        }

        $artikel->update($data);

        return redirect()
            ->route('kader.artikel.index')
            ->with('sukses', "Artikel \"{$artikel->judul}\" berhasil diperbarui.");
    }

    /**
     * Hapus artikel. Hanya artikel berstatus draft yang boleh dihapus.
     */
    public function destroy(Artikel $artikel): RedirectResponse
    {
        if (! $artikel->isDraft()) {
            return redirect()
                ->route('kader.artikel.index')
                ->with('gagal', 'Hanya artikel berstatus draft yang dapat dihapus. Arsipkan artikel ini terlebih dahulu.');
        }

        $judul = $artikel->judul;
        if ($artikel->gambar) {
            Storage::disk('public')->delete($artikel->gambar);
        }
        $artikel->delete();

        return redirect()
            ->route('kader.artikel.index')
            ->with('sukses', "Artikel \"{$judul}\" berhasil dihapus.");
    }
}
