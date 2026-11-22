<?php

namespace Tests\Feature;

use App\Models\StandarAntropometri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * PBI-07 Kelola Standar Antropometri (PSKC-7).
 */
class StandarAntropometriTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        // Halaman standar antropometri hanya untuk admin yang login dan aktif.
        $this->actingAs(User::factory()->create(['role' => 'admin', 'aktif' => true]));
    }

    private function payloadStandar(array $overrides = []): array
    {
        return array_merge([
            'indeks' => 'BB/U',
            'jenis_kelamin' => 'L',
            'umur_bulan' => 6,
            'sd_min3' => 5.7,
            'sd_min2' => 6.4,
            'sd_min1' => 7.1,
            'median' => 7.9,
            'sd_plus1' => 8.8,
            'sd_plus2' => 9.8,
            'sd_plus3' => 10.9,
        ], $overrides);
    }

    // -----------------------------------------------------------------------
    // (C) Tambah acuan manual & impor CSV
    // -----------------------------------------------------------------------

    public function test_admin_dapat_menambah_baris_standar_antropometri(): void
    {
        $payload = $this->payloadStandar();

        $this->post(route('admin.antropometri.store'), $payload)
            ->assertRedirect(route('admin.antropometri.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('standar_antropometri', [
            'indeks' => 'BB/U',
            'jenis_kelamin' => 'L',
            'umur_bulan' => 6,
            'median' => 7.9,
        ]);
    }

    public function test_kolom_wajib_dan_sd_harus_berurutan_naik(): void
    {
        // Validasi kolom kosong
        $this->post(route('admin.antropometri.store'), [])
            ->assertSessionHasErrors(['indeks', 'jenis_kelamin', 'sd_min3', 'median']);

        // Validasi SD tidak berurutan naik (median lebih kecil dari sd_min1)
        $payloadTidakUrut = $this->payloadStandar([
            'sd_min1' => 8.0,
            'median' => 7.5,
        ]);

        $this->post(route('admin.antropometri.store'), $payloadTidakUrut)
            ->assertSessionHasErrors('sd_min3');
    }

    public function test_admin_dapat_mengimpor_standar_melalui_csv(): void
    {
        $csvContent = "umur_bulan,sd_min3,sd_min2,sd_min1,median,sd_plus1,sd_plus2,sd_plus3\n"
            ."0,2.1,2.5,2.9,3.3,3.9,4.4,5.0\n"
            ."1,2.9,3.4,3.9,4.5,5.1,5.8,6.6\n";

        $file = UploadedFile::fake()->createWithContent('standar_bbu.csv', $csvContent);

        $this->post(route('admin.antropometri.proses-impor'), [
            'indeks' => 'BB/U',
            'jenis_kelamin' => 'L',
            'file_csv' => $file,
        ])->assertRedirect(route('admin.antropometri.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('standar_antropometri', [
            'indeks' => 'BB/U',
            'jenis_kelamin' => 'L',
            'umur_bulan' => 0,
            'median' => 3.3,
        ]);

        $this->assertDatabaseHas('standar_antropometri', [
            'indeks' => 'BB/U',
            'jenis_kelamin' => 'L',
            'umur_bulan' => 1,
            'median' => 4.5,
        ]);
    }

    // -----------------------------------------------------------------------
    // (R) Tampil daftar & filter
    // -----------------------------------------------------------------------

    public function test_daftar_standar_ditampilkan_dan_dapat_difilter(): void
    {
        StandarAntropometri::create($this->payloadStandar(['indeks' => 'BB/U', 'jenis_kelamin' => 'L', 'umur_bulan' => 6]));
        StandarAntropometri::create($this->payloadStandar(['indeks' => 'TB/U', 'jenis_kelamin' => 'P', 'umur_bulan' => 12]));

        $response = $this->get(route('admin.antropometri.index', ['indeks' => 'BB/U', 'jenis_kelamin' => 'L']));
        $response->assertOk();
        $this->assertCount(1, $response->viewData('data'));
        $this->assertSame('BB/U', $response->viewData('data')->first()->indeks);
    }

    public function test_daftar_standar_menggunakan_pagination(): void
    {
        for ($i = 0; $i < 25; $i++) {
            StandarAntropometri::create($this->payloadStandar([
                'indeks' => 'BB/U',
                'jenis_kelamin' => 'L',
                'umur_bulan' => $i,
            ]));
        }

        $response = $this->get(route('admin.antropometri.index'));
        $response->assertOk();
        $this->assertCount(20, $response->viewData('data'));
        $this->assertSame(25, $response->viewData('data')->total());
    }

    // -----------------------------------------------------------------------
    // (U) Ubah baris
    // -----------------------------------------------------------------------

    public function test_admin_dapat_mengubah_nilai_sd_standar(): void
    {
        $standar = StandarAntropometri::create($this->payloadStandar());

        $this->put(route('admin.antropometri.update', $standar), [
            'sd_min3' => 5.8,
            'sd_min2' => 6.5,
            'sd_min1' => 7.2,
            'median' => 8.0,
            'sd_plus1' => 8.9,
            'sd_plus2' => 9.9,
            'sd_plus3' => 11.0,
        ])->assertRedirect(route('admin.antropometri.index'))
            ->assertSessionHas('sukses');

        $this->assertEquals(8.0, (float) $standar->refresh()->median);
    }

    public function test_ubah_dengan_sd_tidak_urut_akan_ditolak(): void
    {
        $standar = StandarAntropometri::create($this->payloadStandar());

        $this->put(route('admin.antropometri.update', $standar), [
            'sd_min3' => 9.0, // lebih besar dari median!
            'sd_min2' => 6.5,
            'sd_min1' => 7.2,
            'median' => 8.0,
            'sd_plus1' => 8.9,
            'sd_plus2' => 9.9,
            'sd_plus3' => 11.0,
        ])->assertSessionHasErrors('sd_min3');
    }

    // -----------------------------------------------------------------------
    // (D) Hapus baris
    // -----------------------------------------------------------------------

    public function test_admin_dapat_menghapus_baris_standar(): void
    {
        $standar = StandarAntropometri::create($this->payloadStandar());

        $this->delete(route('admin.antropometri.destroy', $standar))
            ->assertRedirect(route('admin.antropometri.index'))
            ->assertSessionHas('sukses');

        $this->assertModelMissing($standar);
    }
}
