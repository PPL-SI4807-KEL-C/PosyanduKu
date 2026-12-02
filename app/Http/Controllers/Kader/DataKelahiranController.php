<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDataKelahiranRequest;
use App\Http\Requests\UpdateDataKelahiranRequest;
use App\Models\Balita;
use App\Models\DataKelahiran;
use App\Models\Kader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PBI-06 Kelola Data Kelahiran Balita oleh Kader (PSKC-6).
 */
class DataKelahiranController extends Controller
{
    public function index(Request $request): View
    {
        $kader = $this->kaderAktif($request);
        $kategori = $request->string('kategori')->trim()->toString();
        $cari = $request->string('cari')->trim()->toString();

        $daftarKelahiran = DataKelahiran::query()
            ->with(['balita.orangTua.user'])
            ->whereHas('balita', function ($query) use ($kader, $cari) {
                $query->where('posyandu_id', $kader->posyandu_id)
                    ->when($cari !== '', function ($sub) use ($cari) {
                        $sub->where('nama', 'like', "%{$cari}%")
                            ->orWhereHas('orangTua.user', fn ($u) => $u->where('name', 'like', "%{$cari}%"));
                    });
            })
            ->when($kategori === 'bblr', fn ($q) => $q->where('berat_lahir_gram', '<', DataKelahiran::BATAS_BBLR_GRAM))
            ->when($kategori === 'normal', fn ($q) => $q->where('berat_lahir_gram', '>=', DataKelahiran::BATAS_BBLR_GRAM))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('kader.kelahiran.index', [
            'daftarKelahiran' => $daftarKelahiran,
            'kategori' => $kategori,
            'cari' => $cari,
        ]);
    }

    public function create(Request $request): View
    {
        $kader = $this->kaderAktif($request);
        $balitaTerpilihId = $request->integer('balita_id') ?: null;

        $daftarBalita = Balita::query()
            ->with('orangTua.user')
            ->where('posyandu_id', $kader->posyandu_id)
            ->doesntHave('dataKelahiran')
            ->orderBy('nama')
            ->get();

        return view('kader.kelahiran.create', [
            'daftarBalita' => $daftarBalita,
            'balitaTerpilihId' => $balitaTerpilihId,
        ]);
    }

    public function store(StoreDataKelahiranRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $kelahiran = DataKelahiran::create($data);

        return redirect()
            ->route('kader.kelahiran.index')
            ->with('sukses', "Data kelahiran untuk {$kelahiran->balita->nama} berhasil dicatat.");
    }

    public function edit(Request $request, DataKelahiran $kelahiran): View
    {
        $this->pastikanSatuPosyandu($request, $kelahiran);

        return view('kader.kelahiran.edit', [
            'kelahiran' => $kelahiran->load('balita.orangTua.user'),
        ]);
    }

    public function update(UpdateDataKelahiranRequest $request, DataKelahiran $kelahiran): RedirectResponse
    {
        $this->pastikanSatuPosyandu($request, $kelahiran);
        $kelahiran->update($request->validated());

        return redirect()
            ->route('kader.kelahiran.index')
            ->with('sukses', "Data kelahiran untuk {$kelahiran->balita->nama} berhasil diperbarui.");
    }

    public function destroy(Request $request, DataKelahiran $kelahiran): RedirectResponse
    {
        $this->pastikanSatuPosyandu($request, $kelahiran);
        $namaBalita = $kelahiran->balita->nama;
        $kelahiran->delete();

        return redirect()
            ->route('kader.kelahiran.index')
            ->with('sukses', "Data kelahiran untuk {$namaBalita} berhasil dihapus.");
    }

    private function kaderAktif(Request $request): Kader
    {
        $kader = Kader::query()->where('user_id', $request->user()->id)->first();
        abort_if($kader === null, 403, 'Profil kader tidak ditemukan.');

        return $kader;
    }

    private function pastikanSatuPosyandu(Request $request, DataKelahiran $kelahiran): void
    {
        $kader = $this->kaderAktif($request);
        abort_if((int) $kelahiran->balita->posyandu_id !== (int) $kader->posyandu_id, 403, 'Anda tidak berhak mengakses data kelahiran posyandu lain.');
    }
}
