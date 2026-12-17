<?php

namespace Tests\Feature;

use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * PBI-01 Kelola Data Posyandu (PSKC-1).
 */
class PosyanduTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        // Halaman posyandu hanya untuk admin yang login dan aktif.
        $this->actingAs($this->pengguna('admin'));
    }

    private function pengguna(string $role): User
    {
        return User::factory()->create(['role' => $role, 'aktif' => true]);
    }

    public function test_admin_dapat_membuka_halaman_posyandu(): void
    {
        $this->actingAs($this->pengguna('admin'))
            ->get(route('admin.posyandu.index'))
            ->assertOk();
    }

    public function test_kader_dan_orang_tua_tidak_dapat_mengelola_posyandu(): void
    {
        $posyandu = Posyandu::factory()->create();

        $this->actingAs($this->pengguna('kader'))
            ->get(route('admin.posyandu.index'))
            ->assertForbidden();

        $this->actingAs($this->pengguna('orang_tua'))
            ->delete(route('admin.posyandu.destroy', $posyandu))
            ->assertForbidden();

        $this->assertModelExists($posyandu);
    }

    public function test_daftar_posyandu_ditampilkan(): void
    {
        $posyandu = Posyandu::factory()->create(['nama' => 'Posyandu Melati 01']);

        $this->get(route('admin.posyandu.index'))
            ->assertOk()
            ->assertSee('Posyandu Melati 01')
            ->assertSee($posyandu->wilayah);
    }

    public function test_daftar_posyandu_dapat_dicari_berdasarkan_nama(): void
    {
        Posyandu::factory()->create(['nama' => 'Posyandu Melati 01']);
        Posyandu::factory()->create(['nama' => 'Posyandu Mawar 02']);

        $this->get(route('admin.posyandu.index', ['cari' => 'melati']))
            ->assertOk()
            ->assertSee('Posyandu Melati 01')
            ->assertDontSee('Posyandu Mawar 02');
    }

    public function test_pencarian_tanpa_hasil_menampilkan_pesan_kosong(): void
    {
        Posyandu::factory()->create(['nama' => 'Posyandu Melati 01']);

        $this->get(route('admin.posyandu.index', ['cari' => 'Anggrek']))
            ->assertOk()
            ->assertSee('Tidak ada posyandu dengan nama “Anggrek”.')
            ->assertDontSee('Posyandu Melati 01');
    }

    public function test_daftar_posyandu_memakai_pagination(): void
    {
        Posyandu::factory()->count(12)->create();

        $response = $this->get(route('admin.posyandu.index'));

        $response->assertOk();
        $this->assertCount(10, $response->viewData('posyandu'));
        $this->assertSame(12, $response->viewData('posyandu')->total());
    }

    public function test_admin_dapat_menambah_posyandu(): void
    {
        $this->post(route('admin.posyandu.store'), [
            'nama' => 'Posyandu Melati 01',
            'alamat' => 'Balai Warga RW 01',
            'wilayah' => 'Kelurahan Sukamaju',
        ])->assertRedirect(route('admin.posyandu.index'));

        $this->assertDatabaseHas('posyandu', [
            'nama' => 'Posyandu Melati 01',
            'wilayah' => 'Kelurahan Sukamaju',
            'status' => Posyandu::STATUS_AKTIF,
        ]);
    }

    public function test_nama_alamat_dan_wilayah_wajib_diisi(): void
    {
        $this->post(route('admin.posyandu.store'), [])
            ->assertSessionHasErrors(['nama', 'alamat', 'wilayah']);

        $this->assertDatabaseCount('posyandu', 0);
    }

    public function test_nama_posyandu_harus_unik_dalam_satu_wilayah(): void
    {
        Posyandu::factory()->create(['nama' => 'Posyandu Melati 01', 'wilayah' => 'Kelurahan Sukamaju']);

        $this->post(route('admin.posyandu.store'), [
            'nama' => 'Posyandu Melati 01',
            'alamat' => 'Balai Warga RW 03',
            'wilayah' => 'Kelurahan Sukamaju',
        ])->assertSessionHasErrors('nama');

        $this->assertDatabaseCount('posyandu', 1);
    }

    public function test_nama_posyandu_boleh_sama_di_wilayah_berbeda(): void
    {
        Posyandu::factory()->create(['nama' => 'Posyandu Melati 01', 'wilayah' => 'Kelurahan Sukamaju']);

        $this->post(route('admin.posyandu.store'), [
            'nama' => 'Posyandu Melati 01',
            'alamat' => 'Balai Warga RW 01',
            'wilayah' => 'Kelurahan Sukasari',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('posyandu', 2);
    }

    public function test_admin_dapat_mengubah_data_dan_menonaktifkan_posyandu(): void
    {
        $posyandu = Posyandu::factory()->create();

        $this->put(route('admin.posyandu.update', $posyandu), [
            'nama' => 'Posyandu Mawar 02',
            'alamat' => 'Balai Warga RW 02',
            'wilayah' => 'Kelurahan Sukamaju',
            'status' => Posyandu::STATUS_NONAKTIF,
        ])->assertRedirect(route('admin.posyandu.index'));

        $posyandu->refresh();
        $this->assertSame('Posyandu Mawar 02', $posyandu->nama);
        $this->assertFalse($posyandu->isAktif());
    }

    public function test_ubah_posyandu_tanpa_mengganti_nama_tidak_dianggap_duplikat(): void
    {
        $posyandu = Posyandu::factory()->create();

        $this->put(route('admin.posyandu.update', $posyandu), [
            'nama' => $posyandu->nama,
            'alamat' => 'Alamat baru',
            'wilayah' => $posyandu->wilayah,
            'status' => Posyandu::STATUS_AKTIF,
        ])->assertSessionHasNoErrors();

        $this->assertSame('Alamat baru', $posyandu->refresh()->alamat);
    }

    public function test_status_posyandu_hanya_aktif_atau_nonaktif(): void
    {
        $posyandu = Posyandu::factory()->create();

        $this->put(route('admin.posyandu.update', $posyandu), [
            'nama' => $posyandu->nama,
            'alamat' => $posyandu->alamat,
            'wilayah' => $posyandu->wilayah,
            'status' => 'dihapus',
        ])->assertSessionHasErrors('status');
    }

    public function test_posyandu_yang_belum_dipakai_dapat_dihapus(): void
    {
        $posyandu = Posyandu::factory()->create();

        $this->delete(route('admin.posyandu.destroy', $posyandu))
            ->assertRedirect(route('admin.posyandu.index'))
            ->assertSessionHas('sukses');

        $this->assertModelMissing($posyandu);
    }

    public function test_posyandu_yang_sudah_dipakai_tidak_dapat_dihapus(): void
    {
        $posyandu = Posyandu::factory()->create();
        $user = User::factory()->create();
        DB::table('kader')->insert([
            'user_id' => $user->id,
            'posyandu_id' => $posyandu->id,
            'telepon' => '081200000001',
        ]);

        $this->delete(route('admin.posyandu.destroy', $posyandu))
            ->assertRedirect(route('admin.posyandu.index'))
            ->assertSessionHas('gagal');

        $this->assertModelExists($posyandu);
    }
}
