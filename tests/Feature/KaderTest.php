<?php

namespace Tests\Feature;

use App\Models\Kader;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * PBI-02 Kelola Akun Kader (PSKC-2).
 */
class KaderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'aktif' => true]);
    }

    /**
     * @return array<string, mixed>
     */
    private function dataBaru(Posyandu $posyandu, array $ubah = []): array
    {
        return array_merge([
            'name' => 'Kader Melati',
            'email' => 'kader.baru@posyanduku.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'posyandu_id' => $posyandu->id,
            'telepon' => '081200000009',
        ], $ubah);
    }

    public function test_admin_membuat_akun_kader_dengan_kata_sandi_terhash(): void
    {
        $posyandu = Posyandu::factory()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.kader.store'), $this->dataBaru($posyandu))
            ->assertRedirect(route('admin.kader.index'));

        $user = User::where('email', 'kader.baru@posyanduku.test')->firstOrFail();
        $this->assertSame('kader', $user->role);
        $this->assertTrue((bool) $user->aktif);
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertDatabaseHas('kader', ['user_id' => $user->id, 'posyandu_id' => $posyandu->id]);
    }

    public function test_email_kader_harus_unik_dan_data_wajib_diisi(): void
    {
        $posyandu = Posyandu::factory()->create();
        $sudahAda = Kader::factory()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.kader.store'), $this->dataBaru($posyandu, ['email' => $sudahAda->user->email]))
            ->assertSessionHasErrors('email');

        $this->post(route('admin.kader.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'password', 'posyandu_id', 'telepon']);

        $this->assertDatabaseCount('kader', 1);
    }

    public function test_kata_sandi_minimal_8_karakter_dan_harus_dikonfirmasi(): void
    {
        $posyandu = Posyandu::factory()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.kader.store'), $this->dataBaru($posyandu, ['password' => 'pendek', 'password_confirmation' => 'pendek']))
            ->assertSessionHasErrors('password');

        $this->post(route('admin.kader.store'), $this->dataBaru($posyandu, ['password_confirmation' => 'berbeda123']))
            ->assertSessionHasErrors('password');
    }

    public function test_daftar_kader_dapat_difilter_per_posyandu(): void
    {
        $melati = Kader::factory()->create();
        $mawar = Kader::factory()->create();

        $response = $this->actingAs($this->admin())
            ->get(route('admin.kader.index', ['posyandu' => $melati->posyandu_id]));

        $response->assertOk()
            ->assertSee($melati->user->name)
            ->assertDontSee($mawar->user->email);
    }

    public function test_daftar_kader_dapat_dicari_berdasarkan_nama_atau_email(): void
    {
        $siti = Kader::factory()->create();
        $siti->user->update(['name' => 'Siti Aminah', 'email' => 'siti@posyanduku.test']);
        $rina = Kader::factory()->create();
        $rina->user->update(['name' => 'Rina Marlina', 'email' => 'rina@posyanduku.test']);

        $this->actingAs($this->admin());

        $this->get(route('admin.kader.index', ['cari' => 'Aminah']))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertDontSee('Rina Marlina');

        $this->get(route('admin.kader.index', ['cari' => 'rina@']))
            ->assertOk()
            ->assertSee('Rina Marlina')
            ->assertDontSee('Siti Aminah');

        $this->get(route('admin.kader.index', ['cari' => 'tidak ada']))
            ->assertOk()
            ->assertSee('Tidak ada akun kader yang cocok dengan filter.');
    }

    public function test_admin_memindahkan_posyandu_dan_menonaktifkan_kader(): void
    {
        $kader = Kader::factory()->create();
        $posyanduBaru = Posyandu::factory()->create();
        $kataSandiLama = $kader->user->password;

        $this->actingAs($this->admin())
            ->put(route('admin.kader.update', $kader), [
                'name' => 'Kader Pindahan',
                'email' => $kader->user->email,
                'password' => '',
                'password_confirmation' => '',
                'posyandu_id' => $posyanduBaru->id,
                'telepon' => '081299999999',
                'aktif' => '0',
            ])
            ->assertRedirect(route('admin.kader.index'));

        $kader->refresh();
        $this->assertSame($posyanduBaru->id, $kader->posyandu_id);
        $this->assertSame('Kader Pindahan', $kader->user->name);
        $this->assertFalse($kader->isAktif());
        $this->assertSame($kataSandiLama, $kader->user->password, 'Kata sandi kosong tidak mengganti kata sandi lama.');
    }

    public function test_kader_nonaktif_tidak_dapat_login(): void
    {
        $kader = Kader::factory()->nonaktif()->create();

        $this->post(route('login'), ['email' => $kader->user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_kader_aktif_dapat_login(): void
    {
        $kader = Kader::factory()->create();

        $this->post(route('login'), ['email' => $kader->user->email, 'password' => 'password']);

        $this->assertAuthenticatedAs($kader->user);
    }

    public function test_kader_yang_belum_dipakai_dapat_dihapus_beserta_akunnya(): void
    {
        $kader = Kader::factory()->create();
        $userId = $kader->user_id;

        $this->actingAs($this->admin())
            ->delete(route('admin.kader.destroy', $kader))
            ->assertSessionHas('sukses');

        $this->assertModelMissing($kader);
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }

    public function test_kader_yang_sudah_tercatat_di_data_lain_hanya_dapat_dinonaktifkan(): void
    {
        $kader = Kader::factory()->create();
        DB::table('laporan_skdn')->insert([
            'posyandu_id' => $kader->posyandu_id, 'kader_id' => $kader->id,
            'bulan' => 10, 'tahun' => 2026, 's' => 10, 'k' => 9, 'd' => 8, 'n' => 7,
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.kader.destroy', $kader))
            ->assertSessionHas('gagal');

        $this->assertModelExists($kader);
    }

    public function test_hanya_admin_yang_dapat_mengelola_kader(): void
    {
        $kader = Kader::factory()->create();

        $this->actingAs($kader->user)
            ->get(route('admin.kader.index'))
            ->assertForbidden();
    }
}
