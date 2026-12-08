<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Kader;
use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * PBI-04 Kelola dan Verifikasi Data Orang Tua/Wali (PSKC-4).
 */
class OrangTuaTest extends TestCase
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

    private function buatOrangTua(array $ubah = []): OrangTua
    {
        $user = User::factory()->create([
            'role' => 'orang_tua',
            'aktif' => true,
        ]);

        return OrangTua::create(array_merge([
            'user_id' => $user->id,
            'posyandu_id' => $this->kader->posyandu_id,
            'alamat' => 'Jl. Melati No. 1',
            'telepon' => '081234567890',
            'status_verifikasi' => OrangTua::STATUS_MENUNGGU,
        ], $ubah));
    }

    public function test_kader_dapat_memfilter_daftar_orang_tua_per_status_dan_pencarian(): void
    {
        $menunggu = $this->buatOrangTua();
        $menunggu->user->update(['name' => 'Siti Menunggu']);
        $terverifikasi = $this->buatOrangTua([
            'status_verifikasi' => OrangTua::STATUS_TERVERIFIKASI,
        ]);

        $this->get(route('kader.orang-tua.index', ['status' => 'menunggu', 'cari' => 'Siti']))
            ->assertOk()
            ->assertSeeText('Siti Menunggu')
            ->assertDontSeeText($terverifikasi->user->name);
    }

    public function test_kader_dapat_memverifikasi_dan_menolak_orang_tua(): void
    {
        $orangTua = $this->buatOrangTua();

        $this->patch(route('kader.orang-tua.verifikasi', $orangTua))
            ->assertRedirect(route('kader.orang-tua.index'));

        $this->assertDatabaseHas('orang_tua', [
            'id' => $orangTua->id,
            'status_verifikasi' => OrangTua::STATUS_TERVERIFIKASI,
            'diverifikasi_oleh' => $this->kader->user_id,
        ]);

        $this->patch(route('kader.orang-tua.tolak', $orangTua), [
            'alasan_penolakan' => 'Data alamat tidak lengkap.',
        ])->assertRedirect(route('kader.orang-tua.index'));

        $this->assertDatabaseHas('orang_tua', [
            'id' => $orangTua->id,
            'status_verifikasi' => OrangTua::STATUS_DITOLAK,
            'alasan_penolakan' => 'Data alamat tidak lengkap.',
        ]);
    }

    public function test_penolakan_orang_tua_memerlukan_alasan(): void
    {
        $orangTua = $this->buatOrangTua();

        $this->patch(route('kader.orang-tua.tolak', $orangTua), [])
            ->assertSessionHasErrors('alasan_penolakan');
    }

    public function test_kader_dapat_mengubah_data_orang_tua(): void
    {
        $orangTua = $this->buatOrangTua();

        $this->put(route('kader.orang-tua.update', $orangTua), [
            'name' => 'Siti Pembaru',
            'email' => 'siti.pembaru@example.test',
            'telepon' => '081234567891',
            'alamat' => 'Jl. Mawar No. 2',
        ])->assertRedirect(route('kader.orang-tua.index'));

        $this->assertDatabaseHas('users', [
            'id' => $orangTua->user_id,
            'name' => 'Siti Pembaru',
            'email' => 'siti.pembaru@example.test',
        ]);
        $this->assertDatabaseHas('orang_tua', [
            'id' => $orangTua->id,
            'telepon' => '081234567891',
            'alamat' => 'Jl. Mawar No. 2',
        ]);
    }

    public function test_kader_hanya_dapat_mengelola_orang_tua_satu_posyandu(): void
    {
        $posyanduLain = Posyandu::factory()->create();
        $user = User::factory()->create(['role' => 'orang_tua', 'aktif' => true]);
        $orangTua = OrangTua::create([
            'user_id' => $user->id,
            'posyandu_id' => $posyanduLain->id,
            'alamat' => 'Alamat Lain',
            'telepon' => '081200000001',
            'status_verifikasi' => OrangTua::STATUS_MENUNGGU,
        ]);

        $this->get(route('kader.orang-tua.show', $orangTua))->assertForbidden();
        $this->patch(route('kader.orang-tua.verifikasi', $orangTua))->assertForbidden();
    }

    public function test_orang_tua_tidak_dapat_dihapus_bila_sudah_memiliki_balita(): void
    {
        $orangTua = $this->buatOrangTua([
            'status_verifikasi' => OrangTua::STATUS_TERVERIFIKASI,
        ]);
        Balita::create([
            'orang_tua_id' => $orangTua->id,
            'posyandu_id' => $this->kader->posyandu_id,
            'nama' => 'Balita Uji',
            'tgl_lahir' => '2025-01-01',
            'jenis_kelamin' => 'L',
            'status' => Balita::STATUS_AKTIF,
        ]);

        $this->delete(route('kader.orang-tua.destroy', $orangTua))
            ->assertRedirect(route('kader.orang-tua.index'))
            ->assertSessionHas('gagal');

        $this->assertModelExists($orangTua);
    }

    public function test_orang_tua_tanpa_balita_dapat_dihapus_beserta_akun(): void
    {
        $orangTua = $this->buatOrangTua();
        $userId = $orangTua->user_id;

        $this->delete(route('kader.orang-tua.destroy', $orangTua))
            ->assertRedirect(route('kader.orang-tua.index'))
            ->assertSessionHas('sukses');

        $this->assertModelMissing($orangTua);
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }
}
