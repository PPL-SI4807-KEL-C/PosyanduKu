<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Imunisasi;
use App\Models\JenisVaksin;
use App\Models\Kader;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * PBI-11 Kelola Catatan Imunisasi (PSKC-11).
 *
 * Kader mengelola imunisasi balita di posyandunya; orang tua hanya melihat milik anaknya.
 */
class ImunisasiController extends Controller
{
    /**
     * Daftar catatan imunisasi.
     */
    public function index(Request $request): View
    {
        $query = Imunisasi::with(['balita', 'jenisVaksin', 'kader.user'])
            ->whereHas('balita', fn (Builder $q) => $this->batasiBalita($q));

        if ($request->filled('balita_id')) {
            $query->where('balita_id', $request->balita_id);
        }

        if ($request->filled('posyandu_id')) {
            $query->whereHas('balita', function (Builder $q) use ($request) {
                $q->where('posyandu_id', $request->posyandu_id);
            });
        }

        $imunisasi = $query->orderByDesc('tanggal')->paginate(15);

        $daftarBalita = $this->daftarBalita();

        return view('imunisasi.index', compact('imunisasi', 'daftarBalita'));
    }

    /**
     * Form catat imunisasi baru.
     */
    public function create(Request $request): View
    {
        $daftarBalita = $this->daftarBalita();
        $daftarVaksin = $this->daftarVaksinAktif();
        $daftarKader = $this->daftarKader();

        $selectedBalita = $request->query('balita_id');

        return view('imunisasi.create', compact('daftarBalita', 'daftarVaksin', 'daftarKader', 'selectedBalita'));
    }

    /**
     * Simpan catatan imunisasi baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->aturanValidasi(), $this->pesanValidasi());

        // Validasi unique: satu balita hanya boleh 1x per jenis vaksin
        $exists = Imunisasi::where('balita_id', $validated['balita_id'])
            ->where('jenis_vaksin_id', $validated['jenis_vaksin_id'])
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'jenis_vaksin_id' => 'Balita ini sudah menerima jenis vaksin tersebut.',
            ]);
        }

        Imunisasi::create($validated);

        return redirect()->route('imunisasi.index')
            ->with('success', 'Catatan imunisasi berhasil disimpan.');
    }

    /**
     * Detail imunisasi balita (riwayat + jadwal berikutnya).
     */
    public function show(Imunisasi $imunisasi): View
    {
        $this->pastikanBolehAkses($imunisasi);

        $imunisasi->load(['balita', 'jenisVaksin', 'kader.user']);

        $balita = $imunisasi->balita;

        $riwayat = Imunisasi::with('jenisVaksin')
            ->where('balita_id', $balita->id)
            ->orderBy('tanggal')
            ->get();

        // Hitung jadwal imunisasi berikutnya
        $semuaVaksin = JenisVaksin::where('aktif', true)
            ->orderBy('usia_pemberian_bulan')
            ->get();
        $vaksinSudah = $riwayat->pluck('jenis_vaksin_id')->toArray();
        $jadwalBerikut = [];

        foreach ($semuaVaksin as $vaksin) {
            if (! in_array($vaksin->id, $vaksinSudah)) {
                $tglPemberian = $balita->tgl_lahir->copy()->addMonths($vaksin->usia_pemberian_bulan);
                $jadwalBerikut[] = (object) [
                    'vaksin' => $vaksin,
                    'tanggal_target' => $tglPemberian,
                    'terlambat' => $tglPemberian->isPast(),
                ];
            }
        }

        return view('imunisasi.show', compact('imunisasi', 'balita', 'riwayat', 'jadwalBerikut'));
    }

    /**
     * Form edit catatan imunisasi.
     */
    public function edit(Imunisasi $imunisasi): View
    {
        $this->pastikanBolehAkses($imunisasi);

        $imunisasi->load(['balita', 'jenisVaksin', 'kader']);

        $daftarBalita = $this->daftarBalita();
        $daftarVaksin = $this->daftarVaksinAktif();
        $daftarKader = $this->daftarKader();

        return view('imunisasi.edit', compact('imunisasi', 'daftarBalita', 'daftarVaksin', 'daftarKader'));
    }

    /**
     * Update catatan imunisasi.
     */
    public function update(Request $request, Imunisasi $imunisasi): RedirectResponse
    {
        $this->pastikanBolehAkses($imunisasi);

        $validated = $request->validate($this->aturanValidasi(), $this->pesanValidasi());

        // Validasi unique kecuali record saat ini
        $exists = Imunisasi::where('balita_id', $validated['balita_id'])
            ->where('jenis_vaksin_id', $validated['jenis_vaksin_id'])
            ->where('id', '!=', $imunisasi->id)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'jenis_vaksin_id' => 'Balita ini sudah menerima jenis vaksin tersebut.',
            ]);
        }

        $imunisasi->update($validated);

        return redirect()->route('imunisasi.index')
            ->with('success', 'Catatan imunisasi berhasil diperbarui.');
    }

    /**
     * Hapus catatan imunisasi.
     */
    public function destroy(Imunisasi $imunisasi): RedirectResponse
    {
        $this->pastikanBolehAkses($imunisasi);

        $imunisasi->delete();

        return redirect()->route('imunisasi.index')
            ->with('success', 'Catatan imunisasi berhasil dihapus.');
    }

    /**
     * Batasi query balita sesuai role: orang tua hanya anaknya, kader hanya posyandunya.
     *
     * @param  Builder<Balita>  $query
     * @return Builder<Balita>
     */
    private function batasiBalita(Builder $query): Builder
    {
        /** @var User $user */
        $user = auth()->user();

        if ($user->isOrangTua()) {
            return $query->whereHas('orangTua', fn (Builder $q) => $q->where('user_id', $user->id));
        }

        if ($user->isKader()) {
            return $query->where('posyandu_id', $user->kader?->posyandu_id);
        }

        return $query;
    }

    /**
     * Tolak akses jika catatan bukan milik anak orang tua atau posyandu kader yang login.
     */
    private function pastikanBolehAkses(Imunisasi $imunisasi): void
    {
        $boleh = $this->batasiBalita(Balita::query())->whereKey($imunisasi->balita_id)->exists();

        abort_unless($boleh, 403, 'Anda tidak berhak mengakses catatan imunisasi ini.');
    }

    /**
     * Aturan validasi; balita dan kader dibatasi pada posyandu kader yang login.
     *
     * @return array<string, array<int, mixed>>
     */
    private function aturanValidasi(): array
    {
        $posyanduId = auth()->user()->kader?->posyandu_id;

        return [
            'balita_id' => ['required', Rule::exists('balita', 'id')->where('posyandu_id', $posyanduId)],
            'jenis_vaksin_id' => ['required', Rule::exists('jenis_vaksin', 'id')->where('aktif', true)],
            'kader_id' => ['required', Rule::exists('kader', 'id')->where('posyandu_id', $posyanduId)],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function pesanValidasi(): array
    {
        return [
            'balita_id.required' => 'Balita wajib dipilih.',
            'balita_id.exists' => 'Balita tidak ditemukan di posyandu Anda.',
            'jenis_vaksin_id.required' => 'Jenis vaksin wajib dipilih.',
            'jenis_vaksin_id.exists' => 'Jenis vaksin tidak ditemukan atau sudah nonaktif.',
            'kader_id.required' => 'Kader pencatat wajib dipilih.',
            'kader_id.exists' => 'Kader tidak ditemukan di posyandu Anda.',
            'tanggal.required' => 'Tanggal imunisasi wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.before_or_equal' => 'Tanggal imunisasi tidak boleh melebihi hari ini.',
        ];
    }

    /**
     * @return Collection<int, Balita>
     */
    private function daftarBalita(): Collection
    {
        return $this->batasiBalita(Balita::query())->where('status', 'aktif')->orderBy('nama')->get();
    }

    /**
     * @return Collection<int, JenisVaksin>
     */
    private function daftarVaksinAktif(): Collection
    {
        return JenisVaksin::where('aktif', true)
            ->orderBy('usia_pemberian_bulan')
            ->orderBy('nama')
            ->get();
    }

    /**
     * @return Collection<int, Kader>
     */
    private function daftarKader(): Collection
    {
        return Kader::with('user')->where('posyandu_id', auth()->user()->kader?->posyandu_id)->get();
    }
}
