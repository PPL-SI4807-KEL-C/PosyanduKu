<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\JadwalPosyandu;
use App\Models\Kader;
use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\Rsvp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pembatasan akses PBI-13 Jadwal Kegiatan (PSKC-13) dan PBI-14 RSVP Kehadiran (PSKC-14):
 * kader hanya jadwal posyandunya, orang tua hanya RSVP miliknya.
 */
class JadwalRsvpAksesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * @return array{posyandu: Posyandu, kader: User, ortu: User, balita: Balita, jadwal: JadwalPosyandu, rsvp: Rsvp}
     */
    private function buatPosyanduLengkap(string $nama): array
    {
        $posyandu = Posyandu::factory()->create(['nama' => "Posyandu {$nama}"]);

        $kader = User::factory()->create(['role' => 'kader', 'aktif' => true]);
        Kader::create(['user_id' => $kader->id, 'posyandu_id' => $posyandu->id, 'telepon' => '081200000001']);

        $ortu = User::factory()->create(['role' => 'orang_tua', 'aktif' => true]);
        $orangTua = OrangTua::create([
            'user_id' => $ortu->id,
            'posyandu_id' => $posyandu->id,
            'alamat' => 'Jl. Uji',
            'telepon' => '081200000002',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $balita = Balita::create([
            'orang_tua_id' => $orangTua->id,
            'posyandu_id' => $posyandu->id,
            'nama' => "Anak {$nama}",
            'tgl_lahir' => now()->subMonths(10)->toDateString(),
            'jenis_kelamin' => 'L',
            'status' => 'aktif',
        ]);

        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal' => now()->addDays(7)->toDateString(),
            'jam' => '08:00',
            'lokasi' => "Balai {$nama}",
            'kegiatan' => "Penimbangan {$nama}",
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ]);

        $rsvp = Rsvp::create([
            'jadwal_id' => $jadwal->id,
            'balita_id' => $balita->id,
            'orang_tua_id' => $orangTua->id,
            'status' => Rsvp::STATUS_HADIR,
        ]);

        return compact('posyandu', 'kader', 'ortu', 'balita', 'jadwal', 'rsvp');
    }

    public function test_kader_tidak_dapat_mengelola_jadwal_posyandu_lain(): void
    {
        $melati = $this->buatPosyanduLengkap('Melati');
        $kenanga = $this->buatPosyanduLengkap('Kenanga');

        $this->actingAs($melati['kader']);

        $this->get(route('kader.jadwal.index'))
            ->assertOk()
            ->assertSee('Penimbangan Melati')
            ->assertDontSee('Penimbangan Kenanga');

        $this->get(route('kader.jadwal.edit', $kenanga['jadwal']))->assertForbidden();
        $this->delete(route('kader.jadwal.destroy', $kenanga['jadwal']))->assertForbidden();
        $this->get(route('kader.rsvp.show', $kenanga['jadwal']))->assertForbidden();

        $this->assertModelExists($kenanga['jadwal']);
    }

    public function test_akun_kader_tanpa_profil_kader_ditolak(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kader', 'aktif' => true]));

        $this->get(route('kader.jadwal.index'))->assertForbidden();
        $this->get(route('kader.rsvp.index'))->assertForbidden();
    }

    public function test_orang_tua_tidak_dapat_mengubah_atau_membatalkan_rsvp_orang_lain(): void
    {
        $melati = $this->buatPosyanduLengkap('Melati');
        $kenanga = $this->buatPosyanduLengkap('Kenanga');

        $this->actingAs($melati['ortu']);

        $this->get(route('orang-tua.rsvp.index'))
            ->assertOk()
            ->assertSee('Anak Melati')
            ->assertDontSee('Anak Kenanga');

        $this->get(route('orang-tua.rsvp.edit', $kenanga['rsvp']))->assertForbidden();
        $this->put(route('orang-tua.rsvp.update', $kenanga['rsvp']), [
            'status' => Rsvp::STATUS_TIDAK_HADIR,
        ])->assertForbidden();
        $this->delete(route('orang-tua.rsvp.destroy', $kenanga['rsvp']))->assertForbidden();

        $this->assertSame(Rsvp::STATUS_HADIR, $kenanga['rsvp']->refresh()->status);
    }

    public function test_orang_tua_tanpa_profil_tidak_melihat_data_orang_lain(): void
    {
        $this->buatPosyanduLengkap('Melati');

        $this->actingAs(User::factory()->create(['role' => 'orang_tua', 'aktif' => true]));

        $this->get(route('orang-tua.rsvp.index'))->assertOk()->assertDontSee('Anak Melati');
        $this->get(route('orang-tua.jadwal.index'))->assertOk()->assertDontSee('Penimbangan Melati');
    }
}
