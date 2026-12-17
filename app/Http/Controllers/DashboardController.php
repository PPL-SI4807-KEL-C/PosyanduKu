<?php

namespace App\Http\Controllers;

use App\Models\Kader;
use App\Models\Posyandu;
use App\Support\Navigasi;
use App\Support\RingkasanDashboard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Dashboard admin, kader, dan orang tua (FR-10, PSKC-35).
 *
 * Admin melihat ringkasan semua posyandu, kader hanya posyandu tempatnya bertugas,
 * dan orang tua hanya ringkasan tumbuh kembang anaknya sendiri.
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request, RingkasanDashboard $ringkasan): View
    {
        $pengguna = $request->user();

        if ($pengguna->role === Navigasi::ROLE_ORANG_TUA) {
            return $this->dashboardOrangTua($request, $ringkasan);
        }

        $posyandu = null;

        if ($pengguna->role === Navigasi::ROLE_KADER) {
            $posyandu = Posyandu::find(Kader::query()->where('user_id', $pengguna->id)->value('posyandu_id'));

            abort_if($posyandu === null, 403, 'Akun kader ini belum terhubung ke posyandu.');
        }

        return view('dashboard', [
            'ringkasan' => $ringkasan->untuk($posyandu?->id),
            'posyandu' => $posyandu,
            'pengguna' => $pengguna,
        ]);
    }

    /**
     * Ringkasan anak milik orang tua yang login. Data orang tua dibaca lewat query builder
     * karena tabel orang_tua milik PBI-04.
     */
    private function dashboardOrangTua(Request $request, RingkasanDashboard $ringkasan): View
    {
        $orangTua = DB::table('orang_tua')
            ->where('user_id', $request->user()->id)
            ->first(['id', 'posyandu_id', 'status_verifikasi']);

        return view('dashboard.keluarga', [
            'pengguna' => $request->user(),
            'orangTua' => $orangTua,
            'posyandu' => $orangTua ? Posyandu::find($orangTua->posyandu_id) : null,
            'ringkasan' => $orangTua ? $ringkasan->untukOrangTua((int) $orangTua->id, (int) $orangTua->posyandu_id) : null,
        ]);
    }
}
