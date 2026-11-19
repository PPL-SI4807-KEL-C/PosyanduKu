<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKaderRequest;
use App\Http\Requests\UpdateKaderRequest;
use App\Models\Kader;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * PBI-02 Kelola Akun Kader (PSKC-2).
 */
class KaderController extends Controller
{
    /**
     * Daftar kader per posyandu dengan pencarian nama atau email.
     */
    public function index(Request $request): View
    {
        $posyanduId = $request->integer('posyandu') ?: null;
        $cari = $request->string('cari')->trim()->toString();

        $kader = Kader::query()
            ->with(['user', 'posyandu'])
            ->diPosyandu($posyanduId)
            ->cari($cari)
            ->join('users', 'users.id', '=', 'kader.user_id')
            ->orderBy('users.name')
            ->select('kader.*')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kader.index', [
            'kader' => $kader,
            'daftarPosyandu' => Posyandu::query()->orderBy('nama')->get(['id', 'nama']),
            'posyanduId' => $posyanduId,
            'cari' => $cari,
        ]);
    }

    public function create(): View
    {
        return view('admin.kader.create', [
            'daftarPosyandu' => $this->posyanduAktif(),
        ]);
    }

    /**
     * Buat akun login (users, role kader) sekaligus data kader-nya.
     */
    public function store(StoreKaderRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $kader = DB::transaction(function () use ($data) {
            $user = User::forceCreate([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => Kader::ROLE,
                'aktif' => true,
            ]);

            return Kader::create([
                'user_id' => $user->id,
                'posyandu_id' => $data['posyandu_id'],
                'telepon' => $data['telepon'],
            ]);
        });

        return redirect()
            ->route('admin.kader.index')
            ->with('sukses', "Akun kader {$kader->user->name} berhasil dibuat.");
    }

    public function edit(Kader $kader): View
    {
        return view('admin.kader.edit', [
            'kader' => $kader->load('user'),
            'daftarPosyandu' => $this->posyanduAktif($kader->posyandu_id),
        ]);
    }

    /**
     * Ubah data, pindahkan posyandu, ganti kata sandi, atau nonaktifkan akun kader.
     */
    public function update(UpdateKaderRequest $request, Kader $kader): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($kader, $data) {
            $akun = [
                'name' => $data['name'],
                'email' => $data['email'],
                'aktif' => (bool) $data['aktif'],
            ];

            if (filled($data['password'] ?? null)) {
                $akun['password'] = $data['password'];
            }

            $kader->user->forceFill($akun)->save();
            $kader->update([
                'posyandu_id' => $data['posyandu_id'],
                'telepon' => $data['telepon'],
            ]);
        });

        return redirect()
            ->route('admin.kader.index')
            ->with('sukses', "Akun kader {$kader->user->name} berhasil diperbarui.");
    }

    /**
     * Hapus akun kader. Kader yang sudah tercatat di data lain hanya dapat dinonaktifkan.
     */
    public function destroy(Kader $kader): RedirectResponse
    {
        $nama = $kader->user->name;

        if ($kader->isDipakai()) {
            return redirect()
                ->route('admin.kader.index')
                ->with('gagal', "Kader {$nama} sudah tercatat di data lain sehingga tidak dapat dihapus. Nonaktifkan akun ini melalui menu Ubah.");
        }

        DB::transaction(function () use ($kader) {
            $user = $kader->user;
            $kader->delete();
            $user->delete();
        });

        return redirect()
            ->route('admin.kader.index')
            ->with('sukses', "Akun kader {$nama} berhasil dihapus.");
    }

    /**
     * Posyandu aktif untuk pilihan form, ditambah posyandu kader saat ini walaupun nonaktif.
     *
     * @return Collection<int, Posyandu>
     */
    private function posyanduAktif(?int $posyanduSaatIni = null)
    {
        return Posyandu::query()
            ->where('status', Posyandu::STATUS_AKTIF)
            ->when($posyanduSaatIni, fn ($query) => $query->orWhere('id', $posyanduSaatIni))
            ->orderBy('nama')
            ->get(['id', 'nama', 'wilayah']);
    }
}
