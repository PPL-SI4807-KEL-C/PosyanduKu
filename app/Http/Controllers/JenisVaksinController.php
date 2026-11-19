<?php

namespace App\Http\Controllers;

use App\Models\JenisVaksin;
use Illuminate\Http\Request;

class JenisVaksinController extends Controller
{
    // TODO: Tambahkan middleware('auth') dan cek role admin setelah fitur auth dipasang

    /**
     * Tampilkan daftar jenis vaksin.
     */
    public function index(Request $request)
    {
        $query = JenisVaksin::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $vaksin = $query->orderBy('usia_pemberian_bulan')
                        ->orderBy('nama')
                        ->orderBy('dosis_ke')
                        ->paginate(15);

        return view('vaksin.index', compact('vaksin'));
    }

    /**
     * Form tambah jenis vaksin baru.
     */
    public function create()
    {
        return view('vaksin.create');
    }

    /**
     * Simpan jenis vaksin baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'                  => 'required|string|max:100',
            'dosis_ke'              => 'required|integer|min:1',
            'usia_pemberian_bulan'  => 'required|integer|min:0',
        ]);

        // Validasi unique [nama, dosis_ke]
        $exists = JenisVaksin::where('nama', $validated['nama'])
                             ->where('dosis_ke', $validated['dosis_ke'])
                             ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'nama' => 'Kombinasi nama vaksin dan dosis ke sudah ada.',
            ]);
        }

        JenisVaksin::create($validated);

        return redirect()->route('vaksin.index')
                         ->with('success', 'Jenis vaksin berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail jenis vaksin (redirect ke index).
     */
    public function show(JenisVaksin $vaksin)
    {
        return redirect()->route('vaksin.index');
    }

    /**
     * Form edit jenis vaksin.
     */
    public function edit(JenisVaksin $vaksin)
    {
        return view('vaksin.edit', compact('vaksin'));
    }

    /**
     * Update data jenis vaksin.
     */
    public function update(Request $request, JenisVaksin $vaksin)
    {
        $validated = $request->validate([
            'nama'                  => 'required|string|max:100',
            'dosis_ke'              => 'required|integer|min:1',
            'usia_pemberian_bulan'  => 'required|integer|min:0',
        ]);

        // Validasi unique [nama, dosis_ke] kecuali record saat ini
        $exists = JenisVaksin::where('nama', $validated['nama'])
                             ->where('dosis_ke', $validated['dosis_ke'])
                             ->where('id', '!=', $vaksin->id)
                             ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'nama' => 'Kombinasi nama vaksin dan dosis ke sudah ada.',
            ]);
        }

        $vaksin->update($validated);

        return redirect()->route('vaksin.index')
                         ->with('success', 'Jenis vaksin berhasil diperbarui.');
    }

    /**
     * Toggle status aktif/nonaktif jenis vaksin (soft delete alternative).
     */
    public function toggle(JenisVaksin $vaksin)
    {
        $vaksin->update(['aktif' => !$vaksin->aktif]);

        $status = $vaksin->aktif ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('vaksin.index')
                         ->with('success', "Jenis vaksin berhasil {$status}.");
    }

    /**
     * Hapus jenis vaksin (soft toggle, bukan hard delete).
     */
    public function destroy(JenisVaksin $vaksin)
    {
        // Cek apakah ada catatan imunisasi terkait
        if ($vaksin->imunisasi()->exists()) {
            return redirect()->route('vaksin.index')
                             ->with('error', 'Jenis vaksin tidak bisa dihapus karena sudah digunakan dalam catatan imunisasi. Gunakan toggle nonaktif sebagai gantinya.');
        }

        $vaksin->delete();

        return redirect()->route('vaksin.index')
                         ->with('success', 'Jenis vaksin berhasil dihapus.');
    }
}
