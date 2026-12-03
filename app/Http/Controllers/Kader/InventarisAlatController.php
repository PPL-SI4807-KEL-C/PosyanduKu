<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventarisAlatRequest;
use App\Http\Requests\UpdateInventarisAlatRequest;
use App\Models\InventarisAlat;
use App\Models\Kader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PBI-03 Kelola Inventaris Alat (PSKC-3) untuk kader.
 *
 * Kader hanya mengelola alat milik posyandu tempatnya bertugas.
 */
class InventarisAlatController extends Controller
{
    /**
     * Daftar alat posyandu kader; alat rusak atau kalibrasi lebih dari setahun ditandai.
     */
    public function index(Request $request): View
    {
        $kader = $this->kaderLogin($request);
        $cari = $request->string('cari')->trim()->toString();
        $hanyaPerluPerhatian = $request->boolean('perlu_perhatian');

        $alat = InventarisAlat::query()
            ->where('posyandu_id', $kader->posyandu_id)
            ->cari($cari)
            ->when($hanyaPerluPerhatian, fn ($query) => $query->perluPerhatian())
            ->orderBy('jenis')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('kader.inventaris.index', [
            'alat' => $alat,
            'posyandu' => $kader->posyandu,
            'cari' => $cari,
            'hanyaPerluPerhatian' => $hanyaPerluPerhatian,
            'jumlahPerluPerhatian' => InventarisAlat::query()
                ->where('posyandu_id', $kader->posyandu_id)
                ->perluPerhatian()
                ->count(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('kader.inventaris.create', [
            'posyandu' => $this->kaderLogin($request)->posyandu,
        ]);
    }

    public function store(StoreInventarisAlatRequest $request): RedirectResponse
    {
        $alat = InventarisAlat::create([
            ...$request->validated(),
            'posyandu_id' => $this->kaderLogin($request)->posyandu_id,
        ]);

        return redirect()
            ->route('kader.inventaris.index')
            ->with('sukses', "Alat {$alat->nama} berhasil ditambahkan.");
    }

    public function edit(Request $request, InventarisAlat $inventaris): View
    {
        $this->pastikanPosyanduKader($request, $inventaris);

        return view('kader.inventaris.edit', [
            'alat' => $inventaris,
            'posyandu' => $inventaris->posyandu,
        ]);
    }

    public function update(UpdateInventarisAlatRequest $request, InventarisAlat $inventaris): RedirectResponse
    {
        $this->pastikanPosyanduKader($request, $inventaris);

        $inventaris->update($request->validated());

        return redirect()
            ->route('kader.inventaris.index')
            ->with('sukses', "Alat {$inventaris->nama} berhasil diperbarui.");
    }

    public function destroy(Request $request, InventarisAlat $inventaris): RedirectResponse
    {
        $this->pastikanPosyanduKader($request, $inventaris);

        $inventaris->delete();

        return redirect()
            ->route('kader.inventaris.index')
            ->with('sukses', "Alat {$inventaris->nama} berhasil dihapus.");
    }

    /**
     * Profil kader milik user yang login; akun kader tanpa profil kader ditolak.
     */
    private function kaderLogin(Request $request): Kader
    {
        $kader = Kader::query()->with('posyandu')->where('user_id', $request->user()->id)->first();

        abort_if($kader === null, 403, 'Akun Anda belum terdaftar sebagai kader posyandu.');

        return $kader;
    }

    /**
     * Tolak akses ke alat milik posyandu lain.
     */
    private function pastikanPosyanduKader(Request $request, InventarisAlat $alat): void
    {
        abort_unless(
            (int) $alat->posyandu_id === (int) $this->kaderLogin($request)->posyandu_id,
            403,
            'Alat ini bukan milik posyandu Anda.'
        );
    }
}
