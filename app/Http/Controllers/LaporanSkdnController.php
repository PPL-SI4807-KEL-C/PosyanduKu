<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaporanSkdnRequest;
use App\Models\LaporanSkdn;
use App\Models\Posyandu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanSkdnController extends Controller
{
    /**
     * Daftar laporan SKDN.
     * Kader: hanya melihat laporan posyandunya.
     * Admin: melihat semua laporan.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = LaporanSkdn::with(['posyandu', 'kader.user'])
            ->orderByDesc('tahun')
            ->orderByDesc('bulan');

        if ($user->isKader()) {
            $kader = $user->kader;
            $query->where('posyandu_id', $kader->posyandu_id);
        }

        // Filter status (opsional)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $laporanList = $query->paginate(10)->withQueryString();

        return view('skdn.index', compact('laporanList', 'user'));
    }

    /**
     * Form tambah laporan (kader only).
     */
    public function create(Request $request): View
    {
        $user = $request->user();
        $kader = $user->kader;

        return view('skdn.create', [
            'posyandu'  => $kader->posyandu,
            'namaBulan' => LaporanSkdn::NAMA_BULAN,
        ]);
    }

    /**
     * Simpan laporan baru (kader only).
     */
    public function store(LaporanSkdnRequest $request): RedirectResponse
    {
        $user  = $request->user();
        $kader = $user->kader;

        // Cek apakah laporan untuk bulan & tahun tersebut sudah ada
        $exists = LaporanSkdn::where('posyandu_id', $kader->posyandu_id)
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'bulan' => 'Laporan SKDN untuk periode ini sudah ada.',
            ]);
        }

        LaporanSkdn::create([
            'posyandu_id' => $kader->posyandu_id,
            'kader_id'    => $kader->id,
            'bulan'       => $request->bulan,
            'tahun'       => $request->tahun,
            's'           => $request->s,
            'k'           => $request->k,
            'd'           => $request->d,
            'n'           => $request->n,
            'status'      => 'draft',
        ]);

        return redirect()->route('skdn.index')
            ->with('success', 'Laporan SKDN berhasil dibuat.');
    }

    /**
     * Detail laporan.
     */
    public function show(Request $request, LaporanSkdn $laporan_skdn): View
    {
        $this->authorizeAccess($request->user(), $laporan_skdn);

        $laporan_skdn->load(['posyandu', 'kader.user', 'verifikator']);

        return view('skdn.show', ['laporan' => $laporan_skdn]);
    }

    /**
     * Form edit laporan (kader only, status draft/dikembalikan).
     */
    public function edit(Request $request, LaporanSkdn $laporan_skdn): View|RedirectResponse
    {
        $this->authorizeAccess($request->user(), $laporan_skdn);

        if (! $laporan_skdn->bisaDiedit()) {
            return redirect()->route('skdn.show', $laporan_skdn)
                ->with('error', 'Laporan tidak dapat diedit karena sudah dikirim/diverifikasi.');
        }

        return view('skdn.edit', [
            'laporan'   => $laporan_skdn,
            'namaBulan' => LaporanSkdn::NAMA_BULAN,
        ]);
    }

    /**
     * Simpan perubahan laporan (kader only, status draft/dikembalikan).
     */
    public function update(LaporanSkdnRequest $request, LaporanSkdn $laporan_skdn): RedirectResponse
    {
        $this->authorizeAccess($request->user(), $laporan_skdn);

        if (! $laporan_skdn->bisaDiedit()) {
            return redirect()->route('skdn.show', $laporan_skdn)
                ->with('error', 'Laporan tidak dapat diedit.');
        }

        // Cek duplikat jika bulan/tahun berubah
        $exists = LaporanSkdn::where('posyandu_id', $laporan_skdn->posyandu_id)
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->where('id', '!=', $laporan_skdn->id)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'bulan' => 'Laporan SKDN untuk periode ini sudah ada.',
            ]);
        }

        $laporan_skdn->update([
            'bulan'  => $request->bulan,
            'tahun'  => $request->tahun,
            's'      => $request->s,
            'k'      => $request->k,
            'd'      => $request->d,
            'n'      => $request->n,
            'status' => 'draft', // Reset ke draft setelah diedit
        ]);

        return redirect()->route('skdn.show', $laporan_skdn)
            ->with('success', 'Laporan SKDN berhasil diperbarui.');
    }

    /**
     * Hapus laporan (kader only, status draft).
     */
    public function destroy(Request $request, LaporanSkdn $laporan_skdn): RedirectResponse
    {
        $this->authorizeAccess($request->user(), $laporan_skdn);

        if (! $laporan_skdn->isDraft()) {
            return redirect()->route('skdn.index')
                ->with('error', 'Hanya laporan berstatus draft yang dapat dihapus.');
        }

        $laporan_skdn->delete();

        return redirect()->route('skdn.index')
            ->with('success', 'Laporan SKDN berhasil dihapus.');
    }

    // ─── Aksi status ─────────────────────────────────────────────

    /**
     * Kader mengirim laporan ke admin.
     */
    public function kirim(Request $request, LaporanSkdn $laporan_skdn): RedirectResponse
    {
        $this->authorizeAccess($request->user(), $laporan_skdn);

        if (! $laporan_skdn->bisaDikirim()) {
            return redirect()->route('skdn.show', $laporan_skdn)
                ->with('error', 'Laporan tidak dapat dikirim.');
        }

        $laporan_skdn->update(['status' => 'dikirim']);

        return redirect()->route('skdn.show', $laporan_skdn)
            ->with('success', 'Laporan SKDN berhasil dikirim untuk diverifikasi.');
    }

    /**
     * Admin memverifikasi laporan.
     */
    public function verifikasi(Request $request, LaporanSkdn $laporan_skdn): RedirectResponse
    {
        if (! $laporan_skdn->bisaDiverifikasi()) {
            return redirect()->route('skdn.show', $laporan_skdn)
                ->with('error', 'Laporan tidak dapat diverifikasi.');
        }

        $laporan_skdn->update([
            'status'            => 'diverifikasi',
            'diverifikasi_oleh' => $request->user()->id,
            'catatan_admin'     => $request->catatan_admin,
        ]);

        return redirect()->route('skdn.show', $laporan_skdn)
            ->with('success', 'Laporan SKDN berhasil diverifikasi.');
    }

    /**
     * Admin mengembalikan laporan ke kader.
     */
    public function kembalikan(Request $request, LaporanSkdn $laporan_skdn): RedirectResponse
    {
        $request->validate([
            'catatan_admin' => ['required', 'string', 'max:1000'],
        ], [
            'catatan_admin.required' => 'Catatan wajib diisi saat mengembalikan laporan.',
        ]);

        if (! $laporan_skdn->bisaDiverifikasi()) {
            return redirect()->route('skdn.show', $laporan_skdn)
                ->with('error', 'Laporan tidak dapat dikembalikan.');
        }

        $laporan_skdn->update([
            'status'            => 'dikembalikan',
            'diverifikasi_oleh' => $request->user()->id,
            'catatan_admin'     => $request->catatan_admin,
        ]);

        return redirect()->route('skdn.show', $laporan_skdn)
            ->with('success', 'Laporan SKDN dikembalikan ke kader.');
    }

    // ─── Helper ──────────────────────────────────────────────────

    /**
     * Pastikan kader hanya bisa mengakses laporan posyandunya.
     */
    private function authorizeAccess($user, LaporanSkdn $laporan): void
    {
        if ($user->isKader()) {
            $kader = $user->kader;
            if (! $kader || $laporan->posyandu_id !== $kader->posyandu_id) {
                abort(403, 'Anda tidak memiliki akses ke laporan ini.');
            }
        }
    }
}

