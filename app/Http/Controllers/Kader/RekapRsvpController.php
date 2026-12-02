<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\JadwalPosyandu;
use App\Models\Kader;
use App\Models\Posyandu;
use App\Models\Rsvp;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PBI-14 Kelola RSVP Kehadiran (PSKC-14) untuk Peran Kader.
 * Menampilkan rekap dan rincian konfirmasi kehadiran balita per jadwal posyandu.
 */
class RekapRsvpController extends Controller
{
    /**
     * Halaman index daftar rekap RSVP jadwal posyandu milik kader.
     */
    public function index(Request $request): View
    {
        $posyanduId = $this->getPosyanduKaderId();
        $posyandu = Posyandu::find($posyanduId);

        $statusAktif = $request->string('status')->trim()->toString();
        $cari = $request->string('cari')->trim()->toString();

        $totalBalitaPosyandu = Balita::where('posyandu_id', $posyanduId)
            ->where('status', Balita::STATUS_AKTIF)
            ->count();

        $query = JadwalPosyandu::query()
            ->untukPosyandu($posyanduId)
            ->withCount([
                'rsvp as jumlah_hadir' => fn ($q) => $q->hadir(),
                'rsvp as jumlah_tidak_hadir' => fn ($q) => $q->tidakHadir(),
            ])
            ->when($statusAktif !== '', fn ($q) => $q->where('status', $statusAktif))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('kegiatan', 'like', "%{$cari}%")
                        ->orWhere('lokasi', 'like', "%{$cari}%");
                });
            })
            ->orderByDesc('tanggal')
            ->orderBy('jam');

        $jadwalList = $query->paginate(10)->withQueryString();

        $jadwalList->getCollection()->transform(function ($item) use ($totalBalitaPosyandu) {
            $totalRsvp = $item->jumlah_hadir + $item->jumlah_tidak_hadir;
            $item->jumlah_belum_konfirmasi = max(0, $totalBalitaPosyandu - $totalRsvp);

            return $item;
        });

        return view('kader.rsvp.index', [
            'jadwalList' => $jadwalList,
            'daftarJadwal' => $jadwalList,
            'posyandu' => $posyandu,
            'totalBalitaPosyandu' => $totalBalitaPosyandu,
            'statusAktif' => $statusAktif,
            'cari' => $cari,
        ]);
    }

    /**
     * Detail rincian daftar kehadiran balita pada jadwal posyandu tertentu.
     */
    public function show(JadwalPosyandu $jadwal): View
    {
        abort_unless(
            (int) $jadwal->posyandu_id === $this->getPosyanduKaderId(),
            403,
            'Jadwal ini bukan milik posyandu Anda.'
        );

        $jadwal->load(['posyandu', 'rsvp.balita', 'rsvp.orangTua.user']);

        $daftarHadir = $jadwal->rsvp->where('status', Rsvp::STATUS_HADIR);
        $daftarTidakHadir = $jadwal->rsvp->where('status', Rsvp::STATUS_TIDAK_HADIR);

        // Ambil ID balita yang sudah mengisi RSVP
        $balitaRsvpIds = $jadwal->rsvp->pluck('balita_id');

        // Balita aktif di posyandu ini yang belum memberikan konfirmasi
        $daftarBelumKonfirmasi = Balita::query()
            ->where('posyandu_id', $jadwal->posyandu_id)
            ->where('status', Balita::STATUS_AKTIF)
            ->whereNotIn('id', $balitaRsvpIds)
            ->with(['orangTua.user'])
            ->get();

        $totalBalita = Balita::where('posyandu_id', $jadwal->posyandu_id)
            ->where('status', Balita::STATUS_AKTIF)
            ->count();

        return view('kader.rsvp.show', [
            'jadwal' => $jadwal,
            'daftarHadir' => $daftarHadir,
            'daftarTidakHadir' => $daftarTidakHadir,
            'daftarBelumKonfirmasi' => $daftarBelumKonfirmasi,
            'totalBalita' => $totalBalita,
            'balitaHadir' => $daftarHadir,
            'balitaTidakHadir' => $daftarTidakHadir,
            'balitaBelumRsvp' => $daftarBelumKonfirmasi,
        ]);
    }

    /**
     * Ambil posyandu_id milik kader yang sedang login; akun kader tanpa profil kader ditolak.
     */
    protected function getPosyanduKaderId(): int
    {
        $kader = Kader::where('user_id', auth()->id())->first();

        abort_if($kader === null, 403, 'Akun Anda belum terdaftar sebagai kader posyandu.');

        return (int) $kader->posyandu_id;
    }
}
