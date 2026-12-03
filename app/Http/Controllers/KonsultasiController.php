<?php

namespace App\Http\Controllers;

use App\Http\Requests\JawabKonsultasiRequest;
use App\Models\Konsultasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KonsultasiController extends Controller
{
    public function index(Request $request): View
    {
        $query = Konsultasi::with(['orangTua.user', 'balita', 'bidan'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $konsultasi = $query->paginate(10)->withQueryString();

        return view('admin.konsultasi.index', compact('konsultasi'));
    }

    public function show(Konsultasi $konsultasi): View
    {
        $konsultasi->load(['orangTua.user', 'balita', 'bidan']);

        return view('admin.konsultasi.show', compact('konsultasi'));
    }

    public function jawab(JawabKonsultasiRequest $request, Konsultasi $konsultasi): RedirectResponse
    {
        if (! $konsultasi->isBelumDijawab()) {
            return redirect()->route('admin.konsultasi.show', $konsultasi)
                ->with('gagal', 'Pertanyaan ini sudah dijawab dan ditutup.');
        }

        $konsultasi->update([
            'jawaban' => $request->validated('jawaban'),
            'status' => Konsultasi::STATUS_DITUTUP,
            'dijawab_oleh' => $request->user()->id,
        ]);

        return redirect()->route('admin.konsultasi.show', $konsultasi)
            ->with('sukses', 'Jawaban bidan berhasil disimpan dan pertanyaan ditutup.');
    }
}
