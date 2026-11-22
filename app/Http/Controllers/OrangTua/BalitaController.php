<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\DataKelahiran;
use App\Models\OrangTua;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PBI-05 Lihat Data Anak oleh Orang Tua/Wali (PSKC-5).
 */
class BalitaController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $orangTua = $this->orangTuaTerverifikasi($request);

        if ($orangTua instanceof RedirectResponse) {
            return $orangTua;
        }

        $relasi = ['posyandu'];
        if (class_exists(DataKelahiran::class)) {
            $relasi[] = 'dataKelahiran';
        }

        $daftarBalita = Balita::query()
            ->with($relasi)
            ->where('orang_tua_id', $orangTua->id)
            ->orderBy('nama')
            ->get();

        return view('orang_tua.balita.index', [
            'daftarBalita' => $daftarBalita,
            'orangTua' => $orangTua,
        ]);
    }

    public function show(Request $request, Balita $balita): View|RedirectResponse
    {
        $orangTua = $this->orangTuaTerverifikasi($request);

        if ($orangTua instanceof RedirectResponse) {
            return $orangTua;
        }

        abort_if($balita->orang_tua_id !== $orangTua->id, 403, 'Anda tidak berhak melihat data balita ini.');

        $relasi = ['posyandu', 'orangTua.user'];
        if (class_exists(DataKelahiran::class)) {
            $relasi[] = 'dataKelahiran';
        }

        return view('orang_tua.balita.show', [
            'balita' => $balita->load($relasi),
        ]);
    }

    private function orangTuaTerverifikasi(Request $request): OrangTua|RedirectResponse
    {
        $orangTua = OrangTua::query()->where('user_id', $request->user()->id)->first();
        abort_if($orangTua === null, 403, 'Profil orang tua tidak ditemukan.');

        if (! $orangTua->isTerverifikasi()) {
            return redirect()
                ->route('orang-tua.profil.edit')
                ->with('gagal', 'Akun Anda belum diverifikasi oleh kader posyandu sehingga data balita belum dapat diakses.');
        }

        return $orangTua;
    }
}
