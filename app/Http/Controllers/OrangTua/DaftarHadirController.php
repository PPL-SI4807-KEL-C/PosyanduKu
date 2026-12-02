<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\DaftarHadir;
use App\Models\OrangTua;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PBI-15 Kelola Daftar Hadir Kegiatan (PSKC-15) untuk Peran Orang Tua.
 * Menampilkan riwayat kehadiran balita milik orang tua pada kegiatan posyandu.
 */
class DaftarHadirController extends Controller
{
    /**
     * Halaman riwayat kehadiran balita milik orang tua yang sedang login.
     */
    public function index(Request $request): View
    {
        $orangTua = OrangTua::with('posyandu')
            ->where('user_id', auth()->id())
            ->first();

        $daftarBalita = $orangTua
            ? Balita::where('orang_tua_id', $orangTua->id)->orderBy('nama')->get()
            : collect();

        $balitaId = $request->integer('balita_id', 0);
        $balitaIds = $daftarBalita->pluck('id');

        if ($balitaId > 0 && $balitaIds->contains($balitaId)) {
            $filterBalitaIds = [$balitaId];
        } else {
            $balitaId = 0;
            $filterBalitaIds = $balitaIds;
        }

        $riwayatHadir = DaftarHadir::query()
            ->untukBalitaIds($filterBalitaIds)
            ->with(['jadwal.posyandu', 'balita', 'kader.user'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orang_tua.daftar_hadir.index', [
            'orangTua' => $orangTua,
            'posyandu' => $orangTua?->posyandu,
            'daftarBalita' => $daftarBalita,
            'balitaIdDipilih' => $balitaId,
            'riwayatHadir' => $riwayatHadir,
        ]);
    }
}
