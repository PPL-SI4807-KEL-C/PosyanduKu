<?php

namespace Tests\Feature;

use App\Models\SkriningKpsp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * PBI-20 Kelola Skrining Perkembangan Anak / KPSP (PSKC-20).
 *
 * Balita dan Kader belum memiliki Eloquent Model sendiri (PBI-05 & PBI-02 milik
 * anggota lain), sehingga data prasyarat dibuat via DB::table() sesuai pola proyek.
 */
class SkriningKpspTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Kader yang login beserta posyandunya; semua data uji memakai posyandu ini.
     *
     * @var array{posyandu_id: int, kader_id: int}
     */
    private array $kaderLogin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        // Halaman KPSP hanya untuk kader yang login dan aktif, dan hanya data posyandunya.
        $user = User::factory()->create(['role' => 'kader', 'aktif' => true]);
        $now = now();

        $posyanduId = DB::table('posyandu')->insertGetId([
            'nama' => 'Posyandu Uji',
            'alamat' => 'Jl. Uji No. 1',
            'wilayah' => 'Kelurahan Uji',
            'status' => 'aktif',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $kaderId = DB::table('kader')->insertGetId([
            'user_id' => $user->id,
            'posyandu_id' => $posyanduId,
            'telepon' => '08120000098',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->kaderLogin = ['posyandu_id' => $posyanduId, 'kader_id' => $kaderId];

        $this->actingAs($user);
    }

    // -----------------------------------------------------------------------
    // Helper: buat data prasyarat (posyandu → kader → orang_tua → balita)
    // -----------------------------------------------------------------------

    /**
     * Buat satu baris balita beserta dependensinya, kembalikan balita_id.
     */
    private function buatBalita(string $nama = 'Balita Uji'): int
    {
        $now = now();

        $posyanduId = $this->kaderLogin['posyandu_id'];

        $adminId = DB::table('users')->insertGetId([
            'name' => 'Admin Uji',
            'email' => 'admin.uji@test.dev',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'aktif' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $ortuUserId = DB::table('users')->insertGetId([
            'name' => 'Ortu Uji',
            'email' => 'ortu.uji@test.dev',
            'password' => bcrypt('password'),
            'role' => 'orang_tua',
            'aktif' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $orangTuaId = DB::table('orang_tua')->insertGetId([
            'user_id' => $ortuUserId,
            'posyandu_id' => $posyanduId,
            'alamat' => 'Jl. Uji No. 1',
            'telepon' => '08120000001',
            'status_verifikasi' => 'terverifikasi',
            'diverifikasi_oleh' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return DB::table('balita')->insertGetId([
            'orang_tua_id' => $orangTuaId,
            'posyandu_id' => $posyanduId,
            'nama' => $nama,
            'tgl_lahir' => $now->copy()->subMonths(12)->toDateString(),
            'jenis_kelamin' => 'P',
            'status' => 'aktif',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /**
     * Kembalikan kader_id kader yang login, atau buat kader baru di posyandu lain.
     */
    private function buatKader(?int $posyanduId = null): int
    {
        $now = now();

        if ($posyanduId === null) {
            return $this->kaderLogin['kader_id'];
        }

        $userId = DB::table('users')->insertGetId([
            'name' => 'Kader Uji',
            'email' => 'kader.uji.'.uniqid().'@test.dev',
            'password' => bcrypt('password'),
            'role' => 'kader',
            'aktif' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return DB::table('kader')->insertGetId([
            'user_id' => $userId,
            'posyandu_id' => $posyanduId,
            'telepon' => '08120000099',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    // -----------------------------------------------------------------------
    // (C) Catat skrining KPSP
    // -----------------------------------------------------------------------

    public function test_kader_dapat_mencatat_skrining_kpsp(): void
    {
        $balitaId = $this->buatBalita();
        $this->buatKader();

        $this->post(route('kader.skrining-kpsp.store'), [
            'balita_id' => $balitaId,
            'tanggal' => today()->toDateString(),
            'kelompok_usia_bulan' => 12,
            'jumlah_ya' => 9,
        ])->assertRedirect(route('kader.skrining-kpsp.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('skrining_kpsp', [
            'balita_id' => $balitaId,
            'kelompok_usia_bulan' => 12,
            'jumlah_ya' => 9,
            'hasil' => SkriningKpsp::HASIL_SESUAI,
        ]);
    }

    public function test_balita_id_tanggal_kelompok_usia_dan_jumlah_ya_wajib_diisi(): void
    {
        $this->post(route('kader.skrining-kpsp.store'), [])
            ->assertSessionHasErrors(['balita_id', 'tanggal', 'kelompok_usia_bulan', 'jumlah_ya']);

        $this->assertDatabaseCount('skrining_kpsp', 0);
    }

    public function test_tanggal_tidak_boleh_di_masa_depan(): void
    {
        $balitaId = $this->buatBalita();
        $this->buatKader();

        $this->post(route('kader.skrining-kpsp.store'), [
            'balita_id' => $balitaId,
            'tanggal' => today()->addDay()->toDateString(),
            'kelompok_usia_bulan' => 12,
            'jumlah_ya' => 9,
        ])->assertSessionHasErrors('tanggal');
    }

    public function test_kelompok_usia_tidak_valid_ditolak(): void
    {
        $balitaId = $this->buatBalita();
        $this->buatKader();

        $this->post(route('kader.skrining-kpsp.store'), [
            'balita_id' => $balitaId,
            'tanggal' => today()->toDateString(),
            'kelompok_usia_bulan' => 5, // bukan anggota KELOMPOK_USIA
            'jumlah_ya' => 9,
        ])->assertSessionHasErrors('kelompok_usia_bulan');
    }

    public function test_jumlah_ya_tidak_boleh_melebihi_10(): void
    {
        $balitaId = $this->buatBalita();
        $this->buatKader();

        $this->post(route('kader.skrining-kpsp.store'), [
            'balita_id' => $balitaId,
            'tanggal' => today()->toDateString(),
            'kelompok_usia_bulan' => 12,
            'jumlah_ya' => 11,
        ])->assertSessionHasErrors('jumlah_ya');
    }

    // -----------------------------------------------------------------------
    // Logika pengelompokan hasil
    // -----------------------------------------------------------------------

    public function test_hasil_sesuai_jika_jumlah_ya_9_atau_10(): void
    {
        $this->assertSame(SkriningKpsp::HASIL_SESUAI, SkriningKpsp::hitungHasil(9));
        $this->assertSame(SkriningKpsp::HASIL_SESUAI, SkriningKpsp::hitungHasil(10));
    }

    public function test_hasil_meragukan_jika_jumlah_ya_7_atau_8(): void
    {
        $this->assertSame(SkriningKpsp::HASIL_MERAGUKAN, SkriningKpsp::hitungHasil(7));
        $this->assertSame(SkriningKpsp::HASIL_MERAGUKAN, SkriningKpsp::hitungHasil(8));
    }

    public function test_hasil_penyimpangan_jika_jumlah_ya_kurang_dari_atau_sama_dengan_6(): void
    {
        $this->assertSame(SkriningKpsp::HASIL_PENYIMPANGAN, SkriningKpsp::hitungHasil(6));
        $this->assertSame(SkriningKpsp::HASIL_PENYIMPANGAN, SkriningKpsp::hitungHasil(0));
    }

    // -----------------------------------------------------------------------
    // (R) Riwayat skrining per balita
    // -----------------------------------------------------------------------

    /**
     * Buat satu baris skrining_kpsp via DB::table() tanpa bergantung pada factory.
     */
    private function buatSkrining(int $balitaId, int $kaderId, int $jumlahYa = 9): int
    {
        return DB::table('skrining_kpsp')->insertGetId([
            'balita_id' => $balitaId,
            'kader_id' => $kaderId,
            'tanggal' => today()->toDateString(),
            'kelompok_usia_bulan' => 12,
            'jumlah_ya' => $jumlahYa,
            'hasil' => SkriningKpsp::hitungHasil($jumlahYa),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_daftar_skrining_ditampilkan(): void
    {
        $balitaId = $this->buatBalita('Anak Uji Tampil');
        $kaderId = $this->buatKader();
        $this->buatSkrining($balitaId, $kaderId);

        $this->get(route('kader.skrining-kpsp.index'))
            ->assertOk()
            ->assertSee('Anak Uji Tampil');
    }

    public function test_daftar_skrining_dapat_difilter_per_balita(): void
    {
        $now = now();

        // Pakai posyandu kader yang login + orang_tua + kader bersama
        $posyanduId = $this->kaderLogin['posyandu_id'];
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Admin Filter', 'email' => 'admin.filter@test.dev',
            'password' => bcrypt('password'), 'role' => 'admin', 'aktif' => true,
            'created_at' => $now, 'updated_at' => $now,
        ]);
        $ortuId = DB::table('users')->insertGetId([
            'name' => 'Ortu Filter', 'email' => 'ortu.filter@test.dev',
            'password' => bcrypt('password'), 'role' => 'orang_tua', 'aktif' => true,
            'created_at' => $now, 'updated_at' => $now,
        ]);
        $orangTuaId = DB::table('orang_tua')->insertGetId([
            'user_id' => $ortuId, 'posyandu_id' => $posyanduId, 'alamat' => 'Jl. Filter No. 1',
            'telepon' => '08100000099', 'status_verifikasi' => 'terverifikasi',
            'diverifikasi_oleh' => $adminId, 'created_at' => $now, 'updated_at' => $now,
        ]);

        $balitaOpts = [
            'orang_tua_id' => $orangTuaId, 'posyandu_id' => $posyanduId,
            'tgl_lahir' => $now->copy()->subMonths(12)->toDateString(),
            'jenis_kelamin' => 'L', 'status' => 'aktif',
            'created_at' => $now, 'updated_at' => $now,
        ];
        $balita1Id = DB::table('balita')->insertGetId(array_merge($balitaOpts, ['nama' => 'Anak Satu']));
        $balita2Id = DB::table('balita')->insertGetId(array_merge($balitaOpts, ['nama' => 'Anak Dua']));

        $kaderUserId = DB::table('users')->insertGetId([
            'name' => 'Kader Filter', 'email' => 'kader.filter@test.dev',
            'password' => bcrypt('password'), 'role' => 'kader', 'aktif' => true,
            'created_at' => $now, 'updated_at' => $now,
        ]);
        $kaderId = DB::table('kader')->insertGetId([
            'user_id' => $kaderUserId, 'posyandu_id' => $posyanduId,
            'telepon' => '08100000088', 'created_at' => $now, 'updated_at' => $now,
        ]);

        $this->buatSkrining($balita1Id, $kaderId);
        $this->buatSkrining($balita2Id, $kaderId);

        // assertDontSee tidak bisa dipakai karena "Anak Dua" juga muncul
        // di dropdown filter <select> — cek jumlah record yang terfilter saja.
        $response = $this->get(route('kader.skrining-kpsp.index', ['balita_id' => $balita1Id]));

        $response->assertOk()->assertSee('Anak Satu');
        $this->assertCount(1, $response->viewData('skrining'));
    }

    public function test_daftar_skrining_memakai_pagination(): void
    {
        $now = now();

        $posyanduId = $this->kaderLogin['posyandu_id'];
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Admin Paginasi', 'email' => 'admin.paginasi@test.dev',
            'password' => bcrypt('password'), 'role' => 'admin', 'aktif' => true,
            'created_at' => $now, 'updated_at' => $now,
        ]);
        $ortuId = DB::table('users')->insertGetId([
            'name' => 'Ortu Paginasi', 'email' => 'ortu.paginasi@test.dev',
            'password' => bcrypt('password'), 'role' => 'orang_tua', 'aktif' => true,
            'created_at' => $now, 'updated_at' => $now,
        ]);
        $orangTuaId = DB::table('orang_tua')->insertGetId([
            'user_id' => $ortuId, 'posyandu_id' => $posyanduId, 'alamat' => 'Jl. Paginasi No. 1',
            'telepon' => '08100000077', 'status_verifikasi' => 'terverifikasi',
            'diverifikasi_oleh' => $adminId, 'created_at' => $now, 'updated_at' => $now,
        ]);
        $balitaId = DB::table('balita')->insertGetId([
            'orang_tua_id' => $orangTuaId, 'posyandu_id' => $posyanduId,
            'nama' => 'Balita Paginasi', 'tgl_lahir' => $now->copy()->subMonths(12)->toDateString(),
            'jenis_kelamin' => 'L', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $kaderUserId = DB::table('users')->insertGetId([
            'name' => 'Kader Paginasi', 'email' => 'kader.paginasi@test.dev',
            'password' => bcrypt('password'), 'role' => 'kader', 'aktif' => true,
            'created_at' => $now, 'updated_at' => $now,
        ]);
        $kaderId = DB::table('kader')->insertGetId([
            'user_id' => $kaderUserId, 'posyandu_id' => $posyanduId,
            'telepon' => '08100000066', 'created_at' => $now, 'updated_at' => $now,
        ]);

        // Buat 12 skrining
        for ($i = 0; $i < 12; $i++) {
            DB::table('skrining_kpsp')->insert([
                'balita_id' => $balitaId,
                'kader_id' => $kaderId,
                'tanggal' => today()->subDays($i)->toDateString(),
                'kelompok_usia_bulan' => 12,
                'jumlah_ya' => 9,
                'hasil' => SkriningKpsp::HASIL_SESUAI,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $response = $this->get(route('kader.skrining-kpsp.index'));

        $response->assertOk();
        $this->assertCount(10, $response->viewData('skrining'));
        $this->assertSame(12, $response->viewData('skrining')->total());
    }

    public function test_detail_skrining_menampilkan_catatan_bukan_diagnosis_medis(): void
    {
        $balitaId = $this->buatBalita();
        $kaderId = $this->buatKader();
        $skriningId = $this->buatSkrining($balitaId, $kaderId);

        $skrining = SkriningKpsp::find($skriningId);

        $this->get(route('kader.skrining-kpsp.show', $skrining))
            ->assertOk()
            ->assertSee('bukan diagnosis medis');
    }

    // -----------------------------------------------------------------------
    // (U) Koreksi skrining; hasil dikelompokkan ulang otomatis
    // -----------------------------------------------------------------------

    public function test_kader_dapat_mengoreksi_data_skrining(): void
    {
        $balitaId = $this->buatBalita();
        $kaderId = $this->buatKader();
        $skriningId = $this->buatSkrining($balitaId, $kaderId, jumlahYa: 9); // sesuai

        $skrining = SkriningKpsp::find($skriningId);

        $this->put(route('kader.skrining-kpsp.update', $skrining), [
            'tanggal' => today()->toDateString(),
            'kelompok_usia_bulan' => 18,
            'jumlah_ya' => 5, // dikoreksi → penyimpangan
            'catatan' => 'Koreksi data salah input.',
        ])->assertRedirect(route('kader.skrining-kpsp.index'))
            ->assertSessionHas('sukses');

        $skrining->refresh();
        $this->assertSame(5, $skrining->jumlah_ya);
        $this->assertSame(SkriningKpsp::HASIL_PENYIMPANGAN, $skrining->hasil);
    }

    public function test_hasil_dihitung_ulang_otomatis_saat_update(): void
    {
        $balitaId = $this->buatBalita();
        $kaderId = $this->buatKader();
        $skriningId = $this->buatSkrining($balitaId, $kaderId, jumlahYa: 4); // penyimpangan

        $skrining = SkriningKpsp::find($skriningId);

        $this->put(route('kader.skrining-kpsp.update', $skrining), [
            'tanggal' => today()->toDateString(),
            'kelompok_usia_bulan' => $skrining->kelompok_usia_bulan,
            'jumlah_ya' => 10, // diperbaiki → sesuai
        ])->assertRedirect(route('kader.skrining-kpsp.index'));

        $this->assertSame(SkriningKpsp::HASIL_SESUAI, $skrining->refresh()->hasil);
    }

    // -----------------------------------------------------------------------
    // (D) Hapus data skrining
    // -----------------------------------------------------------------------

    public function test_kader_dapat_menghapus_data_skrining(): void
    {
        $balitaId = $this->buatBalita();
        $kaderId = $this->buatKader();
        $skriningId = $this->buatSkrining($balitaId, $kaderId);

        $skrining = SkriningKpsp::find($skriningId);

        $this->delete(route('kader.skrining-kpsp.destroy', $skrining))
            ->assertRedirect(route('kader.skrining-kpsp.index'))
            ->assertSessionHas('sukses');

        $this->assertModelMissing($skrining);
    }

    // -----------------------------------------------------------------------
    // Pembatasan akses per posyandu dan per orang tua
    // -----------------------------------------------------------------------

    public function test_skrining_dicatat_atas_nama_kader_yang_login(): void
    {
        $balitaId = $this->buatBalita();

        $this->post(route('kader.skrining-kpsp.store'), [
            'balita_id' => $balitaId,
            'tanggal' => today()->toDateString(),
            'kelompok_usia_bulan' => 12,
            'jumlah_ya' => 9,
        ])->assertRedirect(route('kader.skrining-kpsp.index'));

        $this->assertDatabaseHas('skrining_kpsp', [
            'balita_id' => $balitaId,
            'kader_id' => $this->kaderLogin['kader_id'],
        ]);
    }

    public function test_kader_tidak_dapat_mengakses_skrining_posyandu_lain(): void
    {
        $balitaId = $this->buatBalita('Anak Posyandu Lain');
        $skrining = SkriningKpsp::find($this->buatSkrining($balitaId, $this->kaderLogin['kader_id']));

        $posyanduLain = DB::table('posyandu')->insertGetId([
            'nama' => 'Posyandu Kenanga', 'alamat' => 'Jl. Lain', 'wilayah' => 'Kelurahan Lain',
            'status' => 'aktif', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $kaderLain = User::factory()->create(['role' => 'kader', 'aktif' => true]);
        DB::table('kader')->insert([
            'user_id' => $kaderLain->id, 'posyandu_id' => $posyanduLain, 'telepon' => '08120000000',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs($kaderLain);

        $this->get(route('kader.skrining-kpsp.index'))->assertOk()->assertDontSee('Anak Posyandu Lain');
        $this->get(route('kader.skrining-kpsp.edit', $skrining))->assertForbidden();
        $this->delete(route('kader.skrining-kpsp.destroy', $skrining))->assertForbidden();
        $this->post(route('kader.skrining-kpsp.store'), [
            'balita_id' => $balitaId,
            'tanggal' => today()->toDateString(),
            'kelompok_usia_bulan' => 12,
            'jumlah_ya' => 9,
        ])->assertSessionHasErrors('balita_id');
    }

    public function test_orang_tua_hanya_melihat_skrining_anaknya_dengan_catatan_medis(): void
    {
        $balitaId = $this->buatBalita('Anak Sendiri');
        $this->buatSkrining($balitaId, $this->kaderLogin['kader_id']);

        $ortuLainUser = User::factory()->create(['role' => 'orang_tua', 'aktif' => true]);
        $ortuLainId = DB::table('orang_tua')->insertGetId([
            'user_id' => $ortuLainUser->id, 'posyandu_id' => $this->kaderLogin['posyandu_id'],
            'alamat' => 'Jl. Lain', 'telepon' => '08120000002', 'status_verifikasi' => 'terverifikasi',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $balitaLainId = DB::table('balita')->insertGetId([
            'orang_tua_id' => $ortuLainId, 'posyandu_id' => $this->kaderLogin['posyandu_id'],
            'nama' => 'Anak Tetangga', 'tgl_lahir' => now()->subMonths(12)->toDateString(),
            'jenis_kelamin' => 'L', 'status' => 'aktif', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->buatSkrining($balitaLainId, $this->kaderLogin['kader_id']);

        $this->actingAs(User::where('email', 'ortu.uji@test.dev')->firstOrFail());

        $this->get(route('orang-tua.skrining-kpsp.index'))
            ->assertOk()
            ->assertSee('Anak Sendiri')
            ->assertDontSee('Anak Tetangga')
            ->assertSee('bukan diagnosis medis');

        $this->get(route('kader.skrining-kpsp.index'))->assertForbidden();
    }
}
