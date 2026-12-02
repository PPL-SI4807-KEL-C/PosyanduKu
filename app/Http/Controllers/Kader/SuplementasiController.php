<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\Kader;
use App\Models\OrangTua;
use App\Models\Suplementasi;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SuplementasiController extends Controller
{
    public function index(Request $request): View
    {
        $kader = $this->kader($request);
        $filters = $request->validate([
            'balita_id' => ['nullable', 'integer'],
            'periode' => ['nullable', 'date_format:Y-m'],
        ]);
        $periode = $filters['periode'] ?? now()->format('Y-m');
        $awalPeriode = Carbon::parse($periode.'-01')->startOfMonth();
        $akhirPeriode = $awalPeriode->copy()->endOfMonth();

        $queryPosyandu = Suplementasi::query()
            ->whereHas('balita', fn ($query) => $query->where('posyandu_id', $kader->posyandu_id));

        $queryRiwayat = clone $queryPosyandu;
        $queryRiwayat->whereBetween('tanggal', [$awalPeriode, $akhirPeriode]);

        if (isset($filters['balita_id'])) {
            $queryRiwayat->where('balita_id', $filters['balita_id']);
        }

        $riwayat = $queryRiwayat
            ->with(['balita', 'kader.user'])
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        $rekap = (clone $queryPosyandu)
            ->whereBetween('tanggal', [$awalPeriode, $akhirPeriode])
            ->selectRaw('jenis, COUNT(*) as jumlah')
            ->groupBy('jenis')
            ->pluck('jumlah', 'jenis');

        $balitaList = Balita::query()
            ->where('posyandu_id', $kader->posyandu_id)
            ->where('status', Balita::STATUS_AKTIF)
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return view('kader.suplementasi.index', compact('riwayat', 'rekap', 'balitaList', 'periode'));
    }

    public function create(Request $request): View
    {
        $balitaList = $this->balitaAktif($this->kader($request));

        return view('kader.suplementasi.create', compact('balitaList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $kader = $this->kader($request);
        $validated = $this->validatedData($request, $kader);

        Suplementasi::create([
            ...$validated,
            'kader_id' => $kader->id,
        ]);

        return redirect()->route('kader.suplementasi.index')
            ->with('success', 'Catatan suplementasi berhasil disimpan.');
    }

    public function show(Request $request, Suplementasi $suplementasi): View
    {
        $this->authorizePosyandu($this->kader($request), $suplementasi);
        $suplementasi->load(['balita', 'kader.user']);

        return view('kader.suplementasi.show', compact('suplementasi'));
    }

    public function edit(Request $request, Suplementasi $suplementasi): View
    {
        $kader = $this->kader($request);
        $this->authorizePosyandu($kader, $suplementasi);
        $balitaList = Balita::query()
            ->where('posyandu_id', $kader->posyandu_id)
            ->orderBy('nama')
            ->get(['id', 'nama', 'tgl_lahir', 'status']);

        return view('kader.suplementasi.edit', compact('suplementasi', 'balitaList'));
    }

    public function update(Request $request, Suplementasi $suplementasi): RedirectResponse
    {
        $kader = $this->kader($request);
        $this->authorizePosyandu($kader, $suplementasi);
        $suplementasi->update($this->validatedData($request, $kader));

        return redirect()->route('kader.suplementasi.show', $suplementasi)
            ->with('success', 'Catatan suplementasi berhasil diperbarui.');
    }

    public function destroy(Request $request, Suplementasi $suplementasi): RedirectResponse
    {
        $this->authorizePosyandu($this->kader($request), $suplementasi);
        $suplementasi->delete();

        return redirect()->route('kader.suplementasi.index')
            ->with('success', 'Catatan suplementasi berhasil dihapus.');
    }

    public function indexOrangTua(Request $request): View
    {
        $orangTua = $request->user()->orangTua;
        abort_unless(
            $orangTua && $orangTua->status_verifikasi === OrangTua::STATUS_TERVERIFIKASI,
            403,
            'Akun orang tua harus terverifikasi untuk melihat data balita.'
        );

        $anakList = $orangTua->balita()->orderBy('nama')->get(['id', 'nama']);
        $balitaId = $request->validate([
            'balita_id' => ['nullable', 'integer'],
        ])['balita_id'] ?? null;

        $query = Suplementasi::query()
            ->with('balita')
            ->whereIn('balita_id', $anakList->pluck('id'));

        if ($balitaId !== null) {
            $query->where('balita_id', $balitaId);
        }

        $riwayat = $query->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('orang_tua.suplementasi.index', compact('riwayat', 'anakList', 'balitaId'));
    }

    /**
     * @return array{balita_id: int, jenis: string, tanggal: string, dosis: string}
     */
    private function validatedData(Request $request, Kader $kader): array
    {
        $validated = $request->validate([
            'balita_id' => ['required', 'integer', 'exists:balita,id'],
            'jenis' => ['required', 'in:'.implode(',', array_keys(Suplementasi::JENIS_LABEL))],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'dosis' => ['required', 'string', 'max:50'],
        ]);
        $validated['balita_id'] = (int) $validated['balita_id'];

        $balita = Balita::query()
            ->where('posyandu_id', $kader->posyandu_id)
            ->findOrFail($validated['balita_id']);
        $tanggal = Carbon::parse($validated['tanggal']);

        if ($tanggal->lt($balita->tgl_lahir)) {
            throw ValidationException::withMessages([
                'tanggal' => 'Tanggal pemberian tidak boleh sebelum tanggal lahir balita.',
            ]);
        }

        if ($validated['jenis'] !== Suplementasi::JENIS_OBAT_CACING) {
            $umurBulan = (int) $balita->tgl_lahir->diffInMonths($tanggal);
            $jenisSesuaiUmur = match (true) {
                $umurBulan >= 6 && $umurBulan <= 11 => Suplementasi::JENIS_VITAMIN_A_BIRU,
                $umurBulan >= 12 && $umurBulan <= 59 => Suplementasi::JENIS_VITAMIN_A_MERAH,
                default => null,
            };

            if ($validated['jenis'] !== $jenisSesuaiUmur) {
                throw ValidationException::withMessages([
                    'jenis' => 'Vitamin A biru untuk usia 6–11 bulan dan merah untuk usia 12–59 bulan.',
                ]);
            }
        }

        return $validated;
    }

    private function kader(Request $request): Kader
    {
        $kader = $request->user()->kader;

        abort_unless($kader, 403, 'Data kader belum terhubung ke akun ini.');

        return $kader;
    }

    private function authorizePosyandu(Kader $kader, Suplementasi $suplementasi): void
    {
        abort_unless(
            $suplementasi->balita()->where('posyandu_id', $kader->posyandu_id)->exists(),
            404
        );
    }

    /**
     * @return Collection<int, Balita>
     */
    private function balitaAktif(Kader $kader): Collection
    {
        return Balita::query()
            ->where('posyandu_id', $kader->posyandu_id)
            ->where('status', Balita::STATUS_AKTIF)
            ->orderBy('nama')
            ->get(['id', 'nama', 'tgl_lahir']);
    }
}
