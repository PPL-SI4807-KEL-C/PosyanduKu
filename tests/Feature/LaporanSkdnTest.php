<?php

namespace Tests\Feature;

use App\Models\Kader;
use App\Models\LaporanSkdn;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * PBI-16 Kelola Laporan SKDN (PSKC-16).
 */
class LaporanSkdnTest extends TestCase
{
    use RefreshDatabase;

    private User $userKader;

    private Kader $kader;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $posyandu = Posyandu::factory()->create(['nama' => 'Posyandu Melati']);
        $this->userKader = User::factory()->create(['role' => 'kader', 'aktif' => true]);
        $this->kader = Kader::create([
            'user_id' => $this->userKader->id,
            'posyandu_id' => $posyandu->id,
            'telepon' => '081200000001',
        ]);

        $this->actingAs($this->userKader);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'bulan' => 5,
            'tahun' => (int) date('Y'),
            's' => 40,
            'k' => 38,
            'd' => 30,
            'n' => 24,
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function buatLaporan(array $overrides = []): LaporanSkdn
    {
        return LaporanSkdn::create(array_merge($this->payload(), [
            'posyandu_id' => $this->kader->posyandu_id,
            'kader_id' => $this->kader->id,
            'status' => 'draft',
        ], $overrides));
    }

    // (C) Isi laporan per periode dengan validasi

    public function test_kader_dapat_membuat_laporan_skdn_sebagai_draft(): void
    {
        $this->post(route('skdn.store'), $this->payload())
            ->assertRedirect(route('skdn.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('laporan_skdn', [
            'posyandu_id' => $this->kader->posyandu_id,
            'kader_id' => $this->kader->id,
            'bulan' => 5,
            's' => 40,
            'status' => 'draft',
        ]);
    }

    public function test_validasi_k_d_tidak_melebihi_s_dan_n_tidak_melebihi_d(): void
    {
        $this->post(route('skdn.store'), $this->payload(['k' => 41, 'd' => 41, 'n' => 42]))
            ->assertSessionHasErrors(['k', 'd', 'n']);

        $this->assertDatabaseCount('laporan_skdn', 0);
    }

    public function test_satu_laporan_per_posyandu_per_periode(): void
    {
        $this->buatLaporan();

        $this->post(route('skdn.store'), $this->payload())
            ->assertSessionHasErrors('bulan');

        $this->assertDatabaseCount('laporan_skdn', 1);
    }

    // (R) Daftar dengan persentase dan unduh PDF

    public function test_daftar_menampilkan_persentase_d_s_dan_n_d(): void
    {
        $this->buatLaporan();

        $this->get(route('skdn.index'))
            ->assertOk()
            ->assertSee('75%')  // D/S = 30/40
            ->assertSee('80%'); // N/D = 24/30
    }

    public function test_laporan_terverifikasi_dapat_diunduh_dalam_pdf(): void
    {
        $laporan = $this->buatLaporan(['status' => 'diverifikasi']);

        $response = $this->get(route('skdn.pdf', $laporan));

        $response->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('content-type'));
    }

    public function test_laporan_belum_terverifikasi_tidak_dapat_diunduh(): void
    {
        $laporan = $this->buatLaporan();

        $this->get(route('skdn.pdf', $laporan))
            ->assertRedirect(route('skdn.show', $laporan))
            ->assertSessionHas('error');
    }

    // (U) Kader mengubah draft; admin memverifikasi atau mengembalikan

    public function test_kader_dapat_mengubah_laporan_draft(): void
    {
        $laporan = $this->buatLaporan();

        $this->put(route('skdn.update', $laporan), $this->payload(['d' => 35]))
            ->assertRedirect(route('skdn.show', $laporan));

        $this->assertSame(35, $laporan->refresh()->d);
    }

    public function test_laporan_yang_sudah_dikirim_tidak_dapat_diubah_kader(): void
    {
        $laporan = $this->buatLaporan(['status' => 'dikirim']);

        $this->put(route('skdn.update', $laporan), $this->payload(['d' => 35]))
            ->assertRedirect(route('skdn.show', $laporan))
            ->assertSessionHas('error');

        $this->assertSame(30, $laporan->refresh()->d);
    }

    public function test_admin_memverifikasi_dan_mengembalikan_dengan_catatan(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);
        $diverifikasi = $this->buatLaporan(['status' => 'dikirim']);
        $dikembalikan = $this->buatLaporan(['status' => 'dikirim', 'bulan' => 6]);

        $this->actingAs($admin);

        $this->patch(route('skdn.verifikasi', $diverifikasi))->assertRedirect(route('skdn.show', $diverifikasi));
        $this->patch(route('skdn.kembalikan', $dikembalikan), [])->assertSessionHasErrors('catatan_admin');
        $this->patch(route('skdn.kembalikan', $dikembalikan), ['catatan_admin' => 'Nilai D perlu dicek ulang.']);

        $this->assertSame('diverifikasi', $diverifikasi->refresh()->status);
        $this->assertSame($admin->id, $diverifikasi->diverifikasi_oleh);
        $this->assertSame('dikembalikan', $dikembalikan->refresh()->status);
        $this->assertSame('Nilai D perlu dicek ulang.', $dikembalikan->catatan_admin);
    }

    public function test_kader_tidak_dapat_memverifikasi_laporannya_sendiri(): void
    {
        $laporan = $this->buatLaporan(['status' => 'dikirim']);

        $this->patch(route('skdn.verifikasi', $laporan))->assertForbidden();

        $this->assertSame('dikirim', $laporan->refresh()->status);
    }

    public function test_admin_tidak_dapat_membuat_laporan(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'aktif' => true]));

        $this->get(route('skdn.create'))->assertForbidden();
    }

    // (D) Hapus selama draft

    public function test_kader_dapat_menghapus_laporan_draft(): void
    {
        $laporan = $this->buatLaporan();

        $this->delete(route('skdn.destroy', $laporan))->assertRedirect(route('skdn.index'));

        $this->assertModelMissing($laporan);
    }

    public function test_laporan_selain_draft_tidak_dapat_dihapus(): void
    {
        $laporan = $this->buatLaporan(['status' => 'diverifikasi']);

        $this->delete(route('skdn.destroy', $laporan))->assertSessionHas('error');

        $this->assertModelExists($laporan);
    }

    public function test_kader_posyandu_lain_tidak_dapat_membuka_laporan(): void
    {
        $laporan = $this->buatLaporan();

        $kaderLain = User::factory()->create(['role' => 'kader', 'aktif' => true]);
        Kader::create([
            'user_id' => $kaderLain->id,
            'posyandu_id' => Posyandu::factory()->create()->id,
            'telepon' => '081200000009',
        ]);

        $this->actingAs($kaderLain);

        $this->get(route('skdn.show', $laporan))->assertForbidden();
        $this->delete(route('skdn.destroy', $laporan))->assertForbidden();
    }
}
