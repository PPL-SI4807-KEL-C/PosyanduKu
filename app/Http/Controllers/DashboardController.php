<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Models\Kader;
use App\Models\Posyandu;
use App\Support\Navigasi;
use App\Support\RingkasanDashboard;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Dashboard admin dan kader (FR-10, PSKC-35).
 *
 * Admin melihat ringkasan semua posyandu; kader hanya posyandu tempatnya bertugas.
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request, RingkasanDashboard $ringkasan): View
    {
        $pengguna = $request->user();

        abort_if($pengguna?->role === Navigasi::ROLE_ORANG_TUA, 403, 'Dashboard hanya untuk admin dan kader.');

        $posyandu = null;

        if ($pengguna?->role === Navigasi::ROLE_KADER) {
            $posyandu = Posyandu::find(Kader::query()->where('user_id', $pengguna->id)->value('posyandu_id'));

            abort_if($posyandu === null, 403, 'Akun kader ini belum terhubung ke posyandu.');
        }

        return view('dashboard', [
            'ringkasan' => $ringkasan->untuk($posyandu?->id),
            'posyandu' => $posyandu,
        ]);
    }
}
=======
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return match ($user->role) {
            'admin'    => view('dashboard.admin', compact('user')),
            'kader'    => view('dashboard.kader', compact('user')),
            'orang_tua' => view('dashboard.orangtua', compact('user')),
        };
    }
}

>>>>>>> Radja_Branch
