<?php

namespace Tests\Feature;

use App\Models\InventarisAlat;
use App\Models\Posyandu;
use App\Models\User;
use App\Support\Navigasi;
use App\Support\RingkasanDashboard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Dashboard admin, kader, dan orang tua (FR-10, PSKC-35).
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

    public function test_grafik_tren_pemeriksaan_memakai_chart_js(): void
    {
        $melati = Posyandu::factory()->create();
        $kader = $this->kader($melati);
        $balita = $this->balita($melati);
        $this->pemeriksaan($balita, $kader['kader_id'], today()->toDateString(), 'Gizi baik');
        $this->pemeriksaan($balita, $kader['kader_id'], today()->subMonths(2)->toDateString(), 'Gizi baik');
        $this->pemeriksaan($balita, $kader['kader_id'], today()->subMonths(7)->toDateString(), 'Gizi baik');

        $respons = $this->actingAs($kader['user'])
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('id="grafik-pemeriksaan"', false)
            ->assertSee('chart.js@4.4.1', false);

        $tren = $respons->viewData('ringkasan')['tren_pemeriksaan'];

        $this->assertCount(6, $tren, 'Tren selalu enam bulan, termasuk bulan tanpa pemeriksaan.');
        $this->assertSame(1, $tren[5]['jumlah'], 'Bulan berjalan.');
        $this->assertSame(1, $tren[3]['jumlah'], 'Dua bulan lalu.');
        $this->assertSame(2, array_sum(array_column($tren, 'jumlah')), 'Pemeriksaan tujuh bulan lalu tidak dihitung.');
    }

    public function test_kategori_gizi_diambil_dari_bb_tb_lalu_bb_u(): void
    {
        $this->assertSame('Gizi kurang', RingkasanDashboard::kategoriGizi('BB/U: Gizi baik; TB/U: Pendek; BB/TB: Gizi kurang'));
        $this->assertSame('Gizi buruk', RingkasanDashboard::kategoriGizi('BB/U: Gizi buruk; TB/U: Normal'));
        $this->assertSame('Gizi baik', RingkasanDashboard::kategoriGizi('Gizi baik'));
        $this->assertSame('Risiko gizi lebih', RingkasanDashboard::kategoriGizi('BB/U: Gizi baik; BB/TB: Risiko gizi lebih'));
        $this->assertSame('Gizi lebih', RingkasanDashboard::kategoriGizi('BB/U: Gizi baik; BB/TB: Gizi lebih'));
        $this->assertSame('Belum dihitung', RingkasanDashboard::kategoriGizi('Belum dapat dihitung'));
        $this->assertSame('Belum dihitung', RingkasanDashboard::kategoriGizi(null));
    }

    public function test_sapaan_mempertahankan_gelar_beserta_nama(): void
    {
        $this->assertSame('Ibu Siti', RingkasanDashboard::sapaan('Ibu Siti Aminah'));
        $this->assertSame('Bidan Puskesmas', RingkasanDashboard::sapaan('Bidan Puskesmas'));
        $this->assertSame('Rina', RingkasanDashboard::sapaan('Rina Marlina'));
        $this->assertSame('Ibu', RingkasanDashboard::sapaan('Ibu'));
    }

    public function test_ringkasan_admin_menghitung_balita_baru_dan_pemeriksaan_bulan_ini(): void
    {
        $posyandu = Posyandu::factory()->create();
        $kaderId = $this->kader($posyandu)['kader_id'];
        $balitaLama = $this->balita($posyandu);
        $balitaBaru = $this->balita($posyandu);
        DB::table('balita')->where('id', $balitaLama)->update(['created_at' => now()->subMonths(3)]);
        DB::table('balita')->where('id', $balitaBaru)->update(['created_at' => now()]);

        $this->pemeriksaan($balitaLama, $kaderId, today()->toDateString(), 'BB/U: Gizi kurang; BB/TB: Gizi kurang');
        $this->pemeriksaan($balitaLama, $kaderId, today()->toDateString(), 'BB/U: Gizi kurang; BB/TB: Gizi kurang');
        $this->pemeriksaan($balitaBaru, $kaderId, today()->subMonth()->startOfMonth()->toDateString(), 'BB/TB: Gizi baik');

        $ringkasan = $this->actingAs($this->pengguna(Navigasi::ROLE_ADMIN))
            ->get(route('dashboard'))->assertOk()->viewData('ringkasan');

        $this->assertSame(1, $ringkasan['balita_baru_bulan_ini']);
        $this->assertSame(1, $ringkasan['jumlah_diperiksa_bulan_ini'], 'Satu balita diperiksa dua kali tetap dihitung satu.');
        $this->assertSame(1, $ringkasan['jumlah_gizi_kurang_buruk']);
    }

    public function test_ringkasan_kader_menghitung_tugas_posyandunya(): void
    {
        $melati = Posyandu::factory()->create();
        $mawar = Posyandu::factory()->create();
        $kader = $this->kader($melati);
        $diperiksa = $this->balita($melati);
        $belumDiperiksa = $this->balita($melati);
        $balitaMawar = $this->balita($mawar);

        $this->pemeriksaan($diperiksa, $kader['kader_id'], today()->toDateString(), 'Gizi baik');
        $this->pemeriksaan($belumDiperiksa, $kader['kader_id'], today()->subMonths(2)->toDateString(), 'Gizi kurang');
        $pemeriksaanId = DB::table('pemeriksaan')->where('balita_id', $belumDiperiksa)->value('id');

        DB::table('rujukan')->insert([
            ['balita_id' => $belumDiperiksa, 'pemeriksaan_id' => $pemeriksaanId, 'kader_id' => $kader['kader_id'], 'alasan' => 'Gizi kurang', 'status' => 'menunggu'],
            ['balita_id' => $belumDiperiksa, 'pemeriksaan_id' => $pemeriksaanId, 'kader_id' => $kader['kader_id'], 'alasan' => 'Sudah ditangani', 'status' => 'diterima'],
        ]);

        $this->jadwal($melati, today()->addDays(2), 'Penimbangan');
        $this->jadwal($melati, today()->addDays(20), 'Imunisasi bulan depan');
        $this->jadwal($mawar, today()->addDays(2), 'Penimbangan Mawar');

        $jadwalId = DB::table('jadwal_posyandu')->where('kegiatan', 'Penimbangan')->value('id');
        $orangTuaId = DB::table('balita')->where('id', $diperiksa)->value('orang_tua_id');
        DB::table('rsvp')->insert([
            ['jadwal_id' => $jadwalId, 'balita_id' => $diperiksa, 'orang_tua_id' => $orangTuaId, 'status' => 'hadir'],
            ['jadwal_id' => $jadwalId, 'balita_id' => $belumDiperiksa, 'orang_tua_id' => $orangTuaId, 'status' => 'tidak_hadir'],
        ]);

        $respons = $this->actingAs($kader['user'])->get(route('dashboard'))->assertOk();
        $ringkasan = $respons->viewData('ringkasan');

        $this->assertSame(2, $ringkasan['jumlah_balita']);
        $this->assertSame(1, $ringkasan['jumlah_belum_diperiksa_bulan_ini']);
        $this->assertSame(1, $ringkasan['jumlah_jadwal_minggu_ini']);
        $this->assertSame(1, $ringkasan['jumlah_rujukan_aktif']);
        $this->assertSame(1, (int) $ringkasan['jadwal_terdekat'][0]->jumlah_hadir);
        $respons->assertSee('1 balita hadir')->assertDontSee('Penimbangan Mawar');
        $this->assertNotNull($balitaMawar);
    }

    /**
     * Buat orang tua beserta akun loginnya; kembalikan [user, orang_tua_id].
     *
     * @return array{0: User, 1: int}
     */
    private function orangTua(Posyandu $posyandu, string $status = 'terverifikasi'): array
    {
        $user = $this->pengguna(Navigasi::ROLE_ORANG_TUA);
        $orangTuaId = DB::table('orang_tua')->insertGetId([
            'user_id' => $user->id, 'posyandu_id' => $posyandu->id, 'status_verifikasi' => $status,
        ]);

        return [$user, $orangTuaId];
    }

    private function anak(int $orangTuaId, Posyandu $posyandu, string $nama, string $tglLahir): int
    {
        return DB::table('balita')->insertGetId([
            'orang_tua_id' => $orangTuaId, 'posyandu_id' => $posyandu->id, 'nama' => $nama,
            'tgl_lahir' => $tglLahir, 'jenis_kelamin' => 'P', 'status' => 'aktif',
        ]);
    }

    public function test_orang_tua_melihat_ringkasan_anaknya_sendiri(): void
    {
        $posyandu = Posyandu::factory()->create();
        $kaderId = $this->kader($posyandu)['kader_id'];
        [$user, $orangTuaId] = $this->orangTua($posyandu);
        [, $orangTuaLain] = $this->orangTua($posyandu);

        $aisyah = $this->anak($orangTuaId, $posyandu, 'Aisyah', today()->subMonths(10)->toDateString());
        $tetangga = $this->anak($orangTuaLain, $posyandu, 'Anak Tetangga', today()->subMonths(10)->toDateString());

        $this->pemeriksaan($aisyah, $kaderId, today()->subDays(3)->toDateString(), 'BB/U: Gizi baik; BB/TB: Gizi baik');
        $this->pemeriksaan($tetangga, $kaderId, today()->toDateString(), 'BB/TB: Gizi buruk', true);

        DB::table('konsultasi')->insert([
            ['orang_tua_id' => $orangTuaId, 'judul' => 'Demam', 'pertanyaan' => '?', 'status' => 'menunggu'],
            ['orang_tua_id' => $orangTuaId, 'judul' => 'MPASI', 'pertanyaan' => '?', 'status' => 'dijawab'],
            ['orang_tua_id' => $orangTuaLain, 'judul' => 'Lain', 'pertanyaan' => '?', 'status' => 'menunggu'],
        ]);

        $respons = $this->actingAs($user)->get(route('dashboard'))->assertOk()
            ->assertSee('Aisyah')
            ->assertDontSee('Anak Tetangga')
            ->assertSee('bukan diagnosis medis');

        $ringkasan = $respons->viewData('ringkasan');

        $this->assertCount(1, $ringkasan['anak']);
        $this->assertSame('Gizi baik', $ringkasan['pemeriksaan_terakhir']->kategori);
        $this->assertSame('Aisyah', $ringkasan['pemeriksaan_terakhir']->nama);
        $this->assertSame(1, $ringkasan['jumlah_konsultasi_menunggu']);
    }

    public function test_imunisasi_berikut_mendahulukan_yang_terlambat(): void
    {
        $posyandu = Posyandu::factory()->create();
        $kaderId = $this->kader($posyandu)['kader_id'];
        [$user, $orangTuaId] = $this->orangTua($posyandu);
        $balita = $this->anak($orangTuaId, $posyandu, 'Bima', today()->subMonths(5)->toDateString());

        $hb0 = DB::table('jenis_vaksin')->insertGetId(['nama' => 'HB0', 'dosis_ke' => 1, 'usia_pemberian_bulan' => 0, 'aktif' => true]);
        DB::table('jenis_vaksin')->insert([
            ['nama' => 'Polio', 'dosis_ke' => 2, 'usia_pemberian_bulan' => 3, 'aktif' => true],
            ['nama' => 'Campak', 'dosis_ke' => 1, 'usia_pemberian_bulan' => 9, 'aktif' => true],
            ['nama' => 'Vaksin Nonaktif', 'dosis_ke' => 1, 'usia_pemberian_bulan' => 1, 'aktif' => false],
        ]);
        DB::table('imunisasi')->insert(['balita_id' => $balita, 'jenis_vaksin_id' => $hb0, 'kader_id' => $kaderId, 'tanggal' => today()->subMonths(5)->toDateString()]);

        $berikut = $this->actingAs($user)->get(route('dashboard'))->assertOk()->viewData('ringkasan')['imunisasi_berikut'];

        $this->assertSame('Polio (dosis 2)', $berikut->vaksin);
        $this->assertTrue($berikut->terlambat);

        DB::table('imunisasi')->insert(['balita_id' => $balita, 'jenis_vaksin_id' => DB::table('jenis_vaksin')->where('nama', 'Polio')->value('id'), 'kader_id' => $kaderId, 'tanggal' => today()->toDateString()]);

        $berikut = $this->get(route('dashboard'))->viewData('ringkasan')['imunisasi_berikut'];

        $this->assertSame('Campak', $berikut->vaksin);
        $this->assertFalse($berikut->terlambat);
    }

    public function test_orang_tua_tanpa_profil_melihat_pesan_lengkapi_profil(): void
    {
        $this->actingAs($this->pengguna(Navigasi::ROLE_ORANG_TUA))
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Profil orang tua Anda belum terdaftar.')
            ->assertViewHas('ringkasan', null);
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

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }
}
