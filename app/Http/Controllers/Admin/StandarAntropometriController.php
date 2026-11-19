<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStandarAntropometriRequest;
use App\Http\Requests\UpdateStandarAntropometriRequest;
use App\Models\StandarAntropometri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PBI-07 Kelola Standar Antropometri (PSKC-7).
 *
 * Akses:
 *   - admin: CRUD (tambah manual atau impor CSV, lihat, ubah, hapus)
 *
 * TODO: Pasang middleware auth + role admin setelah autentikasi (FR-08) selesai.
 */
class StandarAntropometriController extends Controller
{
    /**
     * Daftar acuan per indeks dan jenis kelamin.
     */
    public function index(Request $request): View
    {
        $indeks = $request->string('indeks')->trim()->toString() ?: null;
        $jk = $request->string('jenis_kelamin')->trim()->toString() ?: null;

        $query = StandarAntropometri::query()
            ->when($indeks, fn ($q) => $q->untukIndeks($indeks))
            ->when($jk, fn ($q) => $q->untukJenisKelamin($jk))
            ->orderBy('indeks')
            ->orderBy('jenis_kelamin')
            ->orderBy('umur_bulan')
            ->orderBy('tinggi_cm');

        $data = $query->paginate(20)->withQueryString();

        return view('admin.antropometri.index', [
            'data' => $data,
            'indeksAktif' => $indeks,
            'jkAktif' => $jk,
        ]);
    }

    public function create(): View
    {
        return view('admin.antropometri.create');
    }

    public function store(StoreStandarAntropometriRequest $request): RedirectResponse
    {
        StandarAntropometri::create($request->validated());

        return redirect()
            ->route('admin.antropometri.index')
            ->with('sukses', 'Baris standar antropometri berhasil ditambahkan.');
    }

    public function edit(StandarAntropometri $antropometri): View
    {
        return view('admin.antropometri.edit', [
            'standar' => $antropometri,
        ]);
    }

    public function update(UpdateStandarAntropometriRequest $request, StandarAntropometri $antropometri): RedirectResponse
    {
        $antropometri->update($request->validated());

        return redirect()
            ->route('admin.antropometri.index')
            ->with('sukses', 'Baris standar antropometri berhasil diperbarui.');
    }

    public function destroy(StandarAntropometri $antropometri): RedirectResponse
    {
        $antropometri->delete();

        return redirect()
            ->route('admin.antropometri.index')
            ->with('sukses', 'Baris standar antropometri berhasil dihapus.');
    }

    /**
     * Form impor CSV.
     */
    public function formImpor(): View
    {
        return view('admin.antropometri.impor');
    }

    /**
     * Proses impor CSV.
     */
    public function impor(Request $request): RedirectResponse
    {
        $request->validate([
            'file_csv' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
            'indeks' => ['required', 'in:'.implode(',', StandarAntropometri::INDEKS)],
            'jenis_kelamin' => ['required', 'in:'.implode(',', StandarAntropometri::JENIS_KELAMIN)],
        ], [
            'file_csv.required' => 'File CSV wajib diunggah.',
            'file_csv.mimes' => 'File harus berformat CSV.',
            'file_csv.max' => 'Ukuran file maksimal 2 MB.',
            'indeks.required' => 'Indeks wajib dipilih.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
        ]);

        $indeks = $request->input('indeks');
        $jk = $request->input('jenis_kelamin');

        $file = $request->file('file_csv');
        $handle = fopen($file->getRealPath(), 'r');

        if (! $handle) {
            return redirect()
                ->route('admin.antropometri.impor')
                ->with('gagal', 'Gagal membaca file CSV.');
        }

        // Lewati baris header
        fgetcsv($handle);

        $berhasil = 0;
        $gagal = 0;

        while (($baris = fgetcsv($handle)) !== false) {
            if (count($baris) < 8) {
                $gagal++;

                continue;
            }

            $kunci = $indeks === 'BB/TB' ? 'tinggi_cm' : 'umur_bulan';
            $nilaiKunci = (float) $baris[0];

            $dataBaris = [
                'indeks' => $indeks,
                'jenis_kelamin' => $jk,
                $kunci => $nilaiKunci,
                'sd_min3' => (float) $baris[1],
                'sd_min2' => (float) $baris[2],
                'sd_min1' => (float) $baris[3],
                'median' => (float) $baris[4],
                'sd_plus1' => (float) $baris[5],
                'sd_plus2' => (float) $baris[6],
                'sd_plus3' => (float) $baris[7],
            ];

            if (! StandarAntropometri::sdBerurutan($dataBaris)) {
                $gagal++;

                continue;
            }

            StandarAntropometri::updateOrCreate(
                ['indeks' => $indeks, 'jenis_kelamin' => $jk, $kunci => $nilaiKunci],
                $dataBaris
            );

            $berhasil++;
        }

        fclose($handle);

        $pesan = "Impor selesai: {$berhasil} baris berhasil.";
        if ($gagal > 0) {
            $pesan .= " {$gagal} baris dilewati karena tidak valid.";
        }

        return redirect()
            ->route('admin.antropometri.index')
            ->with('sukses', $pesan);
    }
}
