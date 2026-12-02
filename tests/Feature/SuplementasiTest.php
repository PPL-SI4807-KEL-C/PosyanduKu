<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Kader;
use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\Suplementasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuplementasiTest extends TestCase
{
    use RefreshDatabase;

    private User $userKader;

    private Kader $kader;

    private Balita $balita;

    private OrangTua $orangTua;

    protected function setUp(): void
    {
        parent::setUp();

        $posyandu = Posyandu::create([
            'nama' => 'Posyandu Melati',
            'alamat' => 'Jl. Mawar No. 1',
            'wilayah' => 'RW 01',
            'status' => 'aktif',
        ]);

        $this->userKader = User::create([
            'name' => 'Kader Budi',
            'email' => 'kader@posyandu.test',
            'password' => bcrypt('password'),
            'role' => 'kader',
            'aktif' => true,
        ]);

        $this->kader = Kader::create([
            'user_id' => $this->userKader->id,
            'posyandu_id' => $posyandu->id,
            'telepon' => '08123456789',
        ]);

        $userOrangTua = User::create([
            'name' => 'Ibu Ani',
            'email' => 'ortu@posyandu.test',
            'password' => bcrypt('password'),
            'role' => 'orang_tua',
            'aktif' => true,
        ]);

        $this->orangTua = OrangTua::create([
            'user_id' => $userOrangTua->id,
            'posyandu_id' => $posyandu->id,
            'alamat' => 'Jl. Melati No. 2',
            'telepon' => '08123456780',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $this->balita = Balita::create([
            'orang_tua_id' => $this->orangTua->id,
            'posyandu_id' => $posyandu->id,
            'nama' => 'Adik Bayi',
            'tgl_lahir' => today()->subMonths(6)->toDateString(),
            'jenis_kelamin' => 'L',
            'status' => 'aktif',
        ]);
    }

    public function test_kader_dapat_mencatat_vitamin_a_sesuai_umur_balita(): void
    {
        $response = $this->actingAs($this->userKader)->post(route('kader.suplementasi.store'), [
            'balita_id' => $this->balita->id,
            'jenis' => Suplementasi::JENIS_VITAMIN_A_BIRU,
            'tanggal' => today()->toDateString(),
            'dosis' => '1 kapsul',
        ]);

        $response->assertRedirect(route('kader.suplementasi.index'));
        $this->assertDatabaseHas('suplementasi', [
            'balita_id' => $this->balita->id,
            'kader_id' => $this->kader->id,
            'jenis' => Suplementasi::JENIS_VITAMIN_A_BIRU,
            'dosis' => '1 kapsul',
        ]);
    }

    public function test_vitamin_a_harus_sesuai_kelompok_umur_saat_pemberian(): void
    {
        $this->actingAs($this->userKader)
            ->post(route('kader.suplementasi.store'), [
                'balita_id' => $this->balita->id,
                'jenis' => Suplementasi::JENIS_VITAMIN_A_MERAH,
                'tanggal' => today()->toDateString(),
                'dosis' => '1 kapsul',
            ])
            ->assertSessionHasErrors('jenis');

        $balita12Bulan = Balita::create([
            'orang_tua_id' => $this->orangTua->id,
            'posyandu_id' => $this->balita->posyandu_id,
            'nama' => 'Balita 12 Bulan',
            'tgl_lahir' => today()->subMonths(12)->toDateString(),
            'jenis_kelamin' => 'P',
            'status' => 'aktif',
        ]);

        $this->post(route('kader.suplementasi.store'), [
            'balita_id' => $balita12Bulan->id,
            'jenis' => Suplementasi::JENIS_VITAMIN_A_MERAH,
            'tanggal' => today()->toDateString(),
            'dosis' => '1 kapsul',
        ])->assertRedirect(route('kader.suplementasi.index'));

        $this->post(route('kader.suplementasi.store'), [
            'balita_id' => $balita12Bulan->id,
            'jenis' => Suplementasi::JENIS_VITAMIN_A_BIRU,
            'tanggal' => today()->toDateString(),
            'dosis' => '1 kapsul',
        ])->assertSessionHasErrors('jenis');
    }

    public function test_tanggal_pemberian_tidak_boleh_sebelum_lahir_atau_masa_depan(): void
    {
        $this->actingAs($this->userKader)
            ->post(route('kader.suplementasi.store'), [
                'balita_id' => $this->balita->id,
                'jenis' => Suplementasi::JENIS_OBAT_CACING,
                'tanggal' => today()->subYear()->toDateString(),
                'dosis' => '1 dosis',
            ])
            ->assertSessionHasErrors('tanggal');

        $this->post(route('kader.suplementasi.store'), [
            'balita_id' => $this->balita->id,
            'jenis' => Suplementasi::JENIS_OBAT_CACING,
            'tanggal' => today()->addDay()->toDateString(),
            'dosis' => '1 dosis',
        ])->assertSessionHasErrors('tanggal');
    }

    public function test_kader_hanya_melihat_data_posyandunya(): void
    {
        $balitaLuar = $this->buatBalitaPosyanduLain();
        $catatanLuar = $this->buatCatatan($balitaLuar, 'Catatan Rahasia');

        $response = $this->actingAs($this->userKader)->get(route('kader.suplementasi.index'));

        $response->assertOk();
        $response->assertDontSee('Catatan Rahasia');
        $this->get(route('kader.suplementasi.edit', $catatanLuar))->assertNotFound();
    }

    public function test_riwayat_dan_rekap_dapat_difilter_per_periode(): void
    {
        $this->buatCatatan($this->balita, 'Periode sekarang');
        $catatanLama = $this->buatCatatan($this->balita, 'Periode sebelumnya');
        $catatanLama->update(['tanggal' => today()->subMonth()->toDateString()]);

        $response = $this->actingAs($this->userKader)
            ->get(route('kader.suplementasi.index'));

        $response->assertOk()
            ->assertSee('Periode sekarang')
            ->assertDontSee('Periode sebelumnya')
            ->assertViewHas('rekap', fn ($rekap) => (int) $rekap[Suplementasi::JENIS_OBAT_CACING] === 1);
    }

    public function test_orang_tua_hanya_melihat_catatan_anaknya(): void
    {
        $anakLain = $this->buatBalitaOrangTuaLain();
        $this->buatCatatan($this->balita, 'Catatan Anak Saya');
        $this->buatCatatan($anakLain, 'Catatan Anak Orang Lain');

        $response = $this->actingAs($this->orangTua->user)->get(route('orang-tua.suplementasi.index'));

        $response->assertOk();
        $response->assertSee('Catatan Anak Saya');
        $response->assertDontSee('Catatan Anak Orang Lain');
    }

    public function test_orang_tua_belum_terverifikasi_tidak_dapat_melihat_riwayat(): void
    {
        $this->orangTua->update(['status_verifikasi' => OrangTua::STATUS_MENUNGGU]);

        $this->actingAs($this->orangTua->user)
            ->get(route('orang-tua.suplementasi.index'))
            ->assertForbidden();
    }

    public function test_kader_dapat_mengoreksi_dan_menghapus_catatan(): void
    {
        $catatan = $this->buatCatatan($this->balita);

        $this->actingAs($this->userKader)
            ->put(route('kader.suplementasi.update', $catatan), [
                'balita_id' => $this->balita->id,
                'jenis' => Suplementasi::JENIS_VITAMIN_A_BIRU,
                'tanggal' => today()->toDateString(),
                'dosis' => '2 kapsul',
            ])
            ->assertRedirect(route('kader.suplementasi.show', $catatan));

        $this->assertDatabaseHas('suplementasi', [
            'id' => $catatan->id,
            'dosis' => '2 kapsul',
        ]);

        $this->delete(route('kader.suplementasi.destroy', $catatan))
            ->assertRedirect(route('kader.suplementasi.index'));

        $this->assertDatabaseMissing('suplementasi', ['id' => $catatan->id]);
    }

    private function buatBalitaPosyanduLain(): Balita
    {
        $posyandu = Posyandu::create([
            'nama' => 'Posyandu Anggrek',
            'alamat' => 'Jl. Kenanga No. 2',
            'wilayah' => 'RW 02',
            'status' => 'aktif',
        ]);
        $user = User::create([
            'name' => 'Orang Tua Lain',
            'email' => 'ortu-lain@posyandu.test',
            'password' => bcrypt('password'),
            'role' => 'orang_tua',
            'aktif' => true,
        ]);
        $orangTua = OrangTua::create([
            'user_id' => $user->id,
            'posyandu_id' => $posyandu->id,
            'alamat' => 'Jl. Kenanga No. 3',
            'telepon' => '08123456781',
            'status_verifikasi' => 'terverifikasi',
        ]);

        return Balita::create([
            'orang_tua_id' => $orangTua->id,
            'posyandu_id' => $posyandu->id,
            'nama' => 'Balita Posyandu Lain',
            'tgl_lahir' => today()->subMonths(12)->toDateString(),
            'jenis_kelamin' => 'L',
            'status' => 'aktif',
        ]);
    }

    private function buatBalitaOrangTuaLain(): Balita
    {
        $user = User::create([
            'name' => 'Orang Tua Lain',
            'email' => 'ortu-lain@posyandu.test',
            'password' => bcrypt('password'),
            'role' => 'orang_tua',
            'aktif' => true,
        ]);
        $orangTua = OrangTua::create([
            'user_id' => $user->id,
            'posyandu_id' => $this->balita->posyandu_id,
            'alamat' => 'Jl. Melati No. 3',
            'telepon' => '08123456782',
            'status_verifikasi' => 'terverifikasi',
        ]);

        return Balita::create([
            'orang_tua_id' => $orangTua->id,
            'posyandu_id' => $this->balita->posyandu_id,
            'nama' => 'Anak Milik Orang Tua Lain',
            'tgl_lahir' => today()->subMonths(12)->toDateString(),
            'jenis_kelamin' => 'P',
            'status' => 'aktif',
        ]);
    }

    private function buatCatatan(Balita $balita, string $dosis = '1 dosis'): Suplementasi
    {
        return Suplementasi::create([
            'balita_id' => $balita->id,
            'kader_id' => $this->kader->id,
            'jenis' => Suplementasi::JENIS_OBAT_CACING,
            'tanggal' => today()->toDateString(),
            'dosis' => $dosis,
        ]);
    }
}
