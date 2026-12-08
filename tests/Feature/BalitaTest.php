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
 * PBI-05 Kelola Data Balita (PSKC-5).
 */
class BalitaTest extends TestCase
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
            'status_verifikasi' => OrangTua::STATUS_TERVERIFIKASI,
        ], $ubah));
    }

    private function dataBalita(OrangTua $orangTua, array $ubah = []): array
    {
        return array_merge([
            'orang_tua_id' => $orangTua->id,
            'nama' => 'Aisyah Balita',
            'tgl_lahir' => '2025-01-15',
            'jenis_kelamin' => 'P',
        ], $ubah);
    }

    public function test_kader_dapat_membuat_balita_baru(): void
    {
        $orangTua = $this->buatOrangTua();

        $this->post(route('kader.balita.store'), $this->dataBalita($orangTua))
            ->assertRedirect(route('kader.balita.index'));

        $this->assertDatabaseHas('balita', [
            'orang_tua_id' => $orangTua->id,
            'posyandu_id' => $this->kader->posyandu_id,
            'nama' => 'Aisyah Balita',
            'jenis_kelamin' => 'P',
            'status' => Balita::STATUS_AKTIF,
        ]);
    }

    public function test_tanggal_lahir_tidak_boleh_di_masa_depan_dan_umur_maksimal_59_bulan(): void
    {
        $orangTua = $this->buatOrangTua();

        $this->post(route('kader.balita.store'), $this->dataBalita($orangTua, [
            'tgl_lahir' => now()->addDay()->toDateString(),
        ]))->assertSessionHasErrors('tgl_lahir');

        $this->post(route('kader.balita.store'), $this->dataBalita($orangTua, [
            'nama' => 'Balita Terlalu Tua',
            'tgl_lahir' => now()->subYears(6)->toDateString(),
        ]))->assertSessionHasErrors('tgl_lahir');
    }

    public function test_orang_tua_belum_terverifikasi_tidak_dapat_dipilih(): void
    {
        $orangTua = $this->buatOrangTua([
            'status_verifikasi' => OrangTua::STATUS_MENUNGGU,
        ]);

        $this->post(route('kader.balita.store'), $this->dataBalita($orangTua))
            ->assertSessionHasErrors('orang_tua_id');
    }

    public function test_kader_dapat_mengubah_dan_mengarsipkan_balita(): void
    {
        $orangTua = $this->buatOrangTua();
        $balita = Balita::create([
            'orang_tua_id' => $orangTua->id,
            'posyandu_id' => $this->kader->posyandu_id,
            'nama' => 'Balita Lama',
            'tgl_lahir' => '2025-01-15',
            'jenis_kelamin' => 'L',
            'status' => Balita::STATUS_AKTIF,
        ]);

        $this->put(route('kader.balita.update', $balita), [
            'orang_tua_id' => $orangTua->id,
            'nama' => 'Balita Pindahan',
            'tgl_lahir' => '2025-01-15',
            'jenis_kelamin' => 'L',
            'status' => Balita::STATUS_ARSIP,
            'alasan_arsip' => 'Pindah domisili.',
        ])->assertRedirect(route('kader.balita.index'));

        $this->assertDatabaseHas('balita', [
            'id' => $balita->id,
            'nama' => 'Balita Pindahan',
            'status' => Balita::STATUS_ARSIP,
            'alasan_arsip' => 'Pindah domisili.',
        ]);
    }

    public function test_pengarsipan_memerlukan_alasan(): void
    {
        $orangTua = $this->buatOrangTua();
        $balita = Balita::create([
            'orang_tua_id' => $orangTua->id,
            'posyandu_id' => $this->kader->posyandu_id,
            'nama' => 'Balita Uji',
            'tgl_lahir' => '2025-01-15',
            'jenis_kelamin' => 'P',
            'status' => Balita::STATUS_AKTIF,
        ]);

        $this->put(route('kader.balita.update', $balita), [
            'orang_tua_id' => $orangTua->id,
            'nama' => 'Balita Uji',
            'tgl_lahir' => '2025-01-15',
            'jenis_kelamin' => 'P',
            'status' => Balita::STATUS_ARSIP,
            'alasan_arsip' => '',
        ])->assertSessionHasErrors('alasan_arsip');
    }

    public function test_kader_hanya_dapat_mengelola_balita_satu_posyandu(): void
    {
        $posyanduLain = Posyandu::factory()->create();
        $orangTua = $this->buatOrangTua(['posyandu_id' => $posyanduLain->id]);
        $balita = Balita::create([
            'orang_tua_id' => $orangTua->id,
            'posyandu_id' => $posyanduLain->id,
            'nama' => 'Balita Posyandu Lain',
            'tgl_lahir' => '2025-01-15',
            'jenis_kelamin' => 'L',
            'status' => Balita::STATUS_AKTIF,
        ]);

        $this->get(route('kader.balita.show', $balita))->assertForbidden();
        $this->delete(route('kader.balita.destroy', $balita))->assertForbidden();
    }

    public function test_kader_dapat_menghapus_balita_dengan_konfirmasi(): void
    {
        $orangTua = $this->buatOrangTua();
        $balita = Balita::create([
            'orang_tua_id' => $orangTua->id,
            'posyandu_id' => $this->kader->posyandu_id,
            'nama' => 'Balita Salah Input',
            'tgl_lahir' => '2025-01-15',
            'jenis_kelamin' => 'L',
            'status' => Balita::STATUS_AKTIF,
        ]);

        $this->delete(route('kader.balita.destroy', $balita))
            ->assertRedirect(route('kader.balita.index'))
            ->assertSessionHas('sukses');

        $this->assertSoftDeleted('balita', ['id' => $balita->id]);
    }

    public function test_orang_tua_hanya_melihat_anaknya_sendiri(): void
    {
        $orangTua = $this->buatOrangTua();
        $balitaSendiri = Balita::create([
            'orang_tua_id' => $orangTua->id,
            'posyandu_id' => $this->kader->posyandu_id,
            'nama' => 'Anak Sendiri',
            'tgl_lahir' => '2025-01-15',
            'jenis_kelamin' => 'P',
            'status' => Balita::STATUS_AKTIF,
        ]);
        $orangTuaLain = $this->buatOrangTua();
        $balitaLain = Balita::create([
            'orang_tua_id' => $orangTuaLain->id,
            'posyandu_id' => $this->kader->posyandu_id,
            'nama' => 'Anak Orang Lain',
            'tgl_lahir' => '2025-02-15',
            'jenis_kelamin' => 'L',
            'status' => Balita::STATUS_AKTIF,
        ]);

        $this->actingAs($orangTua->user)
            ->get(route('orang-tua.balita.show', $balitaSendiri))
            ->assertOk();

        $this->get(route('orang-tua.balita.show', $balitaLain))->assertForbidden();
    }
}
