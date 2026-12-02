<?php

namespace Tests\Feature;

use App\Models\PendataanPhbs;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PendataanPhbsTest extends TestCase
{
    use RefreshDatabase;

    private int $posyanduId;

    private int $kaderId;

    private int $orangTuaId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $now = now();
        $kaderUser = User::factory()->create(['role' => 'kader', 'aktif' => true]);
        $this->posyanduId = DB::table('posyandu')->insertGetId([
            'nama' => 'Posyandu PHBS',
            'alamat' => 'Jl. PHBS',
            'wilayah' => 'Wilayah Uji',
            'status' => 'aktif',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $this->kaderId = DB::table('kader')->insertGetId([
            'user_id' => $kaderUser->id,
            'posyandu_id' => $this->posyanduId,
            'telepon' => '081234567890',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $ortuUser = User::factory()->create(['role' => 'orang_tua', 'aktif' => true]);
        $this->orangTuaId = DB::table('orang_tua')->insertGetId([
            'user_id' => $ortuUser->id,
            'posyandu_id' => $this->posyanduId,
            'alamat' => 'Jl. Keluarga',
            'telepon' => '081234567891',
            'status_verifikasi' => 'terverifikasi',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->actingAs($kaderUser);
    }

    public function test_kader_dapat_mencatat_phbs_dan_menghitung_indikator(): void
    {
        $this->post(route('kader.phbs.store'), [
            'orang_tua_id' => $this->orangTuaId,
            'bulan' => 11,
            'tahun' => 2026,
            'persalinan_nakes' => 1,
            'asi_eksklusif' => 1,
            'cuci_tangan' => 1,
        ])->assertRedirect(route('kader.phbs.index'));

        $this->assertDatabaseHas('pendataan_phbs', [
            'orang_tua_id' => $this->orangTuaId,
            'kader_id' => $this->kaderId,
            'bulan' => 11,
            'tahun' => 2026,
            'jumlah_terpenuhi' => 3,
        ]);
    }

    public function test_satu_keluarga_tidak_boleh_ditambah_dua_kali_di_periode_sama(): void
    {
        PendataanPhbs::create([
            'orang_tua_id' => $this->orangTuaId,
            'kader_id' => $this->kaderId,
            'bulan' => 11,
            'tahun' => 2026,
            'jumlah_terpenuhi' => 0,
        ]);

        $this->post(route('kader.phbs.store'), [
            'orang_tua_id' => $this->orangTuaId,
            'bulan' => 11,
            'tahun' => 2026,
        ])->assertSessionHasErrors('orang_tua_id');
    }

    public function test_kader_dapat_mengubah_hasil_phbs(): void
    {
        $pendataan = PendataanPhbs::create([
            'orang_tua_id' => $this->orangTuaId,
            'kader_id' => $this->kaderId,
            'bulan' => 11,
            'tahun' => 2026,
            'jumlah_terpenuhi' => 0,
        ]);

        $this->put(route('kader.phbs.update', $pendataan), [
            'orang_tua_id' => $this->orangTuaId,
            'bulan' => 11,
            'tahun' => 2026,
            'air_bersih' => 1,
            'tidak_merokok' => 1,
        ])->assertRedirect(route('kader.phbs.index'));

        $this->assertDatabaseHas('pendataan_phbs', [
            'id' => $pendataan->id,
            'air_bersih' => true,
            'tidak_merokok' => true,
            'jumlah_terpenuhi' => 2,
        ]);
    }

    public function test_kader_dapat_menghapus_pendataan_phbs(): void
    {
        $pendataan = PendataanPhbs::create([
            'orang_tua_id' => $this->orangTuaId,
            'kader_id' => $this->kaderId,
            'bulan' => 11,
            'tahun' => 2026,
            'jumlah_terpenuhi' => 0,
        ]);

        $this->delete(route('kader.phbs.destroy', $pendataan))
            ->assertRedirect(route('kader.phbs.index'));

        $this->assertDatabaseMissing('pendataan_phbs', ['id' => $pendataan->id]);
    }
}
