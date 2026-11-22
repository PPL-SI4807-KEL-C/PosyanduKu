<?php

namespace Tests\Feature;

use App\Models\JenisVaksin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JenisVaksinTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Master jenis vaksin hanya dikelola admin yang login dan aktif.
        $this->actingAs(User::factory()->create(['role' => 'admin', 'aktif' => true]));
    }

    public function test_tamu_dan_kader_tidak_dapat_membuka_jenis_vaksin(): void
    {
        auth()->logout();
        $this->get(route('vaksin.index'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => 'kader', 'aktif' => true]));
        $this->get(route('vaksin.index'))->assertForbidden();
    }

    public function test_halaman_index_vaksin_dapat_diakses(): void
    {
        $response = $this->get(route('vaksin.index'));
        $response->assertStatus(200);
        $response->assertSee('Daftar Jenis Vaksin');
    }

    public function test_halaman_tambah_vaksin_dapat_diakses(): void
    {
        $response = $this->get(route('vaksin.create'));
        $response->assertStatus(200);
        $response->assertSee('Tambah Jenis Vaksin');
    }

    public function test_dapat_menambah_jenis_vaksin_baru(): void
    {
        $data = [
            'nama' => 'Rotavirus',
            'dosis_ke' => 1,
            'usia_pemberian_bulan' => 2,
        ];

        $response = $this->post(route('vaksin.store'), $data);
        $response->assertRedirect(route('vaksin.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('jenis_vaksin', [
            'nama' => 'Rotavirus',
            'dosis_ke' => 1,
            'usia_pemberian_bulan' => 2,
            'aktif' => true,
        ]);
    }

    public function test_validasi_duplikat_nama_dan_dosis(): void
    {
        JenisVaksin::create([
            'nama' => 'BCG',
            'dosis_ke' => 1,
            'usia_pemberian_bulan' => 1,
        ]);

        $response = $this->post(route('vaksin.store'), [
            'nama' => 'BCG',
            'dosis_ke' => 1,
            'usia_pemberian_bulan' => 1,
        ]);

        $response->assertSessionHasErrors(['nama']);
    }

    public function test_dapat_mengubah_status_aktif_vaksin(): void
    {
        $vaksin = JenisVaksin::create([
            'nama' => 'Polio IPV',
            'dosis_ke' => 1,
            'usia_pemberian_bulan' => 4,
            'aktif' => true,
        ]);

        $response = $this->patch(route('vaksin.toggle', $vaksin));
        $response->assertRedirect(route('vaksin.index'));

        $this->assertDatabaseHas('jenis_vaksin', [
            'id' => $vaksin->id,
            'aktif' => false,
        ]);
    }
}
