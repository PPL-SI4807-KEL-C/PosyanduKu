<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePendataanPhbsRequest;
use App\Http\Requests\UpdatePendataanPhbsRequest;
use App\Models\Kader;
use App\Models\OrangTua;
use App\Models\PendataanPhbs;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendataanPhbsController extends Controller
{
    public function index(Request $request): View
    {
        $kader = $this->kaderLogin();
        $query = PendataanPhbs::query()
            ->with(['orangTua.user', 'kader.user'])
            ->whereHas('orangTua', fn ($q) => $q->where('posyandu_id', $kader->posyandu_id));

        if ($request->filled('bulan')) {
            $query->where('bulan', $request->integer('bulan'));
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->integer('tahun'));
        }
        if ($request->filled('cari')) {
            $cari = $request->string('cari')->toString();
            $query->whereHas('orangTua.user', fn ($q) => $q->where('name', 'like', "%{$cari}%"));
        }

        return view('kader.phbs.index', [
            'pendataan' => $query->orderByDesc('tahun')->orderByDesc('bulan')->paginate(10)->withQueryString(),
            'bulan' => $request->input('bulan'),
            'tahun' => $request->input('tahun'),
            'cari' => $request->input('cari'),
        ]);
    }

    public function create(): View
    {
        $kader = $this->kaderLogin();

        return view('kader.phbs.create', [
            'keluarga' => OrangTua::query()
                ->with('user')
                ->where('posyandu_id', $kader->posyandu_id)
                ->orderByDesc('status_verifikasi')
                ->get(),
            'indikator' => PendataanPhbs::INDIKATOR,
        ]);
    }

    public function store(StorePendataanPhbsRequest $request): RedirectResponse
    {
        $data = $this->dataIndikator($request->validated());
        $pendataan = PendataanPhbs::create([
            ...$data,
            'kader_id' => $this->kaderLogin()->id,
        ]);

        return redirect()->route('kader.phbs.index')
            ->with('sukses', "Pendataan PHBS berhasil disimpan. {$pendataan->jumlah_terpenuhi} dari 10 indikator terpenuhi.");
    }

    public function show(PendataanPhbs $pendataanPhbs): View
    {
        $this->pastikanPosyanduKader($pendataanPhbs);

        return view('kader.phbs.show', [
            'pendataan' => $pendataanPhbs->load(['orangTua.user', 'kader.user']),
            'indikator' => PendataanPhbs::INDIKATOR,
        ]);
    }

    public function edit(PendataanPhbs $pendataanPhbs): View
    {
        $this->pastikanPosyanduKader($pendataanPhbs);
        $kader = $this->kaderLogin();

        return view('kader.phbs.edit', [
            'pendataan' => $pendataanPhbs,
            'keluarga' => OrangTua::query()
                ->with('user')
                ->where('posyandu_id', $kader->posyandu_id)
                ->orderByDesc('status_verifikasi')
                ->get(),
            'indikator' => PendataanPhbs::INDIKATOR,
        ]);
    }

    public function update(UpdatePendataanPhbsRequest $request, PendataanPhbs $pendataanPhbs): RedirectResponse
    {
        $this->pastikanPosyanduKader($pendataanPhbs);
        $pendataanPhbs->update($this->dataIndikator($request->validated()));

        return redirect()->route('kader.phbs.index')
            ->with('sukses', "Pendataan PHBS berhasil diperbarui. {$pendataanPhbs->jumlah_terpenuhi} dari 10 indikator terpenuhi.");
    }

    public function destroy(PendataanPhbs $pendataanPhbs): RedirectResponse
    {
        $this->pastikanPosyanduKader($pendataanPhbs);
        $pendataanPhbs->delete();

        return redirect()->route('kader.phbs.index')
            ->with('sukses', 'Pendataan PHBS berhasil dihapus.');
    }

    protected function kaderLogin(): Kader
    {
        $kader = auth()->user()->kader;
        abort_if($kader === null, 403, 'Akun Anda belum terdaftar sebagai kader posyandu.');

        return $kader;
    }

    protected function pastikanPosyanduKader(PendataanPhbs $pendataan): void
    {
        abort_unless(
            (int) $pendataan->orangTua?->posyandu_id === (int) $this->kaderLogin()->posyandu_id,
            403,
            'Data PHBS ini bukan milik posyandu Anda.'
        );
    }

    /** @param array<string, mixed> $validated
     *  @return array<string, mixed>
     */
    protected function dataIndikator(array $validated): array
    {
        foreach (array_keys(PendataanPhbs::INDIKATOR) as $indikator) {
            $validated[$indikator] = (bool) ($validated[$indikator] ?? false);
        }
        $validated['jumlah_terpenuhi'] = collect(array_keys(PendataanPhbs::INDIKATOR))
            ->filter(fn (string $indikator): bool => (bool) $validated[$indikator])
            ->count();

        return $validated;
    }
}
