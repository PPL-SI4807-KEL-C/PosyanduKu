<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Konsultasi;
use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KonsultasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function buatDataOrangTua(string $nama = 'Siti'): array
    {
        $posyandu = Posyandu::factory()->create();
        $user = User::factory()->create(['role' => 'orang_tua', 'aktif' => true]);
        $orangTua = OrangTua::create([
            'user_id' => $user->id,
            'posyandu_id' => $posyandu->id,
            'alamat' => 'Jl. Uji',
            'telepon' => '081200000001',
            'status_verifikasi' => OrangTua::STATUS_TERVERIFIKASI,
        ]);
        $balita = Balita::create([
            'orang_tua_id' => $orangTua->id,
            'posyandu_id' => $posyandu->id,
            'nama' => "Anak {$nama}",
            'tgl_lahir' => now()->subMonths(12)->toDateString(),
            'jenis_kelamin' => 'P',
            'status' => Balita::STATUS_AKTIF,
        ]);

        return [$user, $orangTua, $balita];
    }

    private function buatPertanyaan(OrangTua $orangTua, Balita $balita): Konsultasi
    {
        return Konsultasi::create([
            'orang_tua_id' => $orangTua->id,
            'balita_id' => $balita->id,
            'judul' => 'Pertanyaan awal',
            'pertanyaan' => 'Anak mengalami demam ringan.',
            'status' => Konsultasi::STATUS_MENUNGGU,
        ]);
    }

    public function test_orang_tua_dapat_membuat_mengubah_dan_menghapus_konsultasi_belum_dijawab(): void
    {
        [$user, $orangTua, $balita] = $this->buatDataOrangTua();
        $this->actingAs($user);

        $this->post(route('orang-tua.konsultasi.store'), [
            'balita_id' => $balita->id,
            'judul' => 'Nafsu makan menurun',
            'pertanyaan' => 'Anak kurang makan dua hari terakhir.',
        ])->assertRedirect(route('orang-tua.konsultasi.index'));

        $konsultasi = Konsultasi::firstOrFail();

        $this->put(route('orang-tua.konsultasi.update', $konsultasi), [
            'balita_id' => $balita->id,
            'judul' => 'Judul diperbarui',
            'pertanyaan' => 'Pertanyaan diperbarui.',
        ])->assertRedirect(route('orang-tua.konsultasi.show', $konsultasi));

        $this->assertSame('Judul diperbarui', $konsultasi->refresh()->judul);

        $this->delete(route('orang-tua.konsultasi.destroy', $konsultasi))
            ->assertRedirect(route('orang-tua.konsultasi.index'));

        $this->assertModelMissing($konsultasi);
    }

    public function test_orang_tua_tidak_dapat_mengakses_atau_memilih_balita_orang_lain(): void
    {
        [$userSiti, $orangTuaSiti, $balitaSiti] = $this->buatDataOrangTua('Siti');
        [$userRina, $orangTuaRina, $balitaRina] = $this->buatDataOrangTua('Rina');
        $pertanyaanRina = $this->buatPertanyaan($orangTuaRina, $balitaRina);

        $this->actingAs($userSiti);

        $this->get(route('orang-tua.konsultasi.show', $pertanyaanRina))->assertForbidden();
        $this->post(route('orang-tua.konsultasi.store'), [
            'balita_id' => $balitaRina->id,
            'judul' => 'Pertanyaan tidak sah',
            'pertanyaan' => 'Mencoba memakai anak orang lain.',
        ])->assertSessionHasErrors('balita_id');

        $this->assertDatabaseCount('konsultasi', 1);
    }

    public function test_bidan_dapat_melihat_dan_menjawab_semua_konsultasi(): void
    {
        [, $orangTua, $balita] = $this->buatDataOrangTua();
        $konsultasi = $this->buatPertanyaan($orangTua, $balita);
        $bidan = User::factory()->create(['role' => 'admin', 'aktif' => true]);

        $this->actingAs($bidan);

        $this->get(route('admin.konsultasi.index'))->assertOk()->assertSee('Pertanyaan awal');
        $this->patch(route('admin.konsultasi.jawab', $konsultasi), [
            'jawaban' => 'Pantau suhu dan segera periksakan jika demam bertambah.',
        ])->assertRedirect(route('admin.konsultasi.show', $konsultasi));

        $konsultasi->refresh();
        $this->assertSame(Konsultasi::STATUS_DITUTUP, $konsultasi->status);
        $this->assertSame($bidan->id, $konsultasi->dijawab_oleh);
        $this->assertNotNull($konsultasi->jawaban);
    }

    public function test_konsultasi_yang_sudah_dijawab_tidak_dapat_diubah_atau_dihapus(): void
    {
        [$user, $orangTua, $balita] = $this->buatDataOrangTua();
        $konsultasi = $this->buatPertanyaan($orangTua, $balita);
        $konsultasi->update([
            'jawaban' => 'Sudah dijawab.',
            'status' => Konsultasi::STATUS_DITUTUP,
            'dijawab_oleh' => User::factory()->create(['role' => 'admin'])->id,
        ]);

        $this->actingAs($user);

        $this->put(route('orang-tua.konsultasi.update', $konsultasi), [
            'balita_id' => $balita->id,
            'judul' => 'Diubah',
            'pertanyaan' => 'Tidak boleh diubah.',
        ])->assertRedirect();

        $this->delete(route('orang-tua.konsultasi.destroy', $konsultasi))->assertRedirect();

        $this->assertSame('Pertanyaan awal', $konsultasi->refresh()->judul);
        $this->assertModelExists($konsultasi);
    }

    public function test_judul_dan_isi_pertanyaan_wajib(): void
    {
        [$user, , $balita] = $this->buatDataOrangTua();
        $this->actingAs($user);

        $this->from(route('orang-tua.konsultasi.create'))
            ->post(route('orang-tua.konsultasi.store'), [
                'balita_id' => $balita->id,
                'judul' => '',
                'pertanyaan' => '',
            ])
            ->assertRedirect(route('orang-tua.konsultasi.create'))
            ->assertSessionHasErrors(['judul', 'pertanyaan']);
    }
}
