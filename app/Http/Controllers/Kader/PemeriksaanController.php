<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePemeriksaanRequest;
use App\Http\Requests\UpdatePemeriksaanRequest;
use App\Models\Balita;
use App\Models\Kader;
use App\Models\Pemeriksaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * PBI-08 Kelola Pemeriksaan Bulanan (PSKC-8).
 *
 * Akses:
 *   - kader: CRUD (input pemeriksaan, koreksi dengan alasan, hapus dengan alasan / soft delete)
 *   - orang_tua: baca riwayat pemeriksaan anak sendiri beserta grafik (dengan catatan bukan diagnosis medis)
 *
 * Status gizi BB/U, TB/U, dan BB/TB dihitung otomatis dari standar antropometri (PBI-07).
 * TB/U di bawah −2 SD ditandai berisiko stunting.
 *
 * TODO: Pasang middleware auth + role setelah autentikasi (FR-08) selesai.
 */
class PemeriksaanController extends Controller
{
    /**
     * Riwayat pemeriksaan untuk kader, dapat difilter per balita.
     */
    public function index(Request $request): View
    {
        $balitaId = $request->integer('balita_id') ?: null;

        $query = Pemeriksaan::query()
            ->with(['balita', 'kader.user'])
            ->orderByDesc('tanggal');

        if ($balitaId !== null) {
            $query->untukBalita($balitaId);
        }

        $pemeriksaan = $query->paginate(10)->withQueryString();

        $balitaList = Balita::query()
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return view('kader.pemeriksaan.index', [
            'pemeriksaan' => $pemeriksaan,
            'balitaList' => $balitaList,
            'balitaAktif' => $balitaId,
        ]);
    }

    /**
     * Riwayat pemeriksaan dan grafik untuk orang tua (hanya anak sendiri).
     */
    public function indexOrangTua(Request $request): View
    {
        $orangTuaId = $this->getOrangTuaId();

        $anakList = Balita::query()
            ->when($orangTuaId, fn ($q) => $q->where('orang_tua_id', $orangTuaId))
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        $balitaId = $request->integer('balita_id') ?: ($anakList->first()?->id);
        $balitaTerpilih = $anakList->firstWhere('id', $balitaId);

        $query = Pemeriksaan::query()
            ->with(['balita', 'kader.user'])
            ->orderByDesc('tanggal');

        if ($balitaId) {
            $query->untukBalita($balitaId);
        } else {
            $query->whereIn('balita_id', $anakList->pluck('id'));
        }

        $pemeriksaan = $query->paginate(10)->withQueryString();

        $riwayatGrafik = [];
        if ($balitaId) {
            $riwayatGrafik = Pemeriksaan::query()
                ->untukBalita($balitaId)
                ->orderBy('tanggal')
                ->get(['tanggal', 'umur_bulan', 'berat', 'tinggi']);
        }

        return view('orang_tua.pemeriksaan.index', [
            'anakList' => $anakList,
            'balitaTerpilih' => $balitaTerpilih,
            'pemeriksaan' => $pemeriksaan,
            'riwayatGrafik' => $riwayatGrafik,
        ]);
    }

    /**
     * Detail satu pemeriksaan beserta grafik riwayat pertumbuhan balita.
     */
    public function show(Pemeriksaan $pemeriksaan): View
    {
        $riwayatGrafik = Pemeriksaan::query()
            ->untukBalita($pemeriksaan->balita_id)
            ->orderBy('tanggal')
            ->get(['tanggal', 'umur_bulan', 'berat', 'tinggi']);

        return view('kader.pemeriksaan.show', [
            'pemeriksaan' => $pemeriksaan->load(['balita', 'kader.user']),
            'riwayatGrafik' => $riwayatGrafik,
        ]);
    }

    public function create(): View
    {
        $balitaList = Balita::query()
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama', 'tgl_lahir', 'jenis_kelamin']);

        return view('kader.pemeriksaan.create', [
            'balitaList' => $balitaList,
        ]);
    }

    public function store(StorePemeriksaanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $balita = Balita::findOrFail($validated['balita_id']);
        $umurBulan = Pemeriksaan::hitungUmurBulan(
            new \DateTime($balita->tgl_lahir),
            new \DateTime($validated['tanggal'])
        );

        $statusGizi = Pemeriksaan::hitungStatusGizi(
            $balita->jenis_kelamin,
            $umurBulan,
            (float) $validated['berat'],
            (float) $validated['tinggi'],
        );

        $kader = Kader::first();

        $pemeriksaan = Pemeriksaan::create([
            ...$validated,
            'kader_id' => $kader?->id ?? 1,
            'umur_bulan' => $umurBulan,
            ...$statusGizi,
        ]);

        $pesan = "Pemeriksaan {$balita->nama} berhasil dicatat.";
        if ($pemeriksaan->berisiko_stunting) {
            $pesan .= ' ⚠️ Balita berisiko stunting (TB/U di bawah −2 SD).';
        }

        return redirect()
            ->route('kader.pemeriksaan.index')
            ->with('sukses', $pesan);
    }

    public function edit(Pemeriksaan $pemeriksaan): View
    {
        $balitaList = Balita::query()
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama', 'tgl_lahir', 'jenis_kelamin']);

        return view('kader.pemeriksaan.edit', [
            'pemeriksaan' => $pemeriksaan->load('balita'),
            'balitaList' => $balitaList,
        ]);
    }

    public function update(UpdatePemeriksaanRequest $request, Pemeriksaan $pemeriksaan): RedirectResponse
    {
        $validated = $request->validated();

        $balita = $pemeriksaan->balita;
        $umurBulan = Pemeriksaan::hitungUmurBulan(
            new \DateTime($balita->tgl_lahir),
            new \DateTime($validated['tanggal'])
        );

        $statusGizi = Pemeriksaan::hitungStatusGizi(
            $balita->jenis_kelamin,
            $umurBulan,
            (float) $validated['berat'],
            (float) $validated['tinggi'],
        );

        $pemeriksaan->update([
            ...$validated,
            'umur_bulan' => $umurBulan,
            ...$statusGizi,
        ]);

        return redirect()
            ->route('kader.pemeriksaan.index')
            ->with('sukses', "Data pemeriksaan {$balita->nama} berhasil diperbarui. Status gizi dihitung ulang.");
    }

    public function destroy(Request $request, Pemeriksaan $pemeriksaan): RedirectResponse
    {
        $request->validate([
            'alasan_hapus' => ['required', 'string', 'max:255'],
        ], [
            'alasan_hapus.required' => 'Alasan hapus wajib diisi.',
        ]);

        $balitaNama = $pemeriksaan->balita?->nama ?? 'balita';

        $pemeriksaan->update(['alasan_hapus' => $request->input('alasan_hapus')]);
        $pemeriksaan->delete();

        return redirect()
            ->route('kader.pemeriksaan.index')
            ->with('sukses', "Data pemeriksaan {$balitaNama} berhasil dihapus.");
    }

    protected function getOrangTuaId(): ?int
    {
        if (auth()->check()) {
            $user = auth()->user();
            $orangTuaId = DB::table('orang_tua')->where('user_id', $user->id)->value('id');
            if ($orangTuaId) {
                return (int) $orangTuaId;
            }
        }

        $orangTuaId = DB::table('orang_tua')->value('id');

        return $orangTuaId ? (int) $orangTuaId : null;
    }
}
