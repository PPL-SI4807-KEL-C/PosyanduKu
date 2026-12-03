<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Http\Requests\TolakOrangTuaRequest;
use App\Http\Requests\UpdateOrangTuaRequest;
use App\Models\Kader;
use App\Models\OrangTua;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * PBI-04 Kelola dan Verifikasi Data Orang Tua/Wali oleh Kader (PSKC-4).
 */
class OrangTuaController extends Controller
{
    public function index(Request $request): View
    {
        $kader = $this->kaderAktif($request);
        $status = $request->string('status')->trim()->toString();
        $cari = $request->string('cari')->trim()->toString();

        $daftarOrangTua = OrangTua::query()
            ->with(['user', 'verifikator'])
            ->withCount('balita')
            ->diPosyandu($kader->posyandu_id)
            ->status($status)
            ->cari($cari)
            ->join('users', 'users.id', '=', 'orang_tua.user_id')
            ->orderByRaw("CASE orang_tua.status_verifikasi WHEN 'menunggu' THEN 1 WHEN 'ditolak' THEN 2 ELSE 3 END")
            ->orderBy('users.name')
            ->select('orang_tua.*')
            ->paginate(10)
            ->withQueryString();

        return view('kader.orangtua.index', [
            'daftarOrangTua' => $daftarOrangTua,
            'status' => $status,
            'cari' => $cari,
        ]);
    }

    public function show(Request $request, OrangTua $orangTua): View
    {
        $this->pastikanSatuPosyandu($request, $orangTua);

        return view('kader.orangtua.show', [
            'orangTua' => $orangTua->load(['user', 'posyandu', 'verifikator', 'balita']),
        ]);
    }

    public function edit(Request $request, OrangTua $orangTua): View
    {
        $this->pastikanSatuPosyandu($request, $orangTua);

        return view('kader.orangtua.edit', [
            'orangTua' => $orangTua->load(['user', 'posyandu']),
        ]);
    }

    public function update(UpdateOrangTuaRequest $request, OrangTua $orangTua): RedirectResponse
    {
        $this->pastikanSatuPosyandu($request, $orangTua);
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
            ->route('kader.orang-tua.index')
            ->with('sukses', "Data orang tua {$orangTua->user->name} berhasil diperbarui.");
    }

    public function verifikasi(Request $request, OrangTua $orangTua): RedirectResponse
    {
        $this->pastikanSatuPosyandu($request, $orangTua);

        $orangTua->update([
            'status_verifikasi' => OrangTua::STATUS_TERVERIFIKASI,
            'alasan_penolakan' => null,
            'diverifikasi_oleh' => $request->user()->id,
        ]);

        return redirect()
            ->route('kader.orang-tua.index')
            ->with('sukses', "Akun {$orangTua->user->name} berhasil diverifikasi.");
    }

    public function tolak(TolakOrangTuaRequest $request, OrangTua $orangTua): RedirectResponse
    {
        $this->pastikanSatuPosyandu($request, $orangTua);

        $orangTua->update([
            'status_verifikasi' => OrangTua::STATUS_DITOLAK,
            'alasan_penolakan' => $request->validated('alasan_penolakan'),
            'diverifikasi_oleh' => $request->user()->id,
        ]);

        return redirect()
            ->route('kader.orang-tua.index')
            ->with('sukses', "Akun {$orangTua->user->name} ditolak dengan alasan yang dicatat.");
    }

    public function destroy(Request $request, OrangTua $orangTua): RedirectResponse
    {
        $this->pastikanSatuPosyandu($request, $orangTua);

        $nama = $orangTua->user->name;

        if ($orangTua->balita()->exists()) {
            return redirect()
                ->route('kader.orang-tua.index')
                ->with('gagal', "Data {$nama} tidak dapat dihapus karena sudah memiliki balita terdaftar.");
        }

        DB::transaction(function () use ($orangTua) {
            $user = $orangTua->user;
            $orangTua->delete();
            $user->delete();
        });

        return redirect()
            ->route('kader.orang-tua.index')
            ->with('sukses', "Data orang tua {$nama} berhasil dihapus.");
    }

    private function kaderAktif(Request $request): Kader
    {
        $kader = Kader::query()->where('user_id', $request->user()->id)->first();
        abort_if($kader === null, 403, 'Profil kader tidak ditemukan.');

        return $kader;
    }

    private function pastikanSatuPosyandu(Request $request, OrangTua $orangTua): void
    {
        $kader = $this->kaderAktif($request);
        abort_if((int) $orangTua->posyandu_id !== (int) $kader->posyandu_id, 403, 'Anda tidak berhak mengakses data orang tua posyandu lain.');
    }
}
