<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaporanSkdnRequest;
use App\Models\Kader;
use App\Models\LaporanSkdn;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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
            $query->where('posyandu_id', $this->kaderLogin($user)->posyandu_id);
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
        $kader = $this->kaderLogin($request->user());

        return view('skdn.create', [
            'posyandu' => $kader->posyandu,
            'namaBulan' => LaporanSkdn::NAMA_BULAN,
        ]);
    }

    /**
     * Simpan laporan baru (kader only).
     */
    public function store(LaporanSkdnRequest $request): RedirectResponse
    {
        $kader = $this->kaderLogin($request->user());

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
            'kader_id' => $kader->id,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            's' => $request->s,
            'k' => $request->k,
            'd' => $request->d,
            'n' => $request->n,
            'status' => 'draft',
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
        $this->kaderLogin($request->user());
        $this->authorizeAccess($request->user(), $laporan_skdn);

        if (! $laporan_skdn->bisaDiedit()) {
            return redirect()->route('skdn.show', $laporan_skdn)
                ->with('error', 'Laporan tidak dapat diedit karena sudah dikirim/diverifikasi.');
        }

        return view('skdn.edit', [
            'laporan' => $laporan_skdn,
            'namaBulan' => LaporanSkdn::NAMA_BULAN,
        ]);
    }

    /**
     * Simpan perubahan laporan (kader only, status draft/dikembalikan).
     */
    public function update(LaporanSkdnRequest $request, LaporanSkdn $laporan_skdn): RedirectResponse
    {
        $this->kaderLogin($request->user());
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
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            's' => $request->s,
            'k' => $request->k,
            'd' => $request->d,
            'n' => $request->n,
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
        $this->kaderLogin($request->user());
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
        $this->kaderLogin($request->user());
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
        abort_unless($request->user()->isAdmin(), 403, 'Hanya admin yang dapat memverifikasi laporan.');

        if (! $laporan_skdn->bisaDiverifikasi()) {
            return redirect()->route('skdn.show', $laporan_skdn)
                ->with('error', 'Laporan tidak dapat diverifikasi.');
        }

        $laporan_skdn->update([
            'status' => 'diverifikasi',
            'diverifikasi_oleh' => $request->user()->id,
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()->route('skdn.show', $laporan_skdn)
            ->with('success', 'Laporan SKDN berhasil diverifikasi.');
    }

    /**
     * Admin mengembalikan laporan ke kader.
     */
    public function kembalikan(Request $request, LaporanSkdn $laporan_skdn): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403, 'Hanya admin yang dapat mengembalikan laporan.');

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
            'status' => 'dikembalikan',
            'diverifikasi_oleh' => $request->user()->id,
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()->route('skdn.show', $laporan_skdn)
            ->with('success', 'Laporan SKDN dikembalikan ke kader.');
    }

    /**
     * Unduh laporan terverifikasi dalam format PDF.
     */
    public function unduhPdf(Request $request, LaporanSkdn $laporan_skdn): Response|RedirectResponse
    {
        $this->authorizeAccess($request->user(), $laporan_skdn);

        if (! $laporan_skdn->isDiverifikasi()) {
            return redirect()->route('skdn.show', $laporan_skdn)
                ->with('error', 'Hanya laporan yang sudah diverifikasi yang dapat diunduh dalam PDF.');
        }

        $laporan_skdn->load(['posyandu', 'kader.user', 'verifikator']);

        $namaFile = sprintf('laporan-skdn-%s-%d-%02d.pdf', str($laporan_skdn->posyandu->nama)->slug(), $laporan_skdn->tahun, $laporan_skdn->bulan);

        return Pdf::loadView('skdn.pdf', ['laporan' => $laporan_skdn])->download($namaFile);
    }

    // ─── Helper ──────────────────────────────────────────────────

    /**
     * Profil kader milik user yang login; selain kader (atau kader tanpa profil) ditolak.
     */
    private function kaderLogin(User $user): Kader
    {
        abort_unless($user->isKader() && $user->kader !== null, 403, 'Hanya kader posyandu yang dapat mengelola laporan SKDN.');

        return $user->kader;
    }

    /**
     * Pastikan kader hanya bisa mengakses laporan posyandunya.
     */
    private function authorizeAccess(User $user, LaporanSkdn $laporan): void
    {
        if ($user->isKader()) {
            $kader = $user->kader;
            if (! $kader || (int) $laporan->posyandu_id !== (int) $kader->posyandu_id) {
                abort(403, 'Anda tidak memiliki akses ke laporan ini.');
            }
        }
    }
}
