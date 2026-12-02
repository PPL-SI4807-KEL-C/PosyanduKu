<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Imunisasi;
use App\Models\JenisVaksin;
use App\Models\Kader;
use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImunisasiTest extends TestCase
{
    use RefreshDatabase;

    private Balita $balita;

    private JenisVaksin $vaksin;

    private Kader $kader;

    private User $userOrtu;

    private Posyandu $posyandu;

    protected function setUp(): void
    {
        parent::setUp();

        $posyandu = Posyandu::create([
            'nama' => 'Posyandu Melati',
            'alamat' => 'Jl. Mawar No. 1',
            'wilayah' => 'RW 01',
            'status' => 'aktif',
        ]);

        $userKader = User::create([
            'name' => 'Kader Budi',
            'email' => 'kader@posyandu.test',
            'password' => bcrypt('password'),
            'role' => 'kader',
            'aktif' => true,
        ]);

        $this->kader = Kader::create([
            'user_id' => $userKader->id,
            'posyandu_id' => $posyandu->id,
            'telepon' => '08123456789',
        ]);

        $this->posyandu = $posyandu;

        // Catatan imunisasi dikelola kader yang login dan aktif.
        $this->actingAs($userKader);

        $userOrtu = $this->userOrtu = User::create([
            'name' => 'Ibu Ani',
            'email' => 'ortu@posyandu.test',
            'password' => bcrypt('password'),
            'role' => 'orang_tua',
            'aktif' => true,
        ]);

        $orangTua = OrangTua::create([
            'user_id' => $userOrtu->id,
            'posyandu_id' => $posyandu->id,
            'alamat' => 'Jl. Melati No. 2',
            'telepon' => '08123456780',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $this->balita = Balita::create([
            'orang_tua_id' => $orangTua->id,
            'posyandu_id' => $posyandu->id,
            'nama' => 'Adik Bayi',
            'tgl_lahir' => now()->subMonths(6)->toDateString(),
            'jenis_kelamin' => 'L',
            'status' => 'aktif',
        ]);

        $this->vaksin = JenisVaksin::create([
            'nama' => 'Hepatitis B (HB0)',
            'dosis_ke' => 1,
            'usia_pemberian_bulan' => 0,
            'aktif' => true,
        ]);
    }

    public function test_halaman_index_imunisasi_dapat_diakses(): void
    {
        $response = $this->get(route('imunisasi.index'));
        $response->assertStatus(200);
        $response->assertSee('Catatan Imunisasi');
    }

    public function test_dapat_mencatat_imunisasi_baru(): void
    {
        $data = [
            'balita_id' => $this->balita->id,
            'jenis_vaksin_id' => $this->vaksin->id,
            'kader_id' => $this->kader->id,
            'tanggal' => now()->toDateString(),
        ];

        $response = $this->post(route('imunisasi.store'), $data);
        $response->assertRedirect(route('imunisasi.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('imunisasi', [
            'balita_id' => $this->balita->id,
            'jenis_vaksin_id' => $this->vaksin->id,
        ]);
    }

    public function test_validasi_duplikat_imunisasi_pada_balita_yang_sama(): void
    {
        Imunisasi::create([
            'balita_id' => $this->balita->id,
            'jenis_vaksin_id' => $this->vaksin->id,
            'kader_id' => $this->kader->id,
            'tanggal' => now()->subDays(5)->toDateString(),
        ]);

        $response = $this->post(route('imunisasi.store'), [
            'balita_id' => $this->balita->id,
            'jenis_vaksin_id' => $this->vaksin->id,
            'kader_id' => $this->kader->id,
            'tanggal' => now()->toDateString(),
        ]);

        $response->assertSessionHasErrors(['jenis_vaksin_id']);
    }

    public function test_tanggal_imunisasi_tidak_boleh_melebihi_hari_ini(): void
    {
        $response = $this->post(route('imunisasi.store'), [
            'balita_id' => $this->balita->id,
            'jenis_vaksin_id' => $this->vaksin->id,
            'kader_id' => $this->kader->id,
            'tanggal' => now()->addDay()->toDateString(),
        ]);

        $response->assertSessionHasErrors(['tanggal']);
    }

    public function test_halaman_detail_imunisasi_dan_jadwal_berikutnya(): void
    {
        $imunisasi = Imunisasi::create([
            'balita_id' => $this->balita->id,
            'jenis_vaksin_id' => $this->vaksin->id,
            'kader_id' => $this->kader->id,
            'tanggal' => now()->subMonths(5)->toDateString(),
        ]);

        $response = $this->get(route('imunisasi.show', $imunisasi));
        $response->assertStatus(200);
        $response->assertSee('Jadwal Imunisasi Berikutnya');
    }

    /**
     * Buat balita milik orang tua lain di posyandu lain beserta catatan imunisasinya.
     */
    private function imunisasiAnakLain(): Imunisasi
    {
        $posyanduLain = Posyandu::create([
            'nama' => 'Posyandu Kenanga',
            'alamat' => 'Jl. Kenanga No. 3',
            'wilayah' => 'RW 02',
            'status' => 'aktif',
        ]);

        $ortuLain = OrangTua::create([
            'user_id' => User::factory()->create(['role' => 'orang_tua', 'aktif' => true])->id,
            'posyandu_id' => $posyanduLain->id,
            'alamat' => 'Jl. Kenanga No. 4',
            'telepon' => '08123456781',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $balitaLain = Balita::create([
            'orang_tua_id' => $ortuLain->id,
            'posyandu_id' => $posyanduLain->id,
            'nama' => 'Anak Tetangga',
            'tgl_lahir' => now()->subMonths(8)->toDateString(),
            'jenis_kelamin' => 'P',
            'status' => 'aktif',
        ]);

        return Imunisasi::create([
            'balita_id' => $balitaLain->id,
            'jenis_vaksin_id' => $this->vaksin->id,
            'kader_id' => $this->kader->id,
            'tanggal' => now()->subDays(3)->toDateString(),
        ]);
    }

    public function test_tamu_tidak_dapat_membuka_catatan_imunisasi(): void
    {
        auth()->logout();

        $this->get(route('imunisasi.index'))->assertRedirect(route('login'));
        $this->get(route('imunisasi.create'))->assertRedirect(route('login'));
    }

    public function test_orang_tua_hanya_melihat_imunisasi_anaknya(): void
    {
        $milikSendiri = Imunisasi::create([
            'balita_id' => $this->balita->id,
            'jenis_vaksin_id' => $this->vaksin->id,
            'kader_id' => $this->kader->id,
            'tanggal' => now()->subDays(5)->toDateString(),
        ]);
        $milikLain = $this->imunisasiAnakLain();

        $this->actingAs($this->userOrtu);

        $this->get(route('orang-tua.imunisasi.index'))
            ->assertOk()
            ->assertSee('Adik Bayi')
            ->assertDontSee('Anak Tetangga')
            ->assertDontSee('+ Catat Imunisasi');

        $this->get(route('orang-tua.imunisasi.show', $milikSendiri))->assertOk();
        $this->get(route('orang-tua.imunisasi.show', $milikLain))->assertForbidden();
        $this->get(route('imunisasi.create'))->assertForbidden();
    }

    public function test_kader_hanya_mengelola_imunisasi_di_posyandunya(): void
    {
        $milikLain = $this->imunisasiAnakLain();

        $this->get(route('imunisasi.index'))->assertOk()->assertDontSee('Anak Tetangga');
        $this->get(route('imunisasi.edit', $milikLain))->assertForbidden();
        $this->delete(route('imunisasi.destroy', $milikLain))->assertForbidden();

        $this->post(route('imunisasi.store'), [
            'balita_id' => $milikLain->balita_id,
            'jenis_vaksin_id' => $this->vaksin->id,
            'kader_id' => $this->kader->id,
            'tanggal' => now()->toDateString(),
        ])->assertSessionHasErrors('balita_id');
    }
}
