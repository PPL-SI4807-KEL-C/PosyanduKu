<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJadwalPosyanduRequest;
use App\Http\Requests\UpdateJadwalPosyanduRequest;
use App\Models\JadwalPosyandu;
use App\Models\Kader;
use App\Models\Posyandu;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * PBI-13 Kelola Jadwal Kegiatan (PSKC-13).
 *
 * Akses:
 *   - kader: CRUD (tambah, lihat, ubah/jadwalkan ulang, batalkan/hapus jadwal posyandunya)
 *   - orang_tua: melihat jadwal ringkas posyandu tempat anaknya terdaftar
 *
 * TODO: Pasang middleware auth + role setelah autentikasi (FR-08) selesai.
 */
class JadwalPosyanduController extends Controller
{
    /**
     * Daftar jadwal kegiatan posyandu kader dengan filter status dan pencarian.
     */
    public function index(Request $request): View
    {
        $posyanduId = $this->getPosyanduKaderId();
        $posyandu = Posyandu::find($posyanduId);

        $status = $request->string('status')->trim()->toString();
        $cari = $request->string('cari')->trim()->toString();

        $query = JadwalPosyandu::query()
            ->untukPosyandu($posyanduId)
            ->status($status ?: null)
            ->when($cari !== '', function (Builder $q) use ($cari) {
                $q->where(function (Builder $sub) use ($cari) {
                    $sub->where('kegiatan', 'like', "%{$cari}%")
                        ->orWhere('lokasi', 'like', "%{$cari}%");
                });
            })
            ->orderByDesc('tanggal')
            ->orderBy('jam');

        $jadwal = $query->paginate(10)->withQueryString();

        return view('kader.jadwal.index', [
            'jadwal' => $jadwal,
            'posyandu' => $posyandu,
            'statusAktif' => $status,
            'cari' => $cari,
        ]);
    }

    /**
     * Tampilan jadwal ringkas untuk orang tua.
     */
    public function indexOrangTua(Request $request): View
    {
        $posyanduId = $this->getPosyanduOrangTuaId();
        $posyandu = Posyandu::find($posyanduId);

        $jadwal = JadwalPosyandu::query()
            ->untukPosyandu($posyanduId)
            ->mendatang()
            ->paginate(10)
            ->withQueryString();

        return view('orang_tua.jadwal.index', [
            'jadwal' => $jadwal,
            'posyandu' => $posyandu,
        ]);
    }

    /**
     * Form tambah jadwal kegiatan baru.
     */
    public function create(): View
    {
        $posyanduId = $this->getPosyanduKaderId();
        $posyandu = Posyandu::find($posyanduId);

        return view('kader.jadwal.create', [
            'posyandu' => $posyandu,
        ]);
    }

    /**
     * Simpan jadwal baru dan kaitkan otomatis ke posyandu kader yang login.
     */
    public function store(StoreJadwalPosyanduRequest $request): RedirectResponse
    {
        $posyanduId = $this->getPosyanduKaderId();

        $jadwal = JadwalPosyandu::create([
            ...$request->validated(),
            'posyandu_id' => $posyanduId,
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ]);

        $tanggalFormat = $jadwal->tanggal->translatedFormat('d F Y');

        return redirect()
            ->route('kader.jadwal.index')
            ->with('sukses', "Jadwal kegiatan pada {$tanggalFormat} berhasil ditambahkan.");
    }

    /**
     * Detail satu jadwal kegiatan.
     */
    public function show(JadwalPosyandu $jadwal): View
    {
        $this->pastikanPosyanduKader($jadwal);

        return view('kader.jadwal.show', [
            'jadwal' => $jadwal->load('posyandu'),
        ]);
    }

    /**
     * Form edit / jadwalkan ulang agenda kegiatan yang belum selesai.
     */
    public function edit(JadwalPosyandu $jadwal): View|RedirectResponse
    {
        $this->pastikanPosyanduKader($jadwal);

        if (! $jadwal->isBisaDiedit()) {
            return redirect()
                ->route('kader.jadwal.index')
                ->with('gagal', 'Jadwal yang telah selesai atau dibatalkan tidak dapat diubah.');
        }

        return view('kader.jadwal.edit', [
            'jadwal' => $jadwal->load('posyandu'),
            'posyandu' => $jadwal->posyandu,
        ]);
    }

    /**
     * Simpan perubahan jadwal kegiatan.
     */
    public function update(UpdateJadwalPosyanduRequest $request, JadwalPosyandu $jadwal): RedirectResponse
    {
        $this->pastikanPosyanduKader($jadwal);

        if (! $jadwal->isBisaDiedit()) {
            return redirect()
                ->route('kader.jadwal.index')
                ->with('gagal', 'Jadwal yang telah selesai atau dibatalkan tidak dapat diubah.');
        }

        $jadwal->update($request->validated());

        $tanggalFormat = $jadwal->tanggal->translatedFormat('d F Y');

        return redirect()
            ->route('kader.jadwal.index')
            ->with('sukses', "Jadwal kegiatan pada {$tanggalFormat} berhasil diperbarui.");
    }

    /**
     * Batalkan atau hapus jadwal kegiatan.
     */
    public function destroy(JadwalPosyandu $jadwal): RedirectResponse
    {
        $this->pastikanPosyanduKader($jadwal);

        $tanggalFormat = $jadwal->tanggal->translatedFormat('d F Y');

        // Jika jadwal sudah memiliki relasi data anak (RSVP atau daftar hadir), tandai dibatalkan
        $sudahDipakai = DB::table('rsvp')->where('jadwal_id', $jadwal->id)->exists()
            || DB::table('daftar_hadir')->where('jadwal_id', $jadwal->id)->exists();

        if ($sudahDipakai) {
            $jadwal->update(['status' => JadwalPosyandu::STATUS_DIBATALKAN]);

            return redirect()
                ->route('kader.jadwal.index')
                ->with('sukses', "Jadwal kegiatan pada {$tanggalFormat} berhasil dibatalkan karena sudah ada data kehadiran/RSVP.");
        }

        $jadwal->delete();

        return redirect()
            ->route('kader.jadwal.index')
            ->with('sukses', "Jadwal kegiatan pada {$tanggalFormat} berhasil dihapus.");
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

    /**
     * Tolak akses ke jadwal milik posyandu lain.
     */
    protected function pastikanPosyanduKader(JadwalPosyandu $jadwal): void
    {
        abort_unless(
            (int) $jadwal->posyandu_id === $this->getPosyanduKaderId(),
            403,
            'Jadwal ini bukan milik posyandu Anda.'
        );
    }

    /**
     * Ambil posyandu_id tempat orang tua atau anaknya terdaftar.
     */
    protected function getPosyanduOrangTuaId(): int
    {
        // Orang tua tanpa profil tidak melihat jadwal posyandu mana pun (0 = tidak ada).
        $posyanduId = DB::table('orang_tua')->where('user_id', auth()->id())->value('posyandu_id');

        return (int) ($posyanduId ?? 0);
    }
}
