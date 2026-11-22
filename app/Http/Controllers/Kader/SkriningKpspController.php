<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSkriningKpspRequest;
use App\Http\Requests\UpdateSkriningKpspRequest;
use App\Models\Balita;
use App\Models\Kader;
use App\Models\SkriningKpsp;
use Illuminate\Database\Eloquent\Collection;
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
 * Kader hanya mengelola skrining balita di posyandunya; orang tua hanya anaknya.
 */
class SkriningKpspController extends Controller
{
    /**
     * Daftar skrining, dapat difilter per balita.
     */
    public function index(Request $request): View
    {
        $balitaId = $request->integer('balita_id') ?: null;

        $posyanduId = $this->kaderLogin()->posyandu_id;

        $query = SkriningKpsp::query()
            ->with(['balita', 'kader.user'])
            ->whereHas('balita', fn ($q) => $q->where('posyandu_id', $posyanduId))
            ->orderByDesc('tanggal');

        if ($balitaId !== null) {
            $query->untukBalita($balitaId);
        }

        $skrining = $query->paginate(10)->withQueryString();

        $balitaList = $this->balitaPosyandu();

        return view('kader.skrining_kpsp.index', [
            'skrining' => $skrining,
            'balitaList' => $balitaList,
            'balitaAktif' => $balitaId,
        ]);
    }

    /**
     * Detail satu skrining.
     */
    public function show(SkriningKpsp $skriningKpsp): View
    {
        $this->pastikanPosyanduKader($skriningKpsp);

        return view('kader.skrining_kpsp.show', [
            'skrining' => $skriningKpsp->load(['balita', 'kader.user']),
        ]);
    }

    /**
     * Riwayat skrining untuk orang tua (hanya anak sendiri), dengan catatan bukan diagnosis medis.
     */
    public function indexOrangTua(Request $request): View
    {
        $anakList = Balita::query()
            ->whereHas('orangTua', fn ($q) => $q->where('user_id', auth()->id()))
            ->orderBy('nama')
            ->get(['id', 'nama']);

        $balitaTerpilih = $anakList->firstWhere('id', $request->integer('balita_id'));

        $skrining = SkriningKpsp::query()
            ->with('balita')
            ->whereIn('balita_id', $balitaTerpilih ? [$balitaTerpilih->id] : $anakList->pluck('id'))
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('orang_tua.skrining_kpsp.index', [
            'anakList' => $anakList,
            'balitaTerpilih' => $balitaTerpilih,
            'skrining' => $skrining,
        ]);
    }

    public function create(): View
    {
        return view('kader.skrining_kpsp.create', [
            'balitaList' => $this->balitaPosyandu(),
            'kelompokUsia' => SkriningKpsp::KELOMPOK_USIA,
        ]);
    }

    public function store(StoreSkriningKpspRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $skrining = SkriningKpsp::create([
            ...$validated,
            'kader_id' => $this->kaderLogin()->id,
            'hasil' => SkriningKpsp::hitungHasil((int) $validated['jumlah_ya']),
        ]);

        $balita = Balita::find($skrining->balita_id);

        return redirect()
            ->route('kader.skrining-kpsp.index')
            ->with('sukses', "Skrining KPSP {$balita?->nama} berhasil dicatat dengan hasil: {$skrining->labelHasil()}.");
    }

    public function edit(SkriningKpsp $skriningKpsp): View
    {
        $this->pastikanPosyanduKader($skriningKpsp);

        return view('kader.skrining_kpsp.edit', [
            'skrining' => $skriningKpsp->load('balita'),
            'balitaList' => $this->balitaPosyandu(),
            'kelompokUsia' => SkriningKpsp::KELOMPOK_USIA,
        ]);
    }

    public function update(UpdateSkriningKpspRequest $request, SkriningKpsp $skriningKpsp): RedirectResponse
    {
        $this->pastikanPosyanduKader($skriningKpsp);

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
        $this->pastikanPosyanduKader($skriningKpsp);

        $balitaNama = $skriningKpsp->balita?->nama ?? 'balita';
        $skriningKpsp->delete();

        return redirect()
            ->route('kader.skrining-kpsp.index')
            ->with('sukses', "Data skrining KPSP {$balitaNama} berhasil dihapus.");
    }

    /**
     * Profil kader milik user yang login; akun kader tanpa profil kader ditolak.
     */
    protected function kaderLogin(): Kader
    {
        $kader = auth()->user()->kader;

        abort_if($kader === null, 403, 'Akun Anda belum terdaftar sebagai kader posyandu.');

        return $kader;
    }

    /**
     * Balita aktif di posyandu kader yang login.
     *
     * @return Collection<int, Balita>
     */
    protected function balitaPosyandu(): Collection
    {
        return Balita::query()
            ->where('posyandu_id', $this->kaderLogin()->posyandu_id)
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama']);
    }

    /**
     * Tolak akses ke skrining balita dari posyandu lain.
     */
    protected function pastikanPosyanduKader(SkriningKpsp $skrining): void
    {
        abort_unless(
            (int) $skrining->balita?->posyandu_id === (int) $this->kaderLogin()->posyandu_id,
            403,
            'Data skrining ini bukan milik posyandu Anda.'
        );
    }
}
