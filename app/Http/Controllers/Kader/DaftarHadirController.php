<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDaftarHadirRequest;
use App\Http\Requests\UpdateDaftarHadirRequest;
use App\Models\Balita;
use App\Models\DaftarHadir;
use App\Models\JadwalPosyandu;
use App\Models\Kader;
use App\Models\Posyandu;
use App\Models\Rsvp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * PBI-15 Kelola Daftar Hadir Kegiatan (PSKC-15) untuk Peran Kader.
 * Mengelola pencatatan kehadiran balita per jadwal posyandu.
 */
class DaftarHadirController extends Controller
{
    /**
     * Halaman daftar jadwal posyandu beserta ringkasan kehadiran balita.
     */
    public function index(Request $request): View
    {
        $kader = $this->getKader();
        $posyanduId = (int) ($kader?->posyandu_id ?? 0);
        $posyandu = Posyandu::find($posyanduId);

        $statusAktif = $request->string('status')->trim()->toString();
        $cari = $request->string('cari')->trim()->toString();

        $totalBalitaPosyandu = Balita::where('posyandu_id', $posyanduId)
            ->where('status', Balita::STATUS_AKTIF)
            ->count();

        $jadwalList = JadwalPosyandu::query()
            ->untukPosyandu($posyanduId)
            ->withCount([
                'daftarHadir as jumlah_hadir' => fn ($q) => $q->hadir(),
                'daftarHadir as jumlah_tidak_hadir' => fn ($q) => $q->tidakHadir(),
                'rsvp as jumlah_rsvp_hadir' => fn ($q) => $q->hadir(),
            ])
            ->when($statusAktif !== '', fn ($q) => $q->where('status', $statusAktif))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('kegiatan', 'like', "%{$cari}%")
                        ->orWhere('lokasi', 'like', "%{$cari}%");
                });
            })
            ->orderByDesc('tanggal')
            ->orderBy('jam')
            ->paginate(10)
            ->withQueryString();

        $jadwalList->getCollection()->transform(function ($item) use ($totalBalitaPosyandu) {
            $totalTercatat = $item->jumlah_hadir + $item->jumlah_tidak_hadir;
            $item->jumlah_belum_dicatat = max(0, $totalBalitaPosyandu - $totalTercatat);

            return $item;
        });

        return view('kader.daftar_hadir.index', [
            'jadwalList' => $jadwalList,
            'posyandu' => $posyandu,
            'totalBalitaPosyandu' => $totalBalitaPosyandu,
            'statusAktif' => $statusAktif,
            'cari' => $cari,
        ]);
    }

    /**
     * Form pencatatan daftar hadir (mendukung batch presensi per jadwal).
     */
    public function create(Request $request): View|RedirectResponse
    {
        $kader = $this->getKader();

        if (! $kader) {
            return redirect()
                ->route('kader.daftar-hadir.index')
                ->with('gagal', 'Data profil kader tidak ditemukan.');
        }

        $jadwalList = JadwalPosyandu::query()
            ->untukPosyandu((int) $kader->posyandu_id)
            ->where('status', JadwalPosyandu::STATUS_DIJADWALKAN)
            ->orderByDesc('tanggal')
            ->orderBy('jam')
            ->get();

        $selectedJadwalId = $request->integer('jadwal_id', 0);
        if ($selectedJadwalId === 0 && $jadwalList->isNotEmpty()) {
            $selectedJadwalId = (int) $jadwalList->first()->id;
        }

        $jadwalDipilih = $jadwalList->firstWhere('id', $selectedJadwalId);

        $daftarBalita = collect();
        $rsvpByBalita = collect();
        $hadirByBalita = collect();

        if ($jadwalDipilih) {
            $daftarBalita = Balita::query()
                ->with('orangTua.user')
                ->where('posyandu_id', $kader->posyandu_id)
                ->where('status', Balita::STATUS_AKTIF)
                ->orderBy('nama')
                ->get();

            $rsvpByBalita = Rsvp::query()
                ->untukJadwal($jadwalDipilih->id)
                ->get()
                ->keyBy('balita_id');

            $hadirByBalita = DaftarHadir::query()
                ->untukJadwal($jadwalDipilih->id)
                ->get()
                ->keyBy('balita_id');
        }

        return view('kader.daftar_hadir.create', [
            'kader' => $kader,
            'jadwalList' => $jadwalList,
            'jadwalDipilih' => $jadwalDipilih,
            'selectedJadwalId' => $selectedJadwalId,
            'daftarBalita' => $daftarBalita,
            'rsvpByBalita' => $rsvpByBalita,
            'hadirByBalita' => $hadirByBalita,
        ]);
    }

    /**
     * Simpan catatan daftar hadir (satuan maupun batch presensi).
     */
    public function store(StoreDaftarHadirRequest $request): RedirectResponse
    {
        $kader = $this->getKader();

        if (! $kader) {
            return redirect()
                ->route('kader.daftar-hadir.index')
                ->with('gagal', 'Data profil kader tidak ditemukan.');
        }

        $jadwalId = $request->integer('jadwal_id');

        $jumlahTersimpan = DB::transaction(function () use ($request, $kader, $jadwalId): int {
            if ($request->has('presensi')) {
                $presensi = collect($request->input('presensi', []))
                    ->filter(fn ($status) => $status !== null && $status !== '');

                $count = 0;
                foreach ($presensi as $balitaId => $status) {
                    DaftarHadir::create([
                        'jadwal_id' => $jadwalId,
                        'balita_id' => (int) $balitaId,
                        'kader_id' => $kader->id,
                        'hadir' => (bool) ((int) $status),
                    ]);
                    $count++;
                }

                return $count;
            }

            DaftarHadir::create([
                'jadwal_id' => $jadwalId,
                'balita_id' => $request->integer('balita_id'),
                'kader_id' => $kader->id,
                'hadir' => $request->boolean('hadir'),
            ]);

            return 1;
        });

        return redirect()
            ->route('kader.daftar-hadir.show', $jadwalId)
            ->with('sukses', "Berhasil mencatat daftar hadir untuk {$jumlahTersimpan} balita.");
    }

    /**
     * Detail rekap dan daftar hadir balita pada jadwal posyandu tertentu.
     */
    public function show(JadwalPosyandu $jadwal): View
    {
        $kader = $this->getKader();

        abort_unless(
            $kader && (int) $jadwal->posyandu_id === (int) $kader->posyandu_id,
            403,
            'Jadwal ini bukan milik posyandu Anda.'
        );

        $jadwal->load([
            'posyandu',
            'daftarHadir.balita.orangTua.user',
            'daftarHadir.kader.user',
        ]);

        $rsvpByBalita = Rsvp::query()
            ->untukJadwal($jadwal->id)
            ->get()
            ->keyBy('balita_id');

        $semuaDaftarHadir = $jadwal->daftarHadir->sortBy(fn ($item) => $item->balita?->nama ?? '');
        $daftarHadir = $semuaDaftarHadir->where('hadir', true);
        $daftarTidakHadir = $semuaDaftarHadir->where('hadir', false);

        $balitaTercatatIds = $semuaDaftarHadir->pluck('balita_id');

        $daftarBelumDicatat = Balita::query()
            ->with('orangTua.user')
            ->where('posyandu_id', $jadwal->posyandu_id)
            ->where('status', Balita::STATUS_AKTIF)
            ->whereNotIn('id', $balitaTercatatIds)
            ->orderBy('nama')
            ->get();

        $totalBalita = $semuaDaftarHadir->count() + $daftarBelumDicatat->count();

        return view('kader.daftar_hadir.show', [
            'jadwal' => $jadwal,
            'semuaDaftarHadir' => $semuaDaftarHadir,
            'daftarHadir' => $daftarHadir,
            'daftarTidakHadir' => $daftarTidakHadir,
            'daftarBelumDicatat' => $daftarBelumDicatat,
            'rsvpByBalita' => $rsvpByBalita,
            'totalBalita' => $totalBalita,
        ]);
    }

    /**
     * Form ubah status kehadiran balita.
     */
    public function edit(DaftarHadir $daftarHadir): View
    {
        $kader = $this->getKader();
        $daftarHadir->load(['jadwal.posyandu', 'balita.orangTua.user']);

        abort_unless(
            $kader && (int) $daftarHadir->jadwal?->posyandu_id === (int) $kader->posyandu_id,
            403,
            'Anda tidak memiliki akses ke catatan kehadiran ini.'
        );

        $rsvp = Rsvp::query()
            ->where('jadwal_id', $daftarHadir->jadwal_id)
            ->where('balita_id', $daftarHadir->balita_id)
            ->first();

        return view('kader.daftar_hadir.edit', [
            'daftarHadir' => $daftarHadir,
            'rsvp' => $rsvp,
        ]);
    }

    /**
     * Simpan perubahan status kehadiran balita.
     */
    public function update(UpdateDaftarHadirRequest $request, DaftarHadir $daftarHadir): RedirectResponse
    {
        $kader = $this->getKader();

        $daftarHadir->update([
            'hadir' => $request->boolean('hadir'),
            'kader_id' => $kader?->id ?? $daftarHadir->kader_id,
        ]);

        return redirect()
            ->route('kader.daftar-hadir.show', $daftarHadir->jadwal_id)
            ->with('sukses', 'Status kehadiran balita berhasil diperbarui.');
    }

    /**
     * Hapus catatan daftar hadir balita.
     */
    public function destroy(DaftarHadir $daftarHadir): RedirectResponse
    {
        $kader = $this->getKader();
        $daftarHadir->loadMissing('jadwal');

        abort_unless(
            $kader && (int) $daftarHadir->jadwal?->posyandu_id === (int) $kader->posyandu_id,
            403,
            'Anda tidak memiliki akses untuk menghapus catatan kehadiran ini.'
        );

        $jadwalId = $daftarHadir->jadwal_id;
        $daftarHadir->delete();

        return redirect()
            ->route('kader.daftar-hadir.show', $jadwalId)
            ->with('sukses', 'Catatan daftar hadir balita berhasil dihapus.');
    }

    private function getKader(): ?Kader
    {
        return Kader::where('user_id', auth()->id())->first();
    }
}
