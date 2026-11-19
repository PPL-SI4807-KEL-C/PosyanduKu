<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePosyanduRequest;
use App\Http\Requests\UpdatePosyanduRequest;
use App\Models\Posyandu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PBI-01 Kelola Data Posyandu (PSKC-1).
 */
class PosyanduController extends Controller
{
    /**
     * Daftar posyandu dengan pencarian nama dan pagination.
     */
    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->toString();

        $posyandu = Posyandu::query()
            ->cariNama($cari)
            ->orderBy('wilayah')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posyandu.index', [
            'posyandu' => $posyandu,
            'cari' => $cari,
        ]);
    }

    public function create(): View
    {
        return view('admin.posyandu.create');
    }

    public function store(StorePosyanduRequest $request): RedirectResponse
    {
        $posyandu = Posyandu::create($request->validated());

        return redirect()
            ->route('admin.posyandu.index')
            ->with('sukses', "Posyandu {$posyandu->nama} berhasil ditambahkan.");
    }

    public function edit(Posyandu $posyandu): View
    {
        return view('admin.posyandu.edit', [
            'posyandu' => $posyandu,
        ]);
    }

    public function update(UpdatePosyanduRequest $request, Posyandu $posyandu): RedirectResponse
    {
        $posyandu->update($request->validated());

        return redirect()
            ->route('admin.posyandu.index')
            ->with('sukses', "Posyandu {$posyandu->nama} berhasil diperbarui.");
    }

    /**
     * Hapus posyandu. Posyandu yang sudah dipakai data lain hanya dapat dinonaktifkan.
     */
    public function destroy(Posyandu $posyandu): RedirectResponse
    {
        if ($posyandu->isDipakai()) {
            return redirect()
                ->route('admin.posyandu.index')
                ->with('gagal', "Posyandu {$posyandu->nama} sudah dipakai data lain sehingga tidak dapat dihapus. Nonaktifkan posyandu ini melalui menu Ubah.");
        }

        $posyandu->delete();

        return redirect()
            ->route('admin.posyandu.index')
            ->with('sukses', "Posyandu {$posyandu->nama} berhasil dihapus.");
    }
}
