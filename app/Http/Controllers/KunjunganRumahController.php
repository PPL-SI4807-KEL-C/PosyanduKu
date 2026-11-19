<?php

namespace App\Http\Controllers;

use App\Http\Requests\KunjunganRumahRequest;
use App\Models\Balita;
use App\Models\KunjunganRumah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KunjunganRumahController extends Controller
{
    /**
     * Daftar kunjungan rumah.
     * Kader: hanya melihat data posyandunya.
     * Admin: melihat semua data.
     */
    public function index(Request $request): View
    {
        $user  = $request->user();
        $query = KunjunganRumah::with(['balita', 'kader.user'])
            ->orderByDesc('tanggal');

        if ($user->isKader()) {
            $query->where('kader_id', $user->kader->id);
        }

        // Filter tujuan
        if ($request->filled('tujuan')) {
            $query->where('tujuan', $request->tujuan);
        }

        $kunjunganList = $query->paginate(10)->withQueryString();

        return view('kunjungan.index', compact('kunjunganList', 'user'));
    }

    /**
     * Form tambah kunjungan (kader only).
     */
    public function create(Request $request): View
    {
        $user  = $request->user();
        $kader = $user->kader;

        // Balita di posyandu kader, yang aktif
        $balitaList = Balita::where('posyandu_id', $kader->posyandu_id)
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama', 'tgl_lahir']);

        return view('kunjungan.create', [
            'balitaList'   => $balitaList,
            'tujuanLabel'  => KunjunganRumah::TUJUAN_LABEL,
        ]);
    }

    /**
     * Simpan kunjungan baru (kader only).
     */
    public function store(KunjunganRumahRequest $request): RedirectResponse
    {
        $user  = $request->user();
        $kader = $user->kader;

        // Pastikan balita milik posyandu kader
        $balita = Balita::where('id', $request->balita_id)
            ->where('posyandu_id', $kader->posyandu_id)
            ->firstOrFail();

        KunjunganRumah::create([
            'balita_id' => $balita->id,
            'kader_id'  => $kader->id,
            'tanggal'   => $request->tanggal,
            'tujuan'    => $request->tujuan,
            'hasil'     => $request->hasil,
        ]);

        return redirect()->route('kunjungan.index')
            ->with('success', 'Kunjungan rumah berhasil dicatat.');
    }

    /**
     * Detail kunjungan.
     */
    public function show(Request $request, KunjunganRumah $kunjungan): View
    {
        $this->authorizeAccess($request->user(), $kunjungan);

        $kunjungan->load(['balita.orangTua.user', 'kader.user']);

        return view('kunjungan.show', compact('kunjungan'));
    }

    /**
     * Form edit kunjungan (kader only, milik sendiri).
     */
    public function edit(Request $request, KunjunganRumah $kunjungan): View
    {
        $this->authorizeKaderOwner($request->user(), $kunjungan);

        $kader = $request->user()->kader;

        $balitaList = Balita::where('posyandu_id', $kader->posyandu_id)
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama', 'tgl_lahir']);

        return view('kunjungan.edit', [
            'kunjungan'    => $kunjungan,
            'balitaList'   => $balitaList,
            'tujuanLabel'  => KunjunganRumah::TUJUAN_LABEL,
        ]);
    }

    /**
     * Simpan perubahan (kader only, milik sendiri).
     */
    public function update(KunjunganRumahRequest $request, KunjunganRumah $kunjungan): RedirectResponse
    {
        $this->authorizeKaderOwner($request->user(), $kunjungan);

        $kader = $request->user()->kader;

        // Pastikan balita milik posyandu kader
        $balita = Balita::where('id', $request->balita_id)
            ->where('posyandu_id', $kader->posyandu_id)
            ->firstOrFail();

        $kunjungan->update([
            'balita_id' => $balita->id,
            'tanggal'   => $request->tanggal,
            'tujuan'    => $request->tujuan,
            'hasil'     => $request->hasil,
        ]);

        return redirect()->route('kunjungan.show', $kunjungan)
            ->with('success', 'Kunjungan rumah berhasil diperbarui.');
    }

    /**
     * Hapus kunjungan (kader only, milik sendiri).
     */
    public function destroy(Request $request, KunjunganRumah $kunjungan): RedirectResponse
    {
        $this->authorizeKaderOwner($request->user(), $kunjungan);

        $kunjungan->delete();

        return redirect()->route('kunjungan.index')
            ->with('success', 'Kunjungan rumah berhasil dihapus.');
    }

    // ─── Helpers ─────────────────────────────────────────────────

    private function authorizeAccess($user, KunjunganRumah $kunjungan): void
    {
        if ($user->isKader()) {
            if ($kunjungan->kader_id !== $user->kader->id) {
                abort(403, 'Anda tidak memiliki akses ke data kunjungan ini.');
            }
        }
    }

    private function authorizeKaderOwner($user, KunjunganRumah $kunjungan): void
    {
        if (! $user->isKader() || $kunjungan->kader_id !== $user->kader->id) {
            abort(403, 'Hanya kader yang mencatat kunjungan ini yang dapat mengubahnya.');
        }
    }
}

