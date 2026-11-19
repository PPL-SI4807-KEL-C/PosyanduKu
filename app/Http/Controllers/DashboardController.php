<?php

namespace App\Http\Controllers;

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

