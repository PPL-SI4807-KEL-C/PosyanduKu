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
 * PBI-13 Kelola Jadwal Kegiatan (PSKC-13).
 */
class JadwalKegiatanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * @return array{posyandu: Posyandu, kader: User, ortu: User, orangTua: OrangTua}
     */
    private function buatAkunPosyandu(string $nama = 'Melati 01'): array
    {
        $posyandu = Posyandu::factory()->create(['nama' => "Posyandu {$nama}"]);

        $kader = User::factory()->create(['role' => 'kader', 'aktif' => true]);
        Kader::create([
            'user_id' => $kader->id,
            'posyandu_id' => $posyandu->id,
            'telepon' => '081200000001',
        ]);

        $ortu = User::factory()->create(['role' => 'orang_tua', 'aktif' => true]);
        $orangTua = OrangTua::create([
            'user_id' => $ortu->id,
            'posyandu_id' => $posyandu->id,
            'alamat' => 'Jl. Melati No. 1',
            'telepon' => '081200000002',
            'status_verifikasi' => 'terverifikasi',
        ]);

        return compact('posyandu', 'kader', 'ortu', 'orangTua');
    }

    public function test_kader_dapat_melihat_daftar_filter_dan_cari_jadwal(): void
    {
        $akun = $this->buatAkunPosyandu();

        JadwalPosyandu::create([
            'posyandu_id' => $akun['posyandu']->id,
            'tanggal' => now()->addDays(5)->toDateString(),
            'jam' => '08:30',
            'lokasi' => 'Balai Warga RW 01',
            'kegiatan' => 'Penimbangan Rutin Balita',
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ]);

        JadwalPosyandu::create([
            'posyandu_id' => $akun['posyandu']->id,
            'tanggal' => now()->addDays(8)->toDateString(),
            'jam' => '09:00',
            'lokasi' => 'Pos RT 02',
            'kegiatan' => 'Imunisasi Campak',
            'status' => JadwalPosyandu::STATUS_DIBATALKAN,
        ]);

        $this->actingAs($akun['kader'])
            ->get(route('kader.jadwal.index'))
            ->assertOk()
            ->assertSee('Posyandu Melati 01')
            ->assertSee('Penimbangan Rutin Balita')
            ->assertSee('Imunisasi Campak');

        $this->get(route('kader.jadwal.index', ['status' => JadwalPosyandu::STATUS_DIBATALKAN]))
            ->assertOk()
            ->assertSee('Imunisasi Campak')
            ->assertDontSee('Penimbangan Rutin Balita');

        $this->get(route('kader.jadwal.index', ['cari' => 'Balai Warga']))
            ->assertOk()
            ->assertSee('Penimbangan Rutin Balita')
            ->assertDontSee('Imunisasi Campak');
    }

    public function test_kader_dapat_menambah_jadwal_kegiatan_baru(): void
    {
        $akun = $this->buatAkunPosyandu();
        $tanggal = now()->addDays(7)->toDateString();

        $this->actingAs($akun['kader'])
            ->get(route('kader.jadwal.create'))
            ->assertOk()
            ->assertSee('Tambah Jadwal Kegiatan');

        $this->post(route('kader.jadwal.store'), [
            'tanggal' => $tanggal,
            'jam' => '08:30',
            'lokasi' => 'Balai Warga RW 05',
            'kegiatan' => 'Penimbangan balita dan pemberian vitamin A',
        ])
            ->assertRedirect(route('kader.jadwal.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('jadwal_posyandu', [
            'posyandu_id' => $akun['posyandu']->id,
            'jam' => '08:30',
            'lokasi' => 'Balai Warga RW 05',
            'kegiatan' => 'Penimbangan balita dan pemberian vitamin A',
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ]);
    }

    public function test_validasi_jadwal_menolak_tanggal_lampau_dan_input_tidak_valid(): void
    {
        $akun = $this->buatAkunPosyandu();

        $this->actingAs($akun['kader'])
            ->post(route('kader.jadwal.store'), [
                'tanggal' => now()->subDay()->toDateString(),
                'jam' => '25:99',
                'lokasi' => '',
                'kegiatan' => '',
            ])
            ->assertSessionHasErrors(['tanggal', 'jam', 'lokasi', 'kegiatan']);

        $this->assertDatabaseCount('jadwal_posyandu', 0);
    }

    public function test_kader_dapat_melihat_detail_dan_mengubah_jadwal(): void
    {
        $akun = $this->buatAkunPosyandu();

        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $akun['posyandu']->id,
            'tanggal' => now()->addDays(4)->toDateString(),
            'jam' => '08:00',
            'lokasi' => 'Pos Lama',
            'kegiatan' => 'Agenda Lama',
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ]);

        $this->actingAs($akun['kader'])
            ->get(route('kader.jadwal.show', $jadwal))
            ->assertOk()
            ->assertSee('Detail Jadwal Kegiatan')
            ->assertSee('Agenda Lama');

        $this->get(route('kader.jadwal.edit', $jadwal))
            ->assertOk()
            ->assertSee('Jadwalkan Ulang / Edit Kegiatan');

        $tanggalBaru = now()->addDays(10)->toDateString();

        $this->put(route('kader.jadwal.update', $jadwal), [
            'tanggal' => $tanggalBaru,
            'jam' => '09:15',
            'lokasi' => 'Pos Baru',
            'kegiatan' => 'Agenda Baru',
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ])
            ->assertRedirect(route('kader.jadwal.index'))
            ->assertSessionHas('sukses');

        $jadwal->refresh();
        $this->assertSame($tanggalBaru, $jadwal->tanggal->toDateString());
        $this->assertSame('09:15', $jadwal->jam_formatted);
        $this->assertSame('Pos Baru', $jadwal->lokasi);
        $this->assertSame('Agenda Baru', $jadwal->kegiatan);
    }

    public function test_jadwal_dibatalkan_tidak_dapat_diedit(): void
    {
        $akun = $this->buatAkunPosyandu();

        $jadwalBatal = JadwalPosyandu::create([
            'posyandu_id' => $akun['posyandu']->id,
            'tanggal' => now()->addDays(4)->toDateString(),
            'jam' => '08:00',
            'lokasi' => 'Pos RT 01',
            'kegiatan' => 'Agenda Batal',
            'status' => JadwalPosyandu::STATUS_DIBATALKAN,
        ]);

        $this->actingAs($akun['kader'])
            ->get(route('kader.jadwal.edit', $jadwalBatal))
            ->assertRedirect(route('kader.jadwal.index'))
            ->assertSessionHas('gagal');

        $this->put(route('kader.jadwal.update', $jadwalBatal), [
            'tanggal' => now()->addDays(5)->toDateString(),
            'jam' => '09:00',
            'lokasi' => 'Pos RT 02',
            'kegiatan' => 'Coba Ubah',
        ])
            ->assertRedirect(route('kader.jadwal.index'))
            ->assertSessionHas('gagal');
    }

    public function test_jadwal_selesai_tidak_dapat_diedit(): void
    {
        $akun = $this->buatAkunPosyandu();

        $jadwalSelesai = JadwalPosyandu::create([
            'posyandu_id' => $akun['posyandu']->id,
            'tanggal' => now()->subDays(2)->toDateString(),
            'jam' => '08:00',
            'lokasi' => 'Pos RT 01',
            'kegiatan' => 'Agenda Sudah Selesai',
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ]);

        $this->assertTrue($jadwalSelesai->isSelesai());

        $this->actingAs($akun['kader'])
            ->get(route('kader.jadwal.edit', $jadwalSelesai))
            ->assertRedirect(route('kader.jadwal.index'))
            ->assertSessionHas('gagal');

        $this->put(route('kader.jadwal.update', $jadwalSelesai), [
            'tanggal' => now()->addDays(5)->toDateString(),
            'jam' => '09:00',
            'lokasi' => 'Pos RT 02',
            'kegiatan' => 'Coba Ubah',
        ])
            ->assertRedirect(route('kader.jadwal.index'))
            ->assertSessionHas('gagal');
    }

    public function test_hapus_jadwal_menghapus_permanen_atau_membatalkan_jika_sudah_ada_rsvp(): void
    {
        $akun = $this->buatAkunPosyandu();

        $jadwalKosong = JadwalPosyandu::create([
            'posyandu_id' => $akun['posyandu']->id,
            'tanggal' => now()->addDays(3)->toDateString(),
            'jam' => '08:00',
            'lokasi' => 'Pos Kosong',
            'kegiatan' => 'Agenda Tanpa RSVP',
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ]);

        $this->actingAs($akun['kader'])
            ->delete(route('kader.jadwal.destroy', $jadwalKosong))
            ->assertRedirect(route('kader.jadwal.index'))
            ->assertSessionHas('sukses');

        $this->assertModelMissing($jadwalKosong);

        $jadwalDenganRsvp = JadwalPosyandu::create([
            'posyandu_id' => $akun['posyandu']->id,
            'tanggal' => now()->addDays(6)->toDateString(),
            'jam' => '08:00',
            'lokasi' => 'Pos Dengan RSVP',
            'kegiatan' => 'Agenda Dengan RSVP',
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ]);

        $balita = Balita::create([
            'orang_tua_id' => $akun['orangTua']->id,
            'posyandu_id' => $akun['posyandu']->id,
            'nama' => 'Balita Uji',
            'tgl_lahir' => now()->subMonths(12)->toDateString(),
            'jenis_kelamin' => 'L',
            'status' => 'aktif',
        ]);

        Rsvp::create([
            'jadwal_id' => $jadwalDenganRsvp->id,
            'balita_id' => $balita->id,
            'orang_tua_id' => $akun['orangTua']->id,
            'status' => Rsvp::STATUS_HADIR,
        ]);

        $this->delete(route('kader.jadwal.destroy', $jadwalDenganRsvp))
            ->assertRedirect(route('kader.jadwal.index'))
            ->assertSessionHas('sukses');

        $this->assertSame(JadwalPosyandu::STATUS_DIBATALKAN, $jadwalDenganRsvp->refresh()->status);
    }

    public function test_orang_tua_hanya_melihat_jadwal_mendatang_posyandunya(): void
    {
        $melati = $this->buatAkunPosyandu('Melati 01');
        $kenanga = $this->buatAkunPosyandu('Kenanga 02');

        JadwalPosyandu::create([
            'posyandu_id' => $melati['posyandu']->id,
            'tanggal' => now()->addDays(5)->toDateString(),
            'jam' => '08:30',
            'lokasi' => 'Balai Melati',
            'kegiatan' => 'Penimbangan Melati Mendatang',
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ]);

        JadwalPosyandu::create([
            'posyandu_id' => $melati['posyandu']->id,
            'tanggal' => now()->addDays(6)->toDateString(),
            'jam' => '09:00',
            'lokasi' => 'Balai Melati',
            'kegiatan' => 'Agenda Melati Dibatalkan',
            'status' => JadwalPosyandu::STATUS_DIBATALKAN,
        ]);

        JadwalPosyandu::create([
            'posyandu_id' => $melati['posyandu']->id,
            'tanggal' => now()->subDays(2)->toDateString(),
            'jam' => '08:00',
            'lokasi' => 'Balai Melati',
            'kegiatan' => 'Agenda Melati Lampau',
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ]);

        JadwalPosyandu::create([
            'posyandu_id' => $kenanga['posyandu']->id,
            'tanggal' => now()->addDays(5)->toDateString(),
            'jam' => '08:30',
            'lokasi' => 'Balai Kenanga',
            'kegiatan' => 'Penimbangan Kenanga Mendatang',
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ]);

        $this->actingAs($melati['ortu'])
            ->get(route('orang-tua.jadwal.index'))
            ->assertOk()
            ->assertSee('Posyandu Melati 01')
            ->assertSee('Penimbangan Melati Mendatang')
            ->assertDontSee('Agenda Melati Dibatalkan')
            ->assertDontSee('Agenda Melati Lampau')
            ->assertDontSee('Penimbangan Kenanga Mendatang');
    }
}
