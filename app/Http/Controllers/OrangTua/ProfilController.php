<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfilOrangTuaRequest;
use App\Models\OrangTua;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * PBI-04 Kelola Profil Mandiri oleh Orang Tua/Wali (PSKC-4).
 */
class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        $orangTua = $this->profilOrangTua($request);

        return view('orang_tua.profil.edit', [
            'orangTua' => $orangTua->load(['user', 'posyandu']),
        ]);
    }

    public function update(UpdateProfilOrangTuaRequest $request): RedirectResponse
    {
        $orangTua = $this->profilOrangTua($request);
        $data = $request->validated();

        DB::transaction(function () use ($orangTua, $data) {
            $orangTua->user->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            $orangTua->update([
                'telepon' => $data['telepon'],
                'alamat' => $data['alamat'],
            ]);
        });

        return redirect()
            ->route('orang-tua.profil.edit')
            ->with('sukses', 'Profil dan kontak Anda berhasil diperbarui.');
    }

    private function profilOrangTua(Request $request): OrangTua
    {
        $orangTua = OrangTua::query()->where('user_id', $request->user()->id)->first();
        abort_if($orangTua === null, 403, 'Profil orang tua tidak ditemukan.');

        return $orangTua;
    }
}
