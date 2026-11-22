<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        $posyandu = Posyandu::where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return view('auth.register', compact('posyandu'));
    }

    /**
     * Register user baru dengan role orang_tua.
     * Sesuai SETUP.md: saat register, buat baris orang_tua berstatus "menunggu".
     */
    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'email'       => ['required', 'email', 'max:100', 'unique:users,email'],
            'password'    => ['required', 'confirmed', Password::defaults()],
            'posyandu_id' => ['required', 'exists:posyandu,id'],
            'telepon'     => ['nullable', 'string', 'max:20'],
            'alamat'      => ['nullable', 'string'],
        ]);

        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => $request->password,
                'role'     => 'orang_tua',
                'aktif'    => true,
            ]);

            OrangTua::create([
                'user_id'            => $user->id,
                'posyandu_id'        => $request->posyandu_id,
                'telepon'            => $request->telepon,
                'alamat'             => $request->alamat,
                'status_verifikasi'  => 'menunggu',
            ]);

            return $user;
        });

        Auth::login($user);

        return redirect()
            ->route('orang-tua.jadwal.index')
            ->with('sukses', 'Pendaftaran berhasil. Akun Anda menunggu verifikasi kader posyandu.');
    }
}

