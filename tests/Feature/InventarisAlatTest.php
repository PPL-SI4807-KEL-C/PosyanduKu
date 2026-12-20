<?php

namespace Tests\Feature;

use App\Models\InventarisAlat;
use App\Models\Kader;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * PBI-03 Kelola Inventaris Alat (PSKC-3).
 */
class InventarisAlatTest extends TestCase
{
    use RefreshDatabase;

    private Posyandu $posyandu;

    private User $userKader;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->posyandu = Posyandu::factory()->create(['nama' => 'Posyandu Melati']);
        $this->userKader = $this->buatKader($this->posyandu);

        $this->actingAs($this->userKader);
    }

    private function buatKader(Posyandu $posyandu): User
    {
        $user = User::factory()->create(['role' => 'kader', 'aktif' => true]);
        Kader::create(['user_id' => $user->id, 'posyandu_id' => $posyandu->id, 'telepon' => '081200000001']);

        return $user;
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Dacin 25 kg',
            'jenis' => 'Timbangan dacin',
            'jumlah' => 2,
            'kondisi' => InventarisAlat::KONDISI_BAIK,
            'tanggal_kalibrasi' => now()->subMonths(3)->toDateString(),
        ], $overrides);
    }

    // (C) Tambah alat

    public function test_kader_dapat_menambah_alat_ke_posyandunya(): void
    {
        $this->post(route('kader.inventaris.store'), $this->payload())
            ->assertRedirect(route('kader.inventaris.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('inventaris_alat', [
            'posyandu_id' => $this->posyandu->id,
            'nama' => 'Dacin 25 kg',
            'jenis' => 'Timbangan dacin',
            'jumlah' => 2,
            'kondisi' => InventarisAlat::KONDISI_BAIK,
        ]);
    }

    public function test_tanggal_kalibrasi_boleh_kosong(): void
    {
        $this->post(route('kader.inventaris.store'), $this->payload(['tanggal_kalibrasi' => null]))
            ->assertSessionHasNoErrors();

        $this->assertNull(InventarisAlat::firstOrFail()->tanggal_kalibrasi);
    }

    public function test_input_alat_divalidasi(): void
    {
        $this->post(route('kader.inventaris.store'), [])
            ->assertSessionHasErrors(['nama', 'jenis', 'jumlah', 'kondisi']);

        $this->post(route('kader.inventaris.store'), $this->payload([
            'jumlah' => 0,
            'kondisi' => 'hilang',
            'tanggal_kalibrasi' => now()->addDay()->toDateString(),
        ]))->assertSessionHasErrors([
            'jumlah' => 'Jumlah alat minimal 1.',
            'kondisi' => 'Kondisi alat harus baik atau rusak.',
            'tanggal_kalibrasi' => 'Tanggal kalibrasi tidak boleh di masa depan.',
        ]);

        $this->assertDatabaseCount('inventaris_alat', 0);
    }

    // (R) Daftar per posyandu dengan penanda

    public function test_daftar_hanya_menampilkan_alat_posyandu_kader(): void
    {
        InventarisAlat::factory()->for($this->posyandu)->create(['nama' => 'Dacin Melati']);
        InventarisAlat::factory()->create(['nama' => 'Dacin Posyandu Lain']);

        $this->get(route('kader.inventaris.index'))
            ->assertOk()
            ->assertSee('Dacin Melati')
            ->assertDontSee('Dacin Posyandu Lain');
    }

    public function test_alat_rusak_dan_kalibrasi_lebih_dari_setahun_ditandai(): void
    {
        $baik = InventarisAlat::factory()->for($this->posyandu)->create(['tanggal_kalibrasi' => now()->subMonths(11)]);
        $rusak = InventarisAlat::factory()->for($this->posyandu)->rusak()->create();
        $kedaluwarsa = InventarisAlat::factory()->for($this->posyandu)->kalibrasiKedaluwarsa()->create();
        $belumKalibrasi = InventarisAlat::factory()->for($this->posyandu)->create(['tanggal_kalibrasi' => null]);

        $this->assertFalse($baik->isPerluPerhatian());
        $this->assertTrue($rusak->isPerluPerhatian());
        $this->assertTrue($kedaluwarsa->isPerluKalibrasi());
        $this->assertTrue($belumKalibrasi->isPerluKalibrasi());

        $this->assertEqualsCanonicalizing(
            [$rusak->id, $kedaluwarsa->id, $belumKalibrasi->id],
            InventarisAlat::query()->perluPerhatian()->pluck('id')->all()
        );

        $this->get(route('kader.inventaris.index'))
            ->assertOk()
            ->assertSee('3 alat perlu perhatian')
            ->assertSee('Rusak')
            ->assertSee('Kalibrasi &gt; 1 tahun', false)
            ->assertSee('Belum dikalibrasi');
    }

    public function test_daftar_dapat_difilter_alat_yang_perlu_perhatian(): void
    {
        InventarisAlat::factory()->for($this->posyandu)->create(['nama' => 'Alat Sehat']);
        InventarisAlat::factory()->for($this->posyandu)->rusak()->create(['nama' => 'Alat Rusak']);

        $respons = $this->get(route('kader.inventaris.index', ['perlu_perhatian' => 1]))->assertOk();

        $this->assertSame(['Alat Rusak'], $respons->viewData('alat')->pluck('nama')->all());
    }

    public function test_daftar_dapat_dicari_berdasarkan_nama_atau_jenis(): void
    {
        InventarisAlat::factory()->for($this->posyandu)->create(['nama' => 'Dacin 25 kg', 'jenis' => 'Timbangan dacin']);
        InventarisAlat::factory()->for($this->posyandu)->create(['nama' => 'Pita LILA', 'jenis' => 'Pita LILA']);

        $berdasarkanNama = $this->get(route('kader.inventaris.index', ['cari' => 'Dacin']))->assertOk();
        $this->assertSame(['Dacin 25 kg'], $berdasarkanNama->viewData('alat')->pluck('nama')->all());

        $berdasarkanJenis = $this->get(route('kader.inventaris.index', ['cari' => 'timbangan']))->assertOk();
        $this->assertSame(['Dacin 25 kg'], $berdasarkanJenis->viewData('alat')->pluck('nama')->all());

        $this->get(route('kader.inventaris.index', ['cari' => 'tidak ada']))
            ->assertOk()
            ->assertSee('Tidak ada alat yang cocok dengan filter.');
    }

    public function test_batas_kalibrasi_tepat_satu_tahun_belum_ditandai(): void
    {
        $tepatSetahun = InventarisAlat::factory()->for($this->posyandu)->create(['tanggal_kalibrasi' => today()->subYear()]);
        $lewatSehari = InventarisAlat::factory()->for($this->posyandu)->create(['tanggal_kalibrasi' => today()->subYear()->subDay()]);

        $this->assertFalse($tepatSetahun->fresh()->isPerluKalibrasi(), 'Kalibrasi tepat satu tahun lalu masih berlaku.');
        $this->assertTrue($lewatSehari->fresh()->isPerluKalibrasi(), 'Lewat satu hari dari setahun perlu kalibrasi ulang.');
        $this->assertSame([$lewatSehari->id], InventarisAlat::query()->perluPerhatian()->pluck('id')->all());
    }

    public function test_admin_melihat_alat_semua_posyandu_dan_dapat_memfilter(): void
    {
        $posyanduLain = Posyandu::factory()->create(['nama' => 'Posyandu Mawar']);
        InventarisAlat::factory()->for($this->posyandu)->create(['nama' => 'Dacin Melati']);
        InventarisAlat::factory()->for($posyanduLain)->create(['nama' => 'Dacin Mawar']);

        $this->actingAs(User::factory()->create(['role' => 'admin', 'aktif' => true]));

        $this->get(route('admin.inventaris.index'))
            ->assertOk()
            ->assertSee('Dacin Melati')
            ->assertSee('Dacin Mawar');

        $respons = $this->get(route('admin.inventaris.index', ['posyandu_id' => $posyanduLain->id]))->assertOk();
        $this->assertSame(['Dacin Mawar'], $respons->viewData('alat')->pluck('nama')->all());
    }

    // (U) Ubah kondisi dan tanggal kalibrasi

    public function test_kader_dapat_mengubah_kondisi_dan_tanggal_kalibrasi(): void
    {
        $alat = InventarisAlat::factory()->for($this->posyandu)->create($this->payload());

        $this->put(route('kader.inventaris.update', $alat), $this->payload([
            'kondisi' => InventarisAlat::KONDISI_RUSAK,
            'tanggal_kalibrasi' => now()->subDays(2)->toDateString(),
        ]))->assertRedirect(route('kader.inventaris.index'))
            ->assertSessionHas('sukses');

        $alat->refresh();
        $this->assertTrue($alat->isRusak());
        $this->assertSame(now()->subDays(2)->toDateString(), $alat->tanggal_kalibrasi->toDateString());
    }

    // (D) Hapus

    public function test_kader_dapat_menghapus_alat(): void
    {
        $alat = InventarisAlat::factory()->for($this->posyandu)->create();

        $this->delete(route('kader.inventaris.destroy', $alat))
            ->assertRedirect(route('kader.inventaris.index'))
            ->assertSessionHas('sukses');

        $this->assertModelMissing($alat);
    }

    // Pembatasan akses

    public function test_kader_tidak_dapat_mengelola_alat_posyandu_lain(): void
    {
        $alatLain = InventarisAlat::factory()->create();

        $this->get(route('kader.inventaris.edit', $alatLain))->assertForbidden();
        $this->put(route('kader.inventaris.update', $alatLain), $this->payload())->assertForbidden();
        $this->delete(route('kader.inventaris.destroy', $alatLain))->assertForbidden();

        $this->assertModelExists($alatLain);
    }

    public function test_akses_per_role(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kader', 'aktif' => true]));
        $this->get(route('kader.inventaris.index'))->assertForbidden(); // kader tanpa profil kader

        $this->actingAs(User::factory()->create(['role' => 'orang_tua', 'aktif' => true]));
        $this->get(route('kader.inventaris.index'))->assertForbidden();
        $this->get(route('admin.inventaris.index'))->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'admin', 'aktif' => true]));
        $this->get(route('kader.inventaris.create'))->assertForbidden();

        auth()->logout();
        $this->get(route('kader.inventaris.index'))->assertRedirect(route('login'));
    }
}
