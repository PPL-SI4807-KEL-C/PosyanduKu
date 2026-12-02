<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRsvpRequest;
use App\Http\Requests\UpdateRsvpRequest;
use App\Models\Balita;
use App\Models\JadwalPosyandu;
use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\Rsvp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PBI-14 Kelola RSVP Kehadiran (PSKC-14) untuk Peran Orang Tua.
 * Mengelola konfirmasi kehadiran balita pada jadwal kegiatan posyandu.
 */
class RsvpController extends Controller
{
    /**
     * Tampilan daftar riwayat RSVP orang tua.
     */
    public function index(Request $request): View
    {
        $orangTua = $this->getOrangTua();
        $posyandu = $orangTua?->posyandu;

        // Orang tua tanpa profil tidak melihat RSVP siapa pun.
        $riwayatRsvp = Rsvp::query()
            ->untukOrangTua($orangTua?->id ?? 0)
            ->with(['jadwal.posyandu', 'balita'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orang_tua.rsvp.index', [
            'riwayatRsvp' => $riwayatRsvp,
            'daftarRsvp' => $riwayatRsvp,
            'orangTua' => $orangTua,
            'posyandu' => $posyandu,
        ]);
    }

    /**
     * Form konfirmasi kehadiran baru.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $orangTua = $this->getOrangTua();

        if (! $orangTua) {
            return redirect()
                ->route('orang-tua.rsvp.index')
                ->with('gagal', 'Data profil orang tua Anda belum terdaftar.');
        }

        // Ambil jadwal mendatang (maksimal H-1) untuk posyandu orang tua
        $jadwalTersedia = JadwalPosyandu::query()
            ->where('posyandu_id', $orangTua->posyandu_id)
            ->where('status', JadwalPosyandu::STATUS_DIJADWALKAN)
            ->whereDate('tanggal', '>', today()) // strictly > today (H-1+)
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->get();

        // Ambil balita milik orang tua
        $daftarBalita = Balita::where('orang_tua_id', $orangTua->id)
            ->where('status', Balita::STATUS_AKTIF)
            ->get();

        $selectedJadwalId = $request->integer('jadwal_id', 0);

        return view('orang_tua.rsvp.create', [
            'orangTua' => $orangTua,
            'jadwalTersedia' => $jadwalTersedia,
            'jadwalList' => $jadwalTersedia,
            'daftarBalita' => $daftarBalita,
            'balitaList' => $daftarBalita,
            'selectedJadwalId' => $selectedJadwalId,
            'jadwalDipilih' => $jadwalTersedia->firstWhere('id', $selectedJadwalId),
        ]);
    }

    /**
     * Simpan konfirmasi RSVP baru.
     */
    public function store(StoreRsvpRequest $request): RedirectResponse
    {
        $orangTua = $this->getOrangTua();

        abort_if($orangTua === null, 403, 'Data profil orang tua Anda belum terdaftar.');

        $rsvp = Rsvp::create([
            ...$request->validated(),
            'orang_tua_id' => $orangTua->id,
        ]);

        $namaBalita = $rsvp->balita?->nama ?? 'Balita';

        return redirect()
            ->route('orang-tua.rsvp.index')
            ->with('sukses', "RSVP kehadiran untuk {$namaBalita} berhasil disimpan.");
    }

    /**
     * Form ubah konfirmasi kehadiran (maksimal H-1).
     */
    public function edit(Rsvp $rsvp): View|RedirectResponse
    {
        $this->pastikanMilikSendiri($rsvp);

        if (! $rsvp->isBisaDiubahAtauDibatalkan()) {
            return redirect()
                ->route('orang-tua.rsvp.index')
                ->with('gagal', 'Konfirmasi kehadiran (RSVP) hanya dapat diubah paling lambat H-1 sebelum tanggal kegiatan.');
        }

        return view('orang_tua.rsvp.edit', [
            'rsvp' => $rsvp->load(['jadwal', 'balita']),
        ]);
    }

    /**
     * Perbarui konfirmasi kehadiran.
     */
    public function update(UpdateRsvpRequest $request, Rsvp $rsvp): RedirectResponse
    {
        $this->pastikanMilikSendiri($rsvp);

        if (! $rsvp->isBisaDiubahAtauDibatalkan()) {
            return redirect()
                ->route('orang-tua.rsvp.index')
                ->with('gagal', 'Konfirmasi kehadiran (RSVP) hanya dapat diubah paling lambat H-1 sebelum tanggal kegiatan.');
        }

        $rsvp->update($request->validated());

        $namaBalita = $rsvp->balita?->nama ?? 'Balita';

        return redirect()
            ->route('orang-tua.rsvp.index')
            ->with('sukses', "RSVP kehadiran untuk {$namaBalita} berhasil diperbarui.");
    }

    /**
     * Batalkan RSVP kehadiran (maksimal H-1).
     */
    public function destroy(Rsvp $rsvp): RedirectResponse
    {
        $this->pastikanMilikSendiri($rsvp);

        if (! $rsvp->isBisaDiubahAtauDibatalkan()) {
            return redirect()
                ->route('orang-tua.rsvp.index')
                ->with('gagal', 'Konfirmasi kehadiran (RSVP) hanya dapat dibatalkan paling lambat H-1 sebelum tanggal kegiatan.');
        }

        $namaBalita = $rsvp->balita?->nama ?? 'Balita';
        $rsvp->delete();

        return redirect()
            ->route('orang-tua.rsvp.index')
            ->with('sukses', "RSVP kehadiran untuk {$namaBalita} berhasil dibatalkan.");
    }

    /**
     * Ambil data OrangTua milik user yang login, atau null jika profil belum ada.
     */
    protected function getOrangTua(): ?OrangTua
    {
        return OrangTua::where('user_id', auth()->id())->first();
    }

    /**
     * Tolak akses ke RSVP milik orang tua lain.
     */
    protected function pastikanMilikSendiri(Rsvp $rsvp): void
    {
        abort_unless(
            (int) $rsvp->orang_tua_id === (int) $this->getOrangTua()?->id,
            403,
            'RSVP ini bukan milik Anda.'
        );
    }
}
