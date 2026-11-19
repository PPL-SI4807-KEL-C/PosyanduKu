<?php

namespace App\Http\Controllers;

use App\Support\Navigasi;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * Halaman sementara untuk menu yang fiturnya belum dibuat PIC (PSKC-32).
 */
class FiturSegeraController extends Controller
{
    public function __invoke(string $fitur): View
    {
        $menu = Navigasi::cariMenu($fitur);

        abort_if($menu === null, 404);

        return view('fitur-segera', [
            'menu' => $menu,
            'sudahTersedia' => Route::has($fitur),
        ]);
    }
}
