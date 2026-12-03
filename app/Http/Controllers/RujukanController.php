<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRujukanRequest;
use App\Http\Requests\TerimaRujukanRequest;
use App\Http\Requests\TolakRujukanRequest;
use App\Http\Requests\UpdateRujukanRequest;
use App\Models\Balita;
use App\Models\Kader;
use App\Models\Pemeriksaan;
use App\Models\Rujukan;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RujukanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Rujukan::query()
            ->with(['balita.orangTua.user', 'pemeriksaan', 'kader.user', 'penanggap'])
            ->orderByDesc('created_at');

        if ($user->isKader()) {
            $kader = $this->kaderLogin($user);
            $query->whereHas('balita', fn (Builder $balita) => $balita->where('posyandu_id', $kader->posyandu_id));
        }

        return view('rujukan.index', [
            'rujukanList' => $query->paginate(10)->withQueryString(),
            'user' => $user,
        ]);
    }

    public function indexOrangTua(Request $request): View
    {
        $orangTuaId = $request->user()->orangTua?->id ?? 0;
        $rujukanList = Rujukan::query()
            ->with(['balita', 'pemeriksaan', 'kader.user', 'penanggap'])
            ->whereHas('balita', fn (Builder $balita) => $balita->where('orang_tua_id', $orangTuaId))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('rujukan.index', [
            'rujukanList' => $rujukanList,
            'user' => $request->user(),
        ]);
    }

    public function create(Request $request): View
    {
        $kader = $this->kaderLogin($request->user());
        $pemeriksaanList = Pemeriksaan::query()
            ->with('balita')
            ->where('berisiko_stunting', true)
            ->whereNotIn(
                'balita_id',
                Rujukan::query()
                    ->select('balita_id')
                    ->where('status', Rujukan::STATUS_MENUNGGU)
            )
            ->whereHas('balita', fn (Builder $balita) => $balita
                ->where('posyandu_id', $kader->posyandu_id)
                ->where('status', Balita::STATUS_AKTIF))
            ->orderByDesc('tanggal')
            ->get();

        return view('rujukan.create', ['pemeriksaanList' => $pemeriksaanList]);
    }

    public function store(StoreRujukanRequest $request): RedirectResponse
    {
        $kader = $this->kaderLogin($request->user());
        $validated = $request->validated();
        $pemeriksaan = Pemeriksaan::query()->findOrFail($validated['pemeriksaan_id']);

        $rujukan = DB::transaction(function () use ($validated, $pemeriksaan, $kader): Rujukan {
            $balita = Balita::query()
                ->whereKey($pemeriksaan->balita_id)
                ->where('posyandu_id', $kader->posyandu_id)
                ->where('status', Balita::STATUS_AKTIF)
                ->lockForUpdate()
                ->firstOrFail();

            $sudahMenunggu = Rujukan::query()
                ->where('balita_id', $balita->id)
                ->where('status', Rujukan::STATUS_MENUNGGU)
                ->exists();

            if ($sudahMenunggu) {
                throw ValidationException::withMessages([
                    'pemeriksaan_id' => 'Balita ini sudah memiliki rujukan yang masih menunggu.',
                ]);
            }

            return Rujukan::create([
                'balita_id' => $balita->id,
                'pemeriksaan_id' => $pemeriksaan->id,
                'kader_id' => $kader->id,
                'alasan' => $validated['alasan'],
                'status' => Rujukan::STATUS_MENUNGGU,
            ]);
        });

        return redirect()->route('kader.rujukan.index')
            ->with('sukses', 'Rujukan balita berhasil dibuat.');
    }

    public function show(Request $request, Rujukan $rujukan): View
    {
        $this->authorizeAccess($request->user(), $rujukan);

        return view('rujukan.show', [
            'rujukan' => $rujukan->load(['balita.orangTua.user', 'pemeriksaan', 'kader.user', 'penanggap']),
            'user' => $request->user(),
        ]);
    }

    public function showOrangTua(Request $request, Rujukan $rujukan): View
    {
        abort_unless(
            (int) $rujukan->balita?->orang_tua_id === (int) ($request->user()->orangTua?->id ?? 0),
            404
        );

        return view('rujukan.show', [
            'rujukan' => $rujukan->load(['balita', 'pemeriksaan', 'kader.user', 'penanggap']),
            'user' => $request->user(),
        ]);
    }

    public function edit(Request $request, Rujukan $rujukan): View|RedirectResponse
    {
        $this->authorizeKaderAccess($request->user(), $rujukan);

        if (! $rujukan->isMenunggu()) {
            return redirect()->route('kader.rujukan.show', $rujukan)
                ->with('error', 'Rujukan hanya dapat diubah selama statusnya menunggu.');
        }

        return view('rujukan.edit', ['rujukan' => $rujukan->load('balita')]);
    }

    public function update(UpdateRujukanRequest $request, Rujukan $rujukan): RedirectResponse
    {
        $this->authorizeKaderAccess($request->user(), $rujukan);

        $dapatDiubah = DB::transaction(function () use ($request, $rujukan): bool {
            $rujukanTerkunci = Rujukan::query()
                ->lockForUpdate()
                ->findOrFail($rujukan->id);

            if (! $rujukanTerkunci->isMenunggu()) {
                return false;
            }

            $rujukanTerkunci->update($request->validated());

            return true;
        });

        if (! $dapatDiubah) {
            return redirect()->route('kader.rujukan.show', $rujukan)
                ->with('error', 'Rujukan hanya dapat diubah selama statusnya menunggu.');
        }

        return redirect()->route('kader.rujukan.show', $rujukan)
            ->with('sukses', 'Rujukan balita berhasil diperbarui.');
    }

    public function destroy(Request $request, Rujukan $rujukan): RedirectResponse
    {
        $this->authorizeKaderAccess($request->user(), $rujukan);

        $dapatDibatalkan = DB::transaction(function () use ($rujukan): bool {
            $rujukanTerkunci = Rujukan::query()
                ->lockForUpdate()
                ->findOrFail($rujukan->id);

            if (! $rujukanTerkunci->isMenunggu()) {
                return false;
            }

            $rujukanTerkunci->update(['status' => Rujukan::STATUS_DIBATALKAN]);

            return true;
        });

        if (! $dapatDibatalkan) {
            return redirect()->route('kader.rujukan.show', $rujukan)
                ->with('error', 'Rujukan hanya dapat dibatalkan selama statusnya menunggu.');
        }

        return redirect()->route('kader.rujukan.index')
            ->with('sukses', 'Rujukan balita berhasil dibatalkan.');
    }

    public function terima(TerimaRujukanRequest $request, Rujukan $rujukan): RedirectResponse
    {
        $diterima = DB::transaction(function () use ($request, $rujukan): bool {
            $rujukanTerkunci = Rujukan::query()
                ->lockForUpdate()
                ->findOrFail($rujukan->id);

            if (! $rujukanTerkunci->isMenunggu()) {
                return false;
            }

            $rujukanTerkunci->update([
                'status' => Rujukan::STATUS_DITERIMA,
                'tanggal_penanganan' => $request->validated('tanggal_penanganan'),
                'catatan_bidan' => null,
                'ditanggapi_oleh' => $request->user()->id,
            ]);

            return true;
        });

        if (! $diterima) {
            return redirect()->route('admin.rujukan.show', $rujukan)
                ->with('error', 'Rujukan hanya dapat diterima selama statusnya menunggu.');
        }

        return redirect()->route('admin.rujukan.show', $rujukan)
            ->with('sukses', 'Rujukan balita berhasil diterima.');
    }

    public function tolak(TolakRujukanRequest $request, Rujukan $rujukan): RedirectResponse
    {
        $ditolak = DB::transaction(function () use ($request, $rujukan): bool {
            $rujukanTerkunci = Rujukan::query()
                ->lockForUpdate()
                ->findOrFail($rujukan->id);

            if (! $rujukanTerkunci->isMenunggu()) {
                return false;
            }

            $rujukanTerkunci->update([
                'status' => Rujukan::STATUS_DITOLAK,
                'tanggal_penanganan' => null,
                'catatan_bidan' => $request->validated('catatan_bidan'),
                'ditanggapi_oleh' => $request->user()->id,
            ]);

            return true;
        });

        if (! $ditolak) {
            return redirect()->route('admin.rujukan.show', $rujukan)
                ->with('error', 'Rujukan hanya dapat ditolak selama statusnya menunggu.');
        }

        return redirect()->route('admin.rujukan.show', $rujukan)
            ->with('sukses', 'Rujukan balita berhasil ditolak.');
    }

    private function kaderLogin(User $user): Kader
    {
        abort_unless($user->isKader() && $user->kader !== null, 403, 'Akun Anda belum terdaftar sebagai kader posyandu.');

        return $user->kader;
    }

    private function authorizeKaderAccess(User $user, Rujukan $rujukan): void
    {
        $kader = $this->kaderLogin($user);

        abort_unless(
            (int) $rujukan->balita?->posyandu_id === (int) $kader->posyandu_id,
            404
        );
    }

    private function authorizeAccess(User $user, Rujukan $rujukan): void
    {
        if ($user->isKader()) {
            $this->authorizeKaderAccess($user, $rujukan);
        }
    }
}
