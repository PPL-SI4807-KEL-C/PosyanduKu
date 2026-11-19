<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Imunisasi;
use App\Models\JenisVaksin;
use App\Models\Kader;
use Illuminate\Http\Request;

class ImunisasiController extends Controller
{
    // TODO: Tambahkan middleware('auth') dan cek role kader/orang_tua setelah fitur auth dipasang

    /**
     * Daftar catatan imunisasi.
     * Kader melihat imunisasi di posyandunya, orang tua melihat imunisasi anaknya.
     */
    public function index(Request $request)
    {
        $query = Imunisasi::with(['balita', 'jenisVaksin', 'kader.user']);

        // Filter berdasarkan balita
        if ($request->filled('balita_id')) {
            $query->where('balita_id', $request->balita_id);
        }

        // Filter berdasarkan posyandu (melalui balita)
        if ($request->filled('posyandu_id')) {
            $query->whereHas('balita', function ($q) use ($request) {
                $q->where('posyandu_id', $request->posyandu_id);
            });
        }

        $imunisasi = $query->orderByDesc('tanggal')->paginate(15);

        $daftarBalita = Balita::where('status', 'aktif')->orderBy('nama')->get();

        return view('imunisasi.index', compact('imunisasi', 'daftarBalita'));
    }

    /**
     * Form catat imunisasi baru.
     */
    public function create(Request $request)
    {
        $daftarBalita   = Balita::where('status', 'aktif')->orderBy('nama')->get();
        $daftarVaksin   = JenisVaksin::where('aktif', true)
                                     ->orderBy('usia_pemberian_bulan')
                                     ->orderBy('nama')
                                     ->get();
        $daftarKader    = Kader::with('user')->get();

        $selectedBalita = $request->query('balita_id');

        return view('imunisasi.create', compact('daftarBalita', 'daftarVaksin', 'daftarKader', 'selectedBalita'));
    }

    /**
     * Simpan catatan imunisasi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'balita_id'        => 'required|exists:balita,id',
            'jenis_vaksin_id'  => 'required|exists:jenis_vaksin,id',
            'kader_id'         => 'required|exists:kader,id',
            'tanggal'          => 'required|date|before_or_equal:today',
        ]);

        // Validasi unique: satu balita hanya boleh 1x per jenis vaksin
        $exists = Imunisasi::where('balita_id', $validated['balita_id'])
                           ->where('jenis_vaksin_id', $validated['jenis_vaksin_id'])
                           ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'jenis_vaksin_id' => 'Balita ini sudah menerima jenis vaksin tersebut.',
            ]);
        }

        Imunisasi::create($validated);

        return redirect()->route('imunisasi.index')
                         ->with('success', 'Catatan imunisasi berhasil disimpan.');
    }

    /**
     * Detail imunisasi balita (riwayat + jadwal berikutnya).
     */
    public function show(Imunisasi $imunisasi)
    {
        $imunisasi->load(['balita', 'jenisVaksin', 'kader.user']);

        $balita = $imunisasi->balita;

        // Ambil semua imunisasi balita ini
        $riwayat = Imunisasi::with('jenisVaksin')
                            ->where('balita_id', $balita->id)
                            ->orderBy('tanggal')
                            ->get();

        // Hitung jadwal imunisasi berikutnya
        $semuaVaksin    = JenisVaksin::where('aktif', true)
                                     ->orderBy('usia_pemberian_bulan')
                                     ->get();
        $vaksinSudah    = $riwayat->pluck('jenis_vaksin_id')->toArray();
        $jadwalBerikut  = [];

        foreach ($semuaVaksin as $vaksin) {
            if (!in_array($vaksin->id, $vaksinSudah)) {
                $tglPemberian = $balita->tgl_lahir->copy()->addMonths($vaksin->usia_pemberian_bulan);
                $jadwalBerikut[] = (object) [
                    'vaksin'          => $vaksin,
                    'tanggal_target'  => $tglPemberian,
                    'terlambat'       => $tglPemberian->isPast(),
                ];
            }
        }

        return view('imunisasi.show', compact('imunisasi', 'balita', 'riwayat', 'jadwalBerikut'));
    }

    /**
     * Form edit catatan imunisasi.
     */
    public function edit(Imunisasi $imunisasi)
    {
        $imunisasi->load(['balita', 'jenisVaksin', 'kader']);

        $daftarBalita   = Balita::where('status', 'aktif')->orderBy('nama')->get();
        $daftarVaksin   = JenisVaksin::where('aktif', true)
                                     ->orderBy('usia_pemberian_bulan')
                                     ->orderBy('nama')
                                     ->get();
        $daftarKader    = Kader::with('user')->get();

        return view('imunisasi.edit', compact('imunisasi', 'daftarBalita', 'daftarVaksin', 'daftarKader'));
    }

    /**
     * Update catatan imunisasi.
     */
    public function update(Request $request, Imunisasi $imunisasi)
    {
        $validated = $request->validate([
            'balita_id'        => 'required|exists:balita,id',
            'jenis_vaksin_id'  => 'required|exists:jenis_vaksin,id',
            'kader_id'         => 'required|exists:kader,id',
            'tanggal'          => 'required|date|before_or_equal:today',
        ]);

        // Validasi unique kecuali record saat ini
        $exists = Imunisasi::where('balita_id', $validated['balita_id'])
                           ->where('jenis_vaksin_id', $validated['jenis_vaksin_id'])
                           ->where('id', '!=', $imunisasi->id)
                           ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'jenis_vaksin_id' => 'Balita ini sudah menerima jenis vaksin tersebut.',
            ]);
        }

        $imunisasi->update($validated);

        return redirect()->route('imunisasi.index')
                         ->with('success', 'Catatan imunisasi berhasil diperbarui.');
    }

    /**
     * Hapus catatan imunisasi.
     */
    public function destroy(Imunisasi $imunisasi)
    {
        $imunisasi->delete();

        return redirect()->route('imunisasi.index')
                         ->with('success', 'Catatan imunisasi berhasil dihapus.');
    }
}
