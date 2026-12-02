<?php

namespace Tests\Feature;

use App\Models\InventarisAlat;
use App\Models\Posyandu;
use App\Models\User;
use App\Support\Navigasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Dashboard admin dan kader (FR-10, PSKC-35).
 */
class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function pengguna(string $role): User
    {
        return User::factory()->create(['role' => $role, 'aktif' => true]);
    }

    /**
     * @return array{user: User, kader_id: int}
     */
    private function kader(Posyandu $posyandu): array
    {
        $user = $this->pengguna(Navigasi::ROLE_KADER);
        $kaderId = DB::table('kader')->insertGetId([
            'user_id' => $user->id, 'posyandu_id' => $posyandu->id, 'telepon' => '0812',
        ]);

        return ['user' => $user, 'kader_id' => $kaderId];
    }

    private function balita(Posyandu $posyandu, string $status = 'aktif', ?string $deletedAt = null): int
    {
        $orangTuaId = DB::table('orang_tua')->insertGetId([
            'user_id' => $this->pengguna(Navigasi::ROLE_ORANG_TUA)->id,
            'posyandu_id' => $posyandu->id,
        ]);

        return DB::table('balita')->insertGetId([
            'orang_tua_id' => $orangTuaId, 'posyandu_id' => $posyandu->id, 'nama' => 'Balita',
            'tgl_lahir' => '2025-01-01', 'jenis_kelamin' => 'L', 'status' => $status, 'deleted_at' => $deletedAt,
        ]);
    }

    private function pemeriksaan(int $balitaId, int $kaderId, string $tanggal, string $statusGizi, bool $stunting = false, ?string $deletedAt = null): void
    {
        DB::table('pemeriksaan')->insert([
            'balita_id' => $balitaId, 'kader_id' => $kaderId, 'tanggal' => $tanggal, 'umur_bulan' => 12,
            'berat' => 9, 'tinggi' => 75, 'status_gizi' => $statusGizi, 'berisiko_stunting' => $stunting,
            'deleted_at' => $deletedAt,
        ]);
    }

    private function jadwal(Posyandu $posyandu, Carbon $tanggal, string $kegiatan, string $status = 'dijadwalkan'): void
    {
        DB::table('jadwal_posyandu')->insert([
            'posyandu_id' => $posyandu->id, 'tanggal' => $tanggal->toDateString(), 'jam' => '08:00:00',
            'lokasi' => 'Balai Warga', 'kegiatan' => $kegiatan, 'status' => $status,
        ]);
    }

    public function test_admin_melihat_ringkasan_semua_posyandu(): void
    {
        $melati = Posyandu::factory()->create();
        $mawar = Posyandu::factory()->create();
        Posyandu::factory()->nonaktif()->create();
        $this->balita($melati);
        $this->balita($mawar);
        $this->balita($mawar, 'arsip');
        $this->balita($mawar, 'aktif', now()->toDateTimeString());

        $ringkasan = $this->actingAs($this->pengguna(Navigasi::ROLE_ADMIN))
            ->get(route('dashboard'))
            ->assertOk()
            ->viewData('ringkasan');

        $this->assertSame(2, $ringkasan['jumlah_balita'], 'Balita arsip dan yang dihapus tidak dihitung.');
        $this->assertSame(2, $ringkasan['jumlah_posyandu_aktif']);
    }

    public function test_kader_hanya_melihat_ringkasan_posyandunya(): void
    {
        $melati = Posyandu::factory()->create();
        $mawar = Posyandu::factory()->create();
        $kader = $this->kader($melati);
        $this->balita($melati);
        $this->balita($mawar);
        $this->balita($mawar);
        $this->jadwal($mawar, today()->addDay(), 'Penimbangan Mawar');

        $response = $this->actingAs($kader['user'])->get(route('dashboard'));

        $response->assertOk()
            ->assertSee($melati->nama)
            ->assertDontSee('Penimbangan Mawar');
        $this->assertSame(1, $response->viewData('ringkasan')['jumlah_balita']);
    }

    public function test_jumlah_alat_perlu_perhatian_sesuai_posyandu(): void
    {
        $melati = Posyandu::factory()->create();
        $mawar = Posyandu::factory()->create();
        InventarisAlat::factory()->for($melati)->create();
        InventarisAlat::factory()->for($melati)->rusak()->create();
        InventarisAlat::factory()->for($mawar)->kalibrasiKedaluwarsa()->create();

        $ringkasanKader = $this->actingAs($this->kader($melati)['user'])
            ->get(route('dashboard'))->assertOk()->viewData('ringkasan');

        $this->assertSame(2, $ringkasanKader['jumlah_alat']);
        $this->assertSame(1, $ringkasanKader['jumlah_alat_perlu_perhatian']);

        $ringkasanAdmin = $this->actingAs($this->pengguna(Navigasi::ROLE_ADMIN))
            ->get(route('dashboard'))->assertOk()->viewData('ringkasan');

        $this->assertSame(3, $ringkasanAdmin['jumlah_alat']);
        $this->assertSame(2, $ringkasanAdmin['jumlah_alat_perlu_perhatian']);
    }

    public function test_grafik_status_gizi_memakai_chart_js(): void
    {
        $melati = Posyandu::factory()->create();
        $kader = $this->kader($melati);
        $this->pemeriksaan($this->balita($melati), $kader['kader_id'], today()->toDateString(), 'Gizi baik');

        $this->actingAs($kader['user'])
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('id="grafik-status-gizi"', false)
            ->assertSee('chart.js@4.4.1', false);
    }

    public function test_status_gizi_dihitung_dari_pemeriksaan_terakhir_setiap_balita(): void
    {
        $posyandu = Posyandu::factory()->create();
        $kaderId = $this->kader($posyandu)['kader_id'];
        $balitaA = $this->balita($posyandu);
        $balitaB = $this->balita($posyandu);
        $this->pemeriksaan($balitaA, $kaderId, '2026-08-01', 'Gizi kurang', true);
        $this->pemeriksaan($balitaA, $kaderId, '2026-09-01', 'Gizi baik');
        $this->pemeriksaan($balitaA, $kaderId, '2026-10-01', 'Gizi buruk', true, now()->toDateTimeString());
        $this->pemeriksaan($balitaB, $kaderId, '2026-10-01', 'Gizi kurang', true);

        $ringkasan = $this->actingAs($this->pengguna(Navigasi::ROLE_ADMIN))
            ->get(route('dashboard'))->assertOk()->viewData('ringkasan');

        $this->assertSame(2, $ringkasan['jumlah_balita_diperiksa']);
        $this->assertSame(1, $ringkasan['jumlah_berisiko_stunting']);
        $this->assertEqualsCanonicalizing([
            ['status' => 'Gizi baik', 'jumlah' => 1, 'persen' => 50.0],
            ['status' => 'Gizi kurang', 'jumlah' => 1, 'persen' => 50.0],
        ], $ringkasan['status_gizi']);
    }

    public function test_jadwal_terdekat_tidak_memuat_jadwal_lampau_atau_dibatalkan(): void
    {
        $posyandu = Posyandu::factory()->create();
        $this->jadwal($posyandu, today()->addDays(3), 'Imunisasi');
        $this->jadwal($posyandu, today()->addDay(), 'Penimbangan');
        $this->jadwal($posyandu, today()->subDay(), 'Kegiatan kemarin');
        $this->jadwal($posyandu, today()->addDays(2), 'Kegiatan batal', 'dibatalkan');

        $jadwal = $this->actingAs($this->pengguna(Navigasi::ROLE_ADMIN))
            ->get(route('dashboard'))->assertOk()->viewData('ringkasan')['jadwal_terdekat'];

        $this->assertSame(['Penimbangan', 'Imunisasi'], array_column($jadwal, 'kegiatan'));
    }

    public function test_orang_tua_tidak_dapat_membuka_dashboard(): void
    {
        $this->actingAs($this->pengguna(Navigasi::ROLE_ORANG_TUA))
            ->get(route('dashboard'))
            ->assertForbidden();
    }
}
