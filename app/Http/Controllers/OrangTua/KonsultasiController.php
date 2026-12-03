<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKonsultasiRequest;
use App\Http\Requests\UpdateKonsultasiRequest;
use App\Models\Balita;
use App\Models\Konsultasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KonsultasiController extends Controller
{
    public function index(Request $request): View
    {
        $orangTua = $request->user()->orangTua;
        $konsultasi = Konsultasi::query()
            ->when(
                $orangTua,
                fn ($query) => $query->where('orang_tua_id', $orangTua->id),
                fn ($query) => $query->whereRaw('1 = 0')
            )
            ->with(['balita', 'bidan'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orang_tua.konsultasi.index', compact('konsultasi'));
    }

    public function create(Request $request): View
    {
        $orangTua = $request->user()->orangTua;
        abort_if(! $orangTua, 403, 'Data profil orang tua Anda belum terdaftar.');

        $balita = Balita::where('orang_tua_id', $orangTua->id)
            ->where('status', Balita::STATUS_AKTIF)
            ->orderBy('nama')
            ->get();

        return view('orang_tua.konsultasi.create', compact('balita'));
    }

    public function store(StoreKonsultasiRequest $request): RedirectResponse
    {
        $orangTua = $request->user()->orangTua;
        abort_if(! $orangTua, 403, 'Data profil orang tua Anda belum terdaftar.');

        Konsultasi::create([
            ...$request->validated(),
            'orang_tua_id' => $orangTua->id,
            'status' => Konsultasi::STATUS_MENUNGGU,
        ]);

        return redirect()->route('orang-tua.konsultasi.index')
            ->with('sukses', 'Pertanyaan konsultasi berhasil dikirim.');
    }

    public function show(Request $request, Konsultasi $konsultasi): View
    {
        $this->pastikanMilikSendiri($request, $konsultasi);
        $konsultasi->load(['balita', 'bidan']);

        return view('orang_tua.konsultasi.show', compact('konsultasi'));
    }

    public function edit(Request $request, Konsultasi $konsultasi): View|RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $konsultasi);

        if (! $konsultasi->isBelumDijawab()) {
            return redirect()->route('orang-tua.konsultasi.show', $konsultasi)
                ->with('gagal', 'Pertanyaan yang sudah dijawab tidak dapat diubah.');
        }

        $orangTua = $request->user()->orangTua;
        $balita = Balita::where('orang_tua_id', $orangTua->id)
            ->where('status', Balita::STATUS_AKTIF)
            ->orderBy('nama')
            ->get();

        return view('orang_tua.konsultasi.edit', compact('konsultasi', 'balita'));
    }

    public function update(UpdateKonsultasiRequest $request, Konsultasi $konsultasi): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $konsultasi);

        if (! $konsultasi->isBelumDijawab()) {
            return redirect()->route('orang-tua.konsultasi.show', $konsultasi)
                ->with('gagal', 'Pertanyaan yang sudah dijawab tidak dapat diubah.');
        }

        $konsultasi->update($request->validated());

        return redirect()->route('orang-tua.konsultasi.show', $konsultasi)
            ->with('sukses', 'Pertanyaan konsultasi berhasil diperbarui.');
    }

    public function destroy(Request $request, Konsultasi $konsultasi): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $konsultasi);

        if (! $konsultasi->isBelumDijawab()) {
            return redirect()->route('orang-tua.konsultasi.index')
                ->with('gagal', 'Pertanyaan yang sudah dijawab tidak dapat dihapus.');
        }

        $konsultasi->delete();

        return redirect()->route('orang-tua.konsultasi.index')
            ->with('sukses', 'Pertanyaan konsultasi berhasil dihapus.');
    }

    private function pastikanMilikSendiri(Request $request, Konsultasi $konsultasi): void
    {
        abort_unless(
            $request->user()->orangTua !== null
                && (int) $konsultasi->orang_tua_id === (int) $request->user()->orangTua->id,
            403,
            'Pertanyaan ini bukan milik Anda.'
        );
    }
}
