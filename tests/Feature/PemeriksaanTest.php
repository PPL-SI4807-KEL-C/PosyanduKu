<?php

namespace Tests\Feature;

use App\Models\Pemeriksaan;
use App\Models\StandarAntropometri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * PBI-08 Kelola Pemeriksaan Bulanan (PSKC-8).
 */
class PemeriksaanTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Posyandu dan kader uji dibuat sekali per test agar semua balita berada di posyandu kader yang login.
     *
     * @var array{posyandu_id: int, kader_id: int}|null
     */
    private ?array $posyanduKader = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        // Siapkan standar antropometri acuan
        $this->siapkanStandar();

        // Halaman pemeriksaan kader hanya untuk kader yang login dan aktif.
        // Kader yang login ditetapkan di buatBalita() bersama posyandunya.
        $this->actingAs(User::factory()->create(['role' => 'kader', 'aktif' => true]));
    }

    private function siapkanStandar(): void
    {
        // Standar acuan TB/U Laki-laki 12 bulan (median 78.1, -2 SD = 73.4)
        StandarAntropometri::create([
            'indeks' => 'TB/U', 'jenis_kelamin' => 'L', 'umur_bulan' => 12,
            'sd_min3' => 71.0, 'sd_min2' => 73.4, 'sd_min1' => 75.7,
            'median' => 78.1, 'sd_plus1' => 80.5, 'sd_plus2' => 82.9, 'sd_plus3' => 85.2,
        ]);

        // Standar acuan BB/U Laki-laki 12 bulan (median 9.6, -2 SD = 7.7)
        StandarAntropometri::create([
            'indeks' => 'BB/U', 'jenis_kelamin' => 'L', 'umur_bulan' => 12,
            'sd_min3' => 6.9, 'sd_min2' => 7.7, 'sd_min1' => 8.6,
            'median' => 9.6, 'sd_plus1' => 10.8, 'sd_plus2' => 12.0, 'sd_plus3' => 13.3,
        ]);
    }

    private function buatBalita(string $nama = 'Balita Uji', int $umurBulan = 12): array
    {
        $now = now();

        $posyanduId = $this->posyanduKader['posyandu_id'] ?? DB::table('posyandu')->insertGetId([
            'nama' => 'Posyandu Melati '.uniqid(), 'alamat' => 'Jl. Uji No. 1', 'wilayah' => 'Kelurahan Uji',
            'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now,
        ]);

        $ortuUserId = DB::table('users')->insertGetId([
            'name' => 'Ortu Uji', 'email' => 'ortu.'.uniqid().'@test.dev',
            'password' => bcrypt('password'), 'role' => 'orang_tua', 'aktif' => true,
            'created_at' => $now, 'updated_at' => $now,
        ]);

        $orangTuaId = DB::table('orang_tua')->insertGetId([
            'user_id' => $ortuUserId, 'posyandu_id' => $posyanduId, 'alamat' => 'Jl. Uji',
            'telepon' => '08123456789', 'status_verifikasi' => 'terverifikasi',
            'created_at' => $now, 'updated_at' => $now,
        ]);

        $balitaId = DB::table('balita')->insertGetId([
            'orang_tua_id' => $orangTuaId, 'posyandu_id' => $posyanduId, 'nama' => $nama,
            'tgl_lahir' => $now->copy()->subMonths($umurBulan)->toDateString(),
            'jenis_kelamin' => 'L', 'status' => 'aktif',
            'created_at' => $now, 'updated_at' => $now,
        ]);

        if ($this->posyanduKader === null) {
            $kaderUserId = DB::table('users')->insertGetId([
                'name' => 'Kader Uji', 'email' => 'kader.'.uniqid().'@test.dev',
                'password' => bcrypt('password'), 'role' => 'kader', 'aktif' => true,
                'created_at' => $now, 'updated_at' => $now,
            ]);

            $kaderIdBaru = DB::table('kader')->insertGetId([
                'user_id' => $kaderUserId, 'posyandu_id' => $posyanduId, 'telepon' => '08129999999',
                'created_at' => $now, 'updated_at' => $now,
            ]);

            $this->posyanduKader = ['posyandu_id' => $posyanduId, 'kader_id' => $kaderIdBaru];

            // Kader yang login adalah kader posyandu tempat balita uji terdaftar.
            $this->actingAs(User::find($kaderUserId));
        }

        $kaderId = $this->posyanduKader['kader_id'];

        return ['balita_id' => $balitaId, 'kader_id' => $kaderId, 'orang_tua_id' => $orangTuaId, 'ortu_user_id' => $ortuUserId];
    }

    // -----------------------------------------------------------------------
    // (C) Input pemeriksaan & perhitungan status gizi / stunting
    // -----------------------------------------------------------------------

    public function test_kader_dapat_mencatat_pemeriksaan_dan_status_gizi_terhitung(): void
    {
        $data = $this->buatBalita();

        $this->post(route('kader.pemeriksaan.store'), [
            'balita_id' => $data['balita_id'],
            'tanggal' => today()->toDateString(),
            'berat' => 9.5,
            'tinggi' => 78.0,
            'lingkar_kepala' => 45.0,
        ])->assertRedirect(route('kader.pemeriksaan.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('pemeriksaan', [
            'balita_id' => $data['balita_id'],
            'umur_bulan' => 12,
            'berat' => 9.50,
            'tinggi' => 78.00,
            'berisiko_stunting' => false,
        ]);
    }

    public function test_tanggal_tidak_boleh_di_masa_depan(): void
    {
        $data = $this->buatBalita();

        $this->post(route('kader.pemeriksaan.store'), [
            'balita_id' => $data['balita_id'],
            'tanggal' => today()->addDay()->toDateString(),
            'berat' => 9.5,
            'tinggi' => 78.0,
        ])->assertSessionHasErrors('tanggal');
    }

    public function test_balita_dengan_tbu_dibawah_minus_2_sd_ditandai_berisiko_stunting(): void
    {
        $data = $this->buatBalita();

        // Tinggi 70 cm untuk anak 12 bulan (-2 SD = 73.4) -> stunting!
        $this->post(route('kader.pemeriksaan.store'), [
            'balita_id' => $data['balita_id'],
            'tanggal' => today()->toDateString(),
            'berat' => 8.0,
            'tinggi' => 70.0,
        ])->assertRedirect(route('kader.pemeriksaan.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('pemeriksaan', [
            'balita_id' => $data['balita_id'],
            'berisiko_stunting' => true,
        ]);
    }

    // -----------------------------------------------------------------------
    // (R) Riwayat & Orang Tua
    // -----------------------------------------------------------------------

    public function test_daftar_pemeriksaan_ditampilkan_dan_dapat_difilter_per_balita(): void
    {
        $data1 = $this->buatBalita('Anak Pertama');
        $data2 = $this->buatBalita('Anak Kedua');

        Pemeriksaan::create([
            'balita_id' => $data1['balita_id'],
            'kader_id' => $data1['kader_id'],
            'tanggal' => today()->toDateString(),
            'umur_bulan' => 12,
            'berat' => 9.0,
            'tinggi' => 75.0,
        ]);

        Pemeriksaan::create([
            'balita_id' => $data2['balita_id'],
            'kader_id' => $data2['kader_id'],
            'tanggal' => today()->toDateString(),
            'umur_bulan' => 12,
            'berat' => 8.5,
            'tinggi' => 74.0,
        ]);

        $response = $this->get(route('kader.pemeriksaan.index', ['balita_id' => $data1['balita_id']]));
        $response->assertOk();
        $this->assertCount(1, $response->viewData('pemeriksaan'));
    }

    public function test_detail_pemeriksaan_memuat_catatan_bukan_diagnosis_medis(): void
    {
        $data = $this->buatBalita();
        $pemeriksaan = Pemeriksaan::create([
            'balita_id' => $data['balita_id'],
            'kader_id' => $data['kader_id'],
            'tanggal' => today()->toDateString(),
            'umur_bulan' => 12,
            'berat' => 9.0,
            'tinggi' => 75.0,
        ]);

        $this->get(route('kader.pemeriksaan.show', $pemeriksaan))
            ->assertOk()
            ->assertSee('bukan diagnosis medis');
    }

    public function test_orang_tua_dapat_melihat_riwayat_pertumbuhan_dan_grafik(): void
    {
        $data = $this->buatBalita('Anak Kandung');

        Pemeriksaan::create([
            'balita_id' => $data['balita_id'],
            'kader_id' => $data['kader_id'],
            'tanggal' => today()->toDateString(),
            'umur_bulan' => 12,
            'berat' => 9.0,
            'tinggi' => 75.0,
        ]);

        $this->actingAs(User::find($data['ortu_user_id']))
            ->get(route('orang-tua.pemeriksaan.index'))
            ->assertOk()
            ->assertSee('Anak Kandung')
            ->assertSee('bukan diagnosis medis');
    }

    // -----------------------------------------------------------------------
    // (U) Koreksi pemeriksaan dengan alasan wajib
    // -----------------------------------------------------------------------

    public function test_kader_dapat_mengoreksi_data_pemeriksaan_dengan_alasan(): void
    {
        $data = $this->buatBalita();
        $pemeriksaan = Pemeriksaan::create([
            'balita_id' => $data['balita_id'],
            'kader_id' => $data['kader_id'],
            'tanggal' => today()->toDateString(),
            'umur_bulan' => 12,
            'berat' => 7.0, // salah input
            'tinggi' => 70.0,
            'berisiko_stunting' => true,
        ]);

        $this->put(route('kader.pemeriksaan.update', $pemeriksaan), [
            'tanggal' => today()->toDateString(),
            'berat' => 9.5, // koreksi
            'tinggi' => 79.0, // koreksi -> tidak stunting
            'alasan_koreksi' => 'Salah baca angka timbangan sebelumnya',
        ])->assertRedirect(route('kader.pemeriksaan.index'))
            ->assertSessionHas('sukses');

        $pemeriksaan->refresh();
        $this->assertSame('9.50', (string) $pemeriksaan->berat);
        $this->assertSame('79.00', (string) $pemeriksaan->tinggi);
        $this->assertFalse($pemeriksaan->berisiko_stunting);
        $this->assertSame('Salah baca angka timbangan sebelumnya', $pemeriksaan->alasan_koreksi);
    }

    public function test_alasan_koreksi_wajib_diisi_saat_update(): void
    {
        $data = $this->buatBalita();
        $pemeriksaan = Pemeriksaan::create([
            'balita_id' => $data['balita_id'],
            'kader_id' => $data['kader_id'],
            'tanggal' => today()->toDateString(),
            'umur_bulan' => 12,
            'berat' => 9.0,
            'tinggi' => 75.0,
        ]);

        $this->put(route('kader.pemeriksaan.update', $pemeriksaan), [
            'tanggal' => today()->toDateString(),
            'berat' => 9.5,
            'tinggi' => 75.0,
            // 'alasan_koreksi' kosong
        ])->assertSessionHasErrors('alasan_koreksi');
    }

    // -----------------------------------------------------------------------
    // (D) Soft delete dengan alasan wajib
    // -----------------------------------------------------------------------

    public function test_pemeriksaan_dihapus_secara_soft_delete_dengan_alasan_wajib(): void
    {
        $data = $this->buatBalita();
        $pemeriksaan = Pemeriksaan::create([
            'balita_id' => $data['balita_id'],
            'kader_id' => $data['kader_id'],
            'tanggal' => today()->toDateString(),
            'umur_bulan' => 12,
            'berat' => 9.0,
            'tinggi' => 75.0,
        ]);

        $this->delete(route('kader.pemeriksaan.destroy', $pemeriksaan), [
            'alasan_hapus' => 'Duplikasi data salah input',
        ])->assertRedirect(route('kader.pemeriksaan.index'))
            ->assertSessionHas('sukses');

        // Soft delete: hilang dari query biasa, tapi ada di withTrashed
        $this->assertSoftDeleted('pemeriksaan', [
            'id' => $pemeriksaan->id,
            'alasan_hapus' => 'Duplikasi data salah input',
        ]);
    }

    public function test_hapus_tanpa_alasan_ditolak(): void
    {
        $data = $this->buatBalita();
        $pemeriksaan = Pemeriksaan::create([
            'balita_id' => $data['balita_id'],
            'kader_id' => $data['kader_id'],
            'tanggal' => today()->toDateString(),
            'umur_bulan' => 12,
            'berat' => 9.0,
            'tinggi' => 75.0,
        ]);

        $this->delete(route('kader.pemeriksaan.destroy', $pemeriksaan), [])
            ->assertSessionHasErrors('alasan_hapus');

        $this->assertNotSoftDeleted('pemeriksaan', ['id' => $pemeriksaan->id]);
    }

    // -----------------------------------------------------------------------
    // Pembatasan akses per posyandu
    // -----------------------------------------------------------------------

    public function test_kader_tidak_dapat_mengakses_pemeriksaan_posyandu_lain(): void
    {
        $data = $this->buatBalita('Balita Posyandu Lain');

        $pemeriksaan = Pemeriksaan::create([
            'balita_id' => $data['balita_id'],
            'kader_id' => $data['kader_id'],
            'tanggal' => today()->toDateString(),
            'umur_bulan' => 12,
            'berat' => 9.0,
            'tinggi' => 75.0,
        ]);

        // Kader lain dari posyandu berbeda.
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

        $this->get(route('kader.pemeriksaan.index'))->assertOk()->assertDontSee('Balita Posyandu Lain');
        $this->get(route('kader.pemeriksaan.show', $pemeriksaan))->assertForbidden();
        $this->post(route('kader.pemeriksaan.store'), [
            'balita_id' => $data['balita_id'],
            'tanggal' => today()->toDateString(),
            'berat' => 9.5,
            'tinggi' => 78.0,
        ])->assertSessionHasErrors('balita_id');
    }

    public function test_pemeriksaan_dicatat_atas_nama_kader_yang_login(): void
    {
        $data = $this->buatBalita();

        $this->post(route('kader.pemeriksaan.store'), [
            'balita_id' => $data['balita_id'],
            'tanggal' => today()->toDateString(),
            'berat' => 9.5,
            'tinggi' => 78.0,
        ])->assertRedirect(route('kader.pemeriksaan.index'));

        $this->assertDatabaseHas('pemeriksaan', [
            'balita_id' => $data['balita_id'],
            'kader_id' => $data['kader_id'],
        ]);
    }
}
