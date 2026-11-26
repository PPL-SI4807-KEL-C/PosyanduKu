<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Kader;
use App\Models\KunjunganRumah;
use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * PBI-17 Kelola Kunjungan Rumah (PSKC-17).
 */
class KunjunganRumahTest extends TestCase
{
    use RefreshDatabase;

    private Kader $kader;

    private Balita $balita;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $posyandu = Posyandu::factory()->create();
        $userKader = User::factory()->create(['role' => 'kader', 'aktif' => true]);
        $this->kader = Kader::create([
            'user_id' => $userKader->id,
            'posyandu_id' => $posyandu->id,
            'telepon' => '081200000001',
        ]);

        $this->balita = $this->buatBalita($posyandu, 'Adik Bayi');

        $this->actingAs($userKader);
    }

    private function buatBalita(Posyandu $posyandu, string $nama): Balita
    {
        $orangTua = OrangTua::create([
            'user_id' => User::factory()->create(['role' => 'orang_tua', 'aktif' => true])->id,
            'posyandu_id' => $posyandu->id,
            'alamat' => 'Jl. Uji',
            'telepon' => '081200000002',
            'status_verifikasi' => 'terverifikasi',
        ]);

        return Balita::create([
            'orang_tua_id' => $orangTua->id,
            'posyandu_id' => $posyandu->id,
            'nama' => $nama,
            'tgl_lahir' => now()->subMonths(10)->toDateString(),
            'jenis_kelamin' => 'L',
            'status' => 'aktif',
        ]);
    }

    private function buatKunjungan(?Balita $balita = null): KunjunganRumah
    {
        return KunjunganRumah::create([
            'balita_id' => ($balita ?? $this->balita)->id,
            'kader_id' => $this->kader->id,
            'tanggal' => now()->subDay()->toDateString(),
            'tujuan' => 'tidak_hadir',
            'hasil' => 'Balita sedang demam, dijadwalkan hadir bulan depan.',
        ]);
    }

    public function test_kader_dapat_mencatat_kunjungan_rumah(): void
    {
        $this->post(route('kunjungan.store'), [
            'balita_id' => $this->balita->id,
            'tanggal' => now()->toDateString(),
            'tujuan' => 'edukasi',
            'hasil' => 'Edukasi MPASI kepada ibu.',
        ])->assertRedirect(route('kunjungan.index'));

        $this->assertDatabaseHas('kunjungan_rumah', [
            'balita_id' => $this->balita->id,
            'kader_id' => $this->kader->id,
            'tujuan' => 'edukasi',
        ]);
    }

    public function test_tanggal_tujuan_dan_hasil_divalidasi(): void
    {
        $this->post(route('kunjungan.store'), [
            'balita_id' => $this->balita->id,
            'tanggal' => now()->addDay()->toDateString(),
            'tujuan' => 'pengobatan',
            'hasil' => '',
        ])->assertSessionHasErrors(['tanggal', 'tujuan', 'hasil']);

        $this->assertDatabaseCount('kunjungan_rumah', 0);
    }

    public function test_riwayat_kunjungan_dapat_difilter_per_balita(): void
    {
        $balitaLain = $this->buatBalita($this->kader->posyandu, 'Kakak Uji');
        $this->buatKunjungan();
        $this->buatKunjungan($balitaLain);

        $response = $this->get(route('kunjungan.index', ['balita_id' => $this->balita->id]))->assertOk();

        $this->assertCount(1, $response->viewData('kunjunganList'));
        $response->assertSee('Adik Bayi')->assertDontSee('Kakak Uji');
    }

    public function test_kader_dapat_mengubah_kunjungan(): void
    {
        $kunjungan = $this->buatKunjungan();

        $this->put(route('kunjungan.update', $kunjungan), [
            'balita_id' => $this->balita->id,
            'tanggal' => now()->toDateString(),
            'tujuan' => 'edukasi',
            'hasil' => 'Hasil diperbarui.',
        ])->assertRedirect(route('kunjungan.show', $kunjungan));

        $this->assertSame('Hasil diperbarui.', $kunjungan->refresh()->hasil);
    }

    public function test_kader_dapat_menghapus_kunjungan(): void
    {
        $kunjungan = $this->buatKunjungan();

        $this->delete(route('kunjungan.destroy', $kunjungan))->assertRedirect(route('kunjungan.index'));

        $this->assertModelMissing($kunjungan);
    }

    public function test_kader_lain_tidak_dapat_mengakses_kunjungan(): void
    {
        $kunjungan = $this->buatKunjungan();

        $kaderLain = User::factory()->create(['role' => 'kader', 'aktif' => true]);
        Kader::create([
            'user_id' => $kaderLain->id,
            'posyandu_id' => Posyandu::factory()->create()->id,
            'telepon' => '081200000009',
        ]);

        $this->actingAs($kaderLain);

        $this->get(route('kunjungan.index'))->assertOk()->assertDontSee('Adik Bayi');
        $this->get(route('kunjungan.show', $kunjungan))->assertForbidden();
        $this->delete(route('kunjungan.destroy', $kunjungan))->assertForbidden();
        $this->post(route('kunjungan.store'), [
            'balita_id' => $this->balita->id,
            'tanggal' => now()->toDateString(),
            'tujuan' => 'edukasi',
            'hasil' => 'Coba catat balita posyandu lain.',
        ])->assertNotFound();
    }

    public function test_admin_dapat_melihat_tetapi_tidak_dapat_mencatat(): void
    {
        $this->buatKunjungan();

        $this->actingAs(User::factory()->create(['role' => 'admin', 'aktif' => true]));

        $this->get(route('kunjungan.index'))->assertOk()->assertSee('Adik Bayi');
        $this->get(route('kunjungan.create'))->assertForbidden();
    }
}
