<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\DataKelahiran;
use App\Models\Kader;
use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * PBI-06 Kelola Data Kelahiran Balita (PSKC-6).
 */
class DataKelahiranTest extends TestCase
{
    use RefreshDatabase;

    private Kader $kader;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->kader = Kader::factory()->create();
        $this->actingAs($this->kader->user);
    }

    private function buatBalita(?Posyandu $posyandu = null): Balita
    {
        $posyandu ??= $this->kader->posyandu;
        $userOrangTua = User::factory()->create([
            'role' => 'orang_tua',
            'aktif' => true,
        ]);
        $orangTua = OrangTua::create([
            'user_id' => $userOrangTua->id,
            'posyandu_id' => $posyandu->id,
            'alamat' => 'Alamat Uji',
            'telepon' => '081200000001',
            'status_verifikasi' => OrangTua::STATUS_TERVERIFIKASI,
        ]);

        return Balita::create([
            'orang_tua_id' => $orangTua->id,
            'posyandu_id' => $posyandu->id,
            'nama' => 'Balita Kelahiran',
            'tgl_lahir' => '2025-01-15',
            'jenis_kelamin' => 'P',
            'status' => Balita::STATUS_AKTIF,
        ]);
    }

    private function dataKelahiran(Balita $balita, array $ubah = []): array
    {
        return array_merge([
            'balita_id' => $balita->id,
            'berat_lahir_gram' => 2300,
            'panjang_lahir_cm' => 48,
            'usia_kehamilan_minggu' => 38,
            'tempat_lahir' => 'Puskesmas Uji',
        ], $ubah);
    }

    public function test_kader_dapat_mencatat_data_kelahiran_bblr(): void
    {
        $balita = $this->buatBalita();

        $this->post(route('kader.kelahiran.store'), $this->dataKelahiran($balita))
            ->assertRedirect(route('kader.kelahiran.index'));

        $kelahiran = DataKelahiran::where('balita_id', $balita->id)->firstOrFail();
        $this->assertTrue($kelahiran->isBBLR());
    }

    public function test_satu_balita_hanya_memiliki_satu_data_kelahiran(): void
    {
        $balita = $this->buatBalita();

        $this->post(route('kader.kelahiran.store'), $this->dataKelahiran($balita))
            ->assertRedirect(route('kader.kelahiran.index'));
        $this->post(route('kader.kelahiran.store'), $this->dataKelahiran($balita, [
            'berat_lahir_gram' => 3000,
        ]))->assertSessionHasErrors('balita_id');
    }

    public function test_kader_tidak_dapat_mencatat_balita_posyandu_lain(): void
    {
        $balita = $this->buatBalita(Posyandu::factory()->create());

        $this->post(route('kader.kelahiran.store'), $this->dataKelahiran($balita))
            ->assertSessionHasErrors('balita_id');
    }

    public function test_kader_dapat_mengubah_data_kelahiran(): void
    {
        $balita = $this->buatBalita();
        $kelahiran = DataKelahiran::create($this->dataKelahiran($balita));

        $this->put(route('kader.kelahiran.update', $kelahiran), [
            'berat_lahir_gram' => 3200,
            'panjang_lahir_cm' => 49.5,
            'usia_kehamilan_minggu' => 39,
            'tempat_lahir' => 'Rumah Sakit Uji',
        ])->assertRedirect(route('kader.kelahiran.index'));

        $this->assertDatabaseHas('data_kelahiran', [
            'id' => $kelahiran->id,
            'berat_lahir_gram' => 3200,
            'panjang_lahir_cm' => 49.5,
            'usia_kehamilan_minggu' => 39,
        ]);
    }

    public function test_kader_dapat_menghapus_data_kelahiran(): void
    {
        $balita = $this->buatBalita();
        $kelahiran = DataKelahiran::create($this->dataKelahiran($balita));

        $this->delete(route('kader.kelahiran.destroy', $kelahiran))
            ->assertRedirect(route('kader.kelahiran.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('data_kelahiran', ['id' => $kelahiran->id]);
    }

    public function test_kader_hanya_dapat_mengakses_data_kelahiran_posyandunya(): void
    {
        $balita = $this->buatBalita(Posyandu::factory()->create());
        $kelahiran = DataKelahiran::create($this->dataKelahiran($balita));

        $this->get(route('kader.kelahiran.edit', $kelahiran))->assertForbidden();
        $this->delete(route('kader.kelahiran.destroy', $kelahiran))->assertForbidden();
    }
}
