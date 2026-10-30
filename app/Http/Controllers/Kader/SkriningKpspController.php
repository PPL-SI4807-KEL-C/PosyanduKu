<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSkriningKpspRequest;
use App\Http\Requests\UpdateSkriningKpspRequest;
use App\Models\Balita;
use App\Models\Kader;
use App\Models\SkriningKpsp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PBI-20 Kelola Skrining Perkembangan Anak / KPSP (PSKC-20).
 *
 * Akses:
 *   - kader: CRUD (catat, ubah, hapus data salah input)
 *   - orang_tua: baca riwayat skrining anak sendiri
 *
 * Catatan: hasil skrining bukan diagnosis medis.
 *
 * TODO: Pasang middleware auth + role setelah autentikasi (FR-08) selesai.
 */
class SkriningKpspController extends Controller
{
    /**
     * Daftar skrining, dapat difilter per balita.
     */
    public function index(Request $request): View
    {
        $balitaId = $request->integer('balita_id') ?: null;

        $query = SkriningKpsp::query()
            ->with(['balita', 'kader.user'])
            ->orderByDesc('tanggal');

        if ($balitaId !== null) {
            $query->untukBalita($balitaId);
        }

        $skrining = $query->paginate(10)->withQueryString();

        $balitaList = Balita::query()
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return view('kader.skrining_kpsp.index', [
            'skrining'    => $skrining,
            'balitaList'  => $balitaList,
            'balitaAktif' => $balitaId,
        ]);
    }

    /**
     * Detail satu skrining.
     */
    public function show(SkriningKpsp $skriningKpsp): View
    {
        return view('kader.skrining_kpsp.show', [
            'skrining' => $skriningKpsp->load(['balita', 'kader.user']),
        ]);
    }

    public function create(): View
    {
        $balitaList = Balita::query()
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return view('kader.skrining_kpsp.create', [
            'balitaList'   => $balitaList,
            'kelompokUsia' => SkriningKpsp::KELOMPOK_USIA,
        ]);
    }

    public function store(StoreSkriningKpspRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // kader_id: gunakan id=1 sampai autentikasi tersedia
        $kader = Kader::first();

        $skrining = SkriningKpsp::create([
            ...$validated,
            'kader_id' => $kader?->id ?? 1,
            'hasil'    => SkriningKpsp::hitungHasil((int) $validated['jumlah_ya']),
        ]);

        $balita = Balita::find($skrining->balita_id);

        return redirect()
            ->route('kader.skrining-kpsp.index')
            ->with('sukses', "Skrining KPSP {$balita?->nama} berhasil dicatat dengan hasil: {$skrining->labelHasil()}.");
    }

    public function edit(SkriningKpsp $skriningKpsp): View
    {
        $balitaList = Balita::query()
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return view('kader.skrining_kpsp.edit', [
            'skrining'     => $skriningKpsp->load('balita'),
            'balitaList'   => $balitaList,
            'kelompokUsia' => SkriningKpsp::KELOMPOK_USIA,
        ]);
    }

    public function update(UpdateSkriningKpspRequest $request, SkriningKpsp $skriningKpsp): RedirectResponse
    {
        $validated = $request->validated();

        $skriningKpsp->update([
            ...$validated,
            'hasil' => SkriningKpsp::hitungHasil((int) $validated['jumlah_ya']),
        ]);

        return redirect()
            ->route('kader.skrining-kpsp.index')
            ->with('sukses', "Data skrining KPSP berhasil diperbarui. Hasil baru: {$skriningKpsp->refresh()->labelHasil()}.");
    }

    /**
     * Hapus data skrining (hanya data salah input, setelah konfirmasi).
     */
    public function destroy(SkriningKpsp $skriningKpsp): RedirectResponse
    {
        $balitaNama = $skriningKpsp->balita?->nama ?? 'balita';
        $skriningKpsp->delete();

        return redirect()
            ->route('kader.skrining-kpsp.index')
            ->with('sukses', "Data skrining KPSP {$balitaNama} berhasil dihapus.");
    }
}
