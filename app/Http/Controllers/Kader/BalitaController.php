<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBalitaRequest;
use App\Http\Requests\UpdateBalitaRequest;
use App\Models\Balita;
use App\Models\DataKelahiran;
use App\Models\Kader;
use App\Models\OrangTua;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PBI-05 Kelola Data Balita oleh Kader (PSKC-5).
 */
class BalitaController extends Controller
{
    public function index(Request $request): View
    {
        $kader = $this->kaderAktif($request);
        $status = $request->string('status')->trim()->toString();
        $cari = $request->string('cari')->trim()->toString();

        $daftarBalita = Balita::query()
            ->with(['orangTua.user'])
            ->diPosyandu($kader->posyandu_id)
            ->status($status)
            ->cari($cari)
            ->orderByRaw("CASE balita.status WHEN 'aktif' THEN 1 ELSE 2 END")
            ->orderBy('balita.nama')
            ->paginate(10)
            ->withQueryString();

        return view('kader.balita.index', [
            'daftarBalita' => $daftarBalita,
            'status' => $status,
            'cari' => $cari,
        ]);
    }

    public function create(Request $request): View
    {
        $kader = $this->kaderAktif($request);

        return view('kader.balita.create', [
            'daftarOrangTua' => $this->orangTuaTerverifikasi($kader->posyandu_id),
        ]);
    }

    public function store(StoreBalitaRequest $request): RedirectResponse
    {
        $kader = $this->kaderAktif($request);
        $data = $request->validated();

        $balita = Balita::create([
            'orang_tua_id' => $data['orang_tua_id'],
            'posyandu_id' => $kader->posyandu_id,
            'nama' => $data['nama'],
            'tgl_lahir' => $data['tgl_lahir'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'status' => Balita::STATUS_AKTIF,
            'alasan_arsip' => null,
        ]);

        return redirect()
            ->route('kader.balita.index')
            ->with('sukses', "Data balita {$balita->nama} berhasil ditambahkan.");
    }

    public function show(Request $request, Balita $balita): View
    {
        $this->pastikanSatuPosyandu($request, $balita);

        $relasi = ['orangTua.user', 'posyandu'];
        if (class_exists(DataKelahiran::class)) {
            $relasi[] = 'dataKelahiran';
        }

        return view('kader.balita.show', [
            'balita' => $balita->load($relasi),
        ]);
    }

    public function edit(Request $request, Balita $balita): View
    {
        $this->pastikanSatuPosyandu($request, $balita);

        return view('kader.balita.edit', [
            'balita' => $balita->load('orangTua.user'),
            'daftarOrangTua' => $this->orangTuaTerverifikasi($balita->posyandu_id, $balita->orang_tua_id),
        ]);
    }

    public function update(UpdateBalitaRequest $request, Balita $balita): RedirectResponse
    {
        $this->pastikanSatuPosyandu($request, $balita);
        $data = $request->validated();

        $balita->update([
            'orang_tua_id' => $data['orang_tua_id'],
            'nama' => $data['nama'],
            'tgl_lahir' => $data['tgl_lahir'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'status' => $data['status'],
            'alasan_arsip' => $data['status'] === Balita::STATUS_ARSIP ? $data['alasan_arsip'] : null,
        ]);

        return redirect()
            ->route('kader.balita.index')
            ->with('sukses', "Data balita {$balita->nama} berhasil diperbarui.");
    }

    public function destroy(Request $request, Balita $balita): RedirectResponse
    {
        $this->pastikanSatuPosyandu($request, $balita);

        $nama = $balita->nama;
        $balita->delete();

        return redirect()
            ->route('kader.balita.index')
            ->with('sukses', "Data balita {$nama} berhasil dihapus.");
    }

    private function kaderAktif(Request $request): Kader
    {
        $kader = Kader::query()->where('user_id', $request->user()->id)->first();
        abort_if($kader === null, 403, 'Profil kader tidak ditemukan.');

        return $kader;
    }

    private function pastikanSatuPosyandu(Request $request, Balita $balita): void
    {
        $kader = $this->kaderAktif($request);
        abort_if((int) $balita->posyandu_id !== (int) $kader->posyandu_id, 403, 'Anda tidak berhak mengakses data balita posyandu lain.');
    }

    /**
     * @return Collection<int, OrangTua>
     */
    private function orangTuaTerverifikasi(int $posyanduId, ?int $orangTuaSaatIni = null): Collection
    {
        return OrangTua::query()
            ->with('user')
            ->where('posyandu_id', $posyanduId)
            ->where(function ($query) use ($orangTuaSaatIni) {
                $query->where('status_verifikasi', OrangTua::STATUS_TERVERIFIKASI)
                    ->when($orangTuaSaatIni, fn ($q) => $q->orWhere('id', $orangTuaSaatIni));
            })
            ->get()
            ->sortBy(fn (OrangTua $ot) => $ot->user->name)
            ->values();
    }
}
