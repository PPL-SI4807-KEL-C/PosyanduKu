<?php

namespace Tests\Feature;

use App\Models\Pemeriksaan;
use App\Models\Rujukan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * PBI-09 Kelola Rujukan Balita (PSKC-9).
 */
class RujukanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_kader_membuat_rujukan_dari_pemeriksaan_berisiko(): void
    {
        $data = $this->buatKonteks('Melati');
        $pemeriksaan = $this->buatPemeriksaan($data);

        $this->actingAs($data['kaderUser'])
            ->post(route('kader.rujukan.store'), [
                'pemeriksaan_id' => $pemeriksaan->id,
                'alasan' => 'Tinggi badan berada di bawah standar.',
                'status' => Rujukan::STATUS_DITERIMA,
                'kader_id' => 999,
            ])
            ->assertRedirect(route('kader.rujukan.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('rujukan', [
            'balita_id' => $data['balita_id'],
            'pemeriksaan_id' => $pemeriksaan->id,
            'kader_id' => $data['kader_id'],
            'alasan' => 'Tinggi badan berada di bawah standar.',
            'status' => Rujukan::STATUS_MENUNGGU,
        ]);
    }

    public function test_pemeriksaan_yang_tidak_berisiko_tidak_dapat_dirujuk(): void
    {
        $data = $this->buatKonteks('Melati');
        $pemeriksaan = $this->buatPemeriksaan($data, berisiko: false);

        $this->actingAs($data['kaderUser'])
            ->post(route('kader.rujukan.store'), [
                'pemeriksaan_id' => $pemeriksaan->id,
                'alasan' => 'Perlu pemeriksaan lanjutan.',
            ])
            ->assertSessionHasErrors([
                'pemeriksaan_id' => 'Rujukan hanya dapat dibuat dari pemeriksaan yang berisiko.',
            ]);

        $this->assertDatabaseCount('rujukan', 0);
    }

    public function test_alasan_rujukan_wajib_diisi(): void
    {
        $data = $this->buatKonteks('Melati');
        $pemeriksaan = $this->buatPemeriksaan($data);

        $this->actingAs($data['kaderUser'])
            ->post(route('kader.rujukan.store'), [
                'pemeriksaan_id' => $pemeriksaan->id,
                'alasan' => '',
            ])
            ->assertSessionHasErrors(['alasan' => 'Alasan rujukan wajib diisi.']);

        $this->assertDatabaseCount('rujukan', 0);
    }

    public function test_hanya_satu_rujukan_menunggu_per_balita(): void
    {
        $data = $this->buatKonteks('Melati');
        $pemeriksaanAwal = $this->buatPemeriksaan($data);
        $pemeriksaanKedua = $this->buatPemeriksaan($data);

        Rujukan::create([
            'balita_id' => $data['balita_id'],
            'pemeriksaan_id' => $pemeriksaanAwal->id,
            'kader_id' => $data['kader_id'],
            'alasan' => 'Rujukan sebelumnya.',
        ]);

        $this->actingAs($data['kaderUser'])
            ->post(route('kader.rujukan.store'), [
                'pemeriksaan_id' => $pemeriksaanKedua->id,
                'alasan' => 'Rujukan baru.',
            ])
            ->assertSessionHasErrors([
                'pemeriksaan_id' => 'Balita ini sudah memiliki rujukan yang masih menunggu.',
            ]);

        $this->assertDatabaseCount('rujukan', 1);
    }

    public function test_kader_hanya_melihat_rujukan_di_posyandunya_dan_admin_melihat_semua(): void
    {
        $melati = $this->buatKonteks('Melati');
        $mawar = $this->buatKonteks('Mawar');
        $rujukanMelati = $this->buatRujukan($melati);
        $this->buatRujukan($mawar);

        $this->actingAs($melati['kaderUser'])
            ->get(route('kader.rujukan.index'))
            ->assertOk()
            ->assertSee('Anak Melati')
            ->assertDontSee('Anak Mawar');

        $this->actingAs(User::factory()->create(['role' => 'admin', 'aktif' => true]))
            ->get(route('admin.rujukan.index'))
            ->assertOk()
            ->assertSee('Anak Melati')
            ->assertSee('Anak Mawar');

        $this->assertModelExists($rujukanMelati);
    }

    public function test_kader_tidak_dapat_mengakses_rujukan_posyandu_lain(): void
    {
        $melati = $this->buatKonteks('Melati');
        $mawar = $this->buatKonteks('Mawar');
        $rujukanMawar = $this->buatRujukan($mawar);

        $this->actingAs($melati['kaderUser'])
            ->get(route('kader.rujukan.show', $rujukanMawar))
            ->assertNotFound();
    }

    public function test_orang_tua_hanya_melihat_rujukan_milik_anaknya(): void
    {
        $melati = $this->buatKonteks('Melati');
        $mawar = $this->buatKonteks('Mawar');
        $rujukanMawar = $this->buatRujukan($mawar);
        $this->buatRujukan($melati);

        $this->actingAs($melati['orangTuaUser'])
            ->get(route('orang-tua.rujukan.index'))
            ->assertOk()
            ->assertSee('Anak Melati')
            ->assertDontSee('Anak Mawar');

        $this->actingAs($melati['orangTuaUser'])
            ->get(route('orang-tua.rujukan.show', $rujukanMawar))
            ->assertNotFound();
    }

    public function test_detail_rujukan_meng_escape_alasan_dari_input_pengguna(): void
    {
        $data = $this->buatKonteks('Melati');
        $rujukan = $this->buatRujukan($data, alasan: '<script>alert("uji")</script>');

        $this->actingAs($data['orangTuaUser'])
            ->get(route('orang-tua.rujukan.show', $rujukan))
            ->assertOk()
            ->assertSee('<script>alert("uji")</script>')
            ->assertDontSee('<script>alert("uji")</script>', false);
    }

    public function test_kader_dapat_mengubah_alasan_saat_rujukan_menunggu(): void
    {
        $data = $this->buatKonteks('Melati');
        $rujukan = $this->buatRujukan($data);

        $this->actingAs($data['kaderUser'])
            ->put(route('kader.rujukan.update', $rujukan), [
                'alasan' => 'Alasan sudah diperjelas.',
            ])
            ->assertRedirect(route('kader.rujukan.show', $rujukan))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('rujukan', [
            'id' => $rujukan->id,
            'alasan' => 'Alasan sudah diperjelas.',
            'status' => Rujukan::STATUS_MENUNGGU,
        ]);
    }

    public function test_kader_tidak_dapat_mengubah_rujukan_yang_sudah_ditanggapi(): void
    {
        $data = $this->buatKonteks('Melati');
        $rujukan = $this->buatRujukan($data, status: Rujukan::STATUS_DITERIMA);

        $this->actingAs($data['kaderUser'])
            ->put(route('kader.rujukan.update', $rujukan), [
                'alasan' => 'Perubahan setelah ditanggapi.',
            ])
            ->assertRedirect(route('kader.rujukan.show', $rujukan))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('rujukan', [
            'id' => $rujukan->id,
            'alasan' => 'Alasan rujukan uji.',
            'status' => Rujukan::STATUS_DITERIMA,
        ]);
    }

    public function test_kader_membatalkan_rujukan_menunggu_tanpa_menghapus_riwayatnya(): void
    {
        $data = $this->buatKonteks('Melati');
        $rujukan = $this->buatRujukan($data);

        $this->actingAs($data['kaderUser'])
            ->delete(route('kader.rujukan.destroy', $rujukan))
            ->assertRedirect(route('kader.rujukan.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('rujukan', [
            'id' => $rujukan->id,
            'status' => Rujukan::STATUS_DIBATALKAN,
        ]);
    }

    public function test_bidan_harus_mengisi_tanggal_penanganan_untuk_menerima_rujukan(): void
    {
        $data = $this->buatKonteks('Melati');
        $rujukan = $this->buatRujukan($data);

        $this->actingAs(User::factory()->create(['role' => 'admin', 'aktif' => true]))
            ->patch(route('admin.rujukan.terima', $rujukan), [])
            ->assertSessionHasErrors([
                'tanggal_penanganan' => 'Tanggal penanganan wajib diisi saat menerima rujukan.',
            ]);

        $this->assertDatabaseHas('rujukan', [
            'id' => $rujukan->id,
            'status' => Rujukan::STATUS_MENUNGGU,
        ]);
    }

    public function test_bidan_dapat_menerima_rujukan_dengan_tanggal_penanganan(): void
    {
        $data = $this->buatKonteks('Melati');
        $rujukan = $this->buatRujukan($data);
        $bidan = User::factory()->create(['role' => 'admin', 'aktif' => true]);
        $tanggalPenanganan = today()->toDateString();

        $this->actingAs($bidan)
            ->patch(route('admin.rujukan.terima', $rujukan), [
                'tanggal_penanganan' => $tanggalPenanganan,
            ])
            ->assertRedirect(route('admin.rujukan.show', $rujukan))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('rujukan', [
            'id' => $rujukan->id,
            'status' => Rujukan::STATUS_DITERIMA,
            'ditanggapi_oleh' => $bidan->id,
        ]);
        $this->assertSame($tanggalPenanganan, $rujukan->refresh()->tanggal_penanganan->toDateString());
    }

    public function test_bidan_harus_mengisi_catatan_untuk_menolak_rujukan(): void
    {
        $data = $this->buatKonteks('Melati');
        $rujukan = $this->buatRujukan($data);

        $this->actingAs(User::factory()->create(['role' => 'admin', 'aktif' => true]))
            ->patch(route('admin.rujukan.tolak', $rujukan), [])
            ->assertSessionHasErrors([
                'catatan_bidan' => 'Catatan wajib diisi saat menolak rujukan.',
            ]);

        $this->assertDatabaseHas('rujukan', [
            'id' => $rujukan->id,
            'status' => Rujukan::STATUS_MENUNGGU,
        ]);
    }

    public function test_bidan_dapat_menolak_rujukan_dengan_catatan(): void
    {
        $data = $this->buatKonteks('Melati');
        $rujukan = $this->buatRujukan($data);
        $bidan = User::factory()->create(['role' => 'admin', 'aktif' => true]);

        $this->actingAs($bidan)
            ->patch(route('admin.rujukan.tolak', $rujukan), [
                'catatan_bidan' => 'Perlu pemeriksaan ulang sebelum dirujuk.',
            ])
            ->assertRedirect(route('admin.rujukan.show', $rujukan))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('rujukan', [
            'id' => $rujukan->id,
            'status' => Rujukan::STATUS_DITOLAK,
            'catatan_bidan' => 'Perlu pemeriksaan ulang sebelum dirujuk.',
            'ditanggapi_oleh' => $bidan->id,
        ]);
    }

    public static function rolesThatCannotAcceptReferrals(): array
    {
        return [
            'kader' => ['kader'],
            'orang tua' => ['orang_tua'],
        ];
    }

    #[DataProvider('rolesThatCannotAcceptReferrals')]
    public function test_non_admin_cannot_accept_referral(string $role): void
    {
        $data = $this->buatKonteks('Melati');
        $rujukan = $this->buatRujukan($data);
        $user = $role === 'kader' ? $data['kaderUser'] : $data['orangTuaUser'];

        $this->actingAs($user)
            ->patch(route('admin.rujukan.terima', $rujukan), [
                'tanggal_penanganan' => today()->toDateString(),
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('rujukan', [
            'id' => $rujukan->id,
            'status' => Rujukan::STATUS_MENUNGGU,
        ]);
    }

    public function test_orang_tua_tidak_dapat_mengelola_rujukan_kader(): void
    {
        $data = $this->buatKonteks('Melati');
        $pemeriksaan = $this->buatPemeriksaan($data);

        $this->actingAs($data['orangTuaUser'])
            ->post(route('kader.rujukan.store'), [
                'pemeriksaan_id' => $pemeriksaan->id,
                'alasan' => 'Permintaan orang tua.',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('rujukan', 0);
    }

    /**
     * @return array{
     *     balita_id: int,
     *     kader_id: int,
     *     kaderUser: User,
     *     orangTuaUser: User
     * }
     */
    private function buatKonteks(string $posyandu): array
    {
        $now = now();
        $posyanduId = DB::table('posyandu')->insertGetId([
            'nama' => 'Posyandu '.$posyandu.' '.uniqid(),
            'alamat' => 'Jl. Uji No. 1',
            'wilayah' => 'Kelurahan Uji',
            'status' => 'aktif',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $kaderUser = User::factory()->create(['role' => 'kader', 'aktif' => true]);
        $kaderId = DB::table('kader')->insertGetId([
            'user_id' => $kaderUser->id,
            'posyandu_id' => $posyanduId,
            'telepon' => '08120000001',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $orangTuaUser = User::factory()->create(['role' => 'orang_tua', 'aktif' => true]);
        $orangTuaId = DB::table('orang_tua')->insertGetId([
            'user_id' => $orangTuaUser->id,
            'posyandu_id' => $posyanduId,
            'alamat' => 'Jl. Uji',
            'telepon' => '08130000001',
            'status_verifikasi' => 'terverifikasi',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $balitaId = DB::table('balita')->insertGetId([
            'orang_tua_id' => $orangTuaId,
            'posyandu_id' => $posyanduId,
            'nama' => 'Anak '.$posyandu,
            'tgl_lahir' => today()->subYear()->toDateString(),
            'jenis_kelamin' => 'L',
            'status' => 'aktif',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return [
            'balita_id' => $balitaId,
            'kader_id' => $kaderId,
            'kaderUser' => $kaderUser,
            'orangTuaUser' => $orangTuaUser,
        ];
    }

    /**
     * @param  array{balita_id: int, kader_id: int}  $data
     */
    private function buatPemeriksaan(array $data, bool $berisiko = true): Pemeriksaan
    {
        return Pemeriksaan::create([
            'balita_id' => $data['balita_id'],
            'kader_id' => $data['kader_id'],
            'tanggal' => today()->toDateString(),
            'umur_bulan' => 12,
            'berat' => 8.00,
            'tinggi' => 70.00,
            'berisiko_stunting' => $berisiko,
        ]);
    }

    /**
     * @param  array{balita_id: int, kader_id: int}  $data
     */
    private function buatRujukan(
        array $data,
        string $status = Rujukan::STATUS_MENUNGGU,
        string $alasan = 'Alasan rujukan uji.',
    ): Rujukan {
        $pemeriksaan = $this->buatPemeriksaan($data);

        return Rujukan::create([
            'balita_id' => $data['balita_id'],
            'pemeriksaan_id' => $pemeriksaan->id,
            'kader_id' => $data['kader_id'],
            'alasan' => $alasan,
            'status' => $status,
        ]);
    }
}
