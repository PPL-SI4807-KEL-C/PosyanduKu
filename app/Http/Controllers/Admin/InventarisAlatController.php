<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventarisAlat;
use App\Models\Posyandu;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PBI-03 Kelola Inventaris Alat (PSKC-3) untuk admin: melihat alat seluruh posyandu.
 */
class InventarisAlatController extends Controller
{
    public function index(Request $request): View
    {
        $posyanduId = $request->integer('posyandu_id') ?: null;
        $cari = $request->string('cari')->trim()->toString();
        $hanyaPerluPerhatian = $request->boolean('perlu_perhatian');

        $alat = InventarisAlat::query()
            ->with('posyandu')
            ->when($posyanduId, fn ($query) => $query->where('posyandu_id', $posyanduId))
            ->cari($cari)
            ->when($hanyaPerluPerhatian, fn ($query) => $query->perluPerhatian())
            ->orderBy('posyandu_id')
            ->orderBy('jenis')
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('admin.inventaris.index', [
            'alat' => $alat,
            'daftarPosyandu' => Posyandu::query()->orderBy('nama')->get(['id', 'nama']),
            'posyanduId' => $posyanduId,
            'cari' => $cari,
            'hanyaPerluPerhatian' => $hanyaPerluPerhatian,
            'jumlahPerluPerhatian' => InventarisAlat::query()
                ->when($posyanduId, fn ($query) => $query->where('posyandu_id', $posyanduId))
                ->perluPerhatian()
                ->count(),
        ]);
    }
}
