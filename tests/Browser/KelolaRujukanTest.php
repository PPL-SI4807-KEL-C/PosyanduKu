<?php

namespace Tests\Browser;

use App\Models\Balita;
use App\Models\Pemeriksaan;
use App\Models\Rujukan;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji browser PBI-09 Kelola Rujukan Balita (PSKC-9).
 *
 * Memakai data bersama dari MasterDataSeeder dan mengisolasi pemeriksaan uji dengan penanda unik.
 */
class KelolaRujukanTest extends DuskTestCase
{
    private const PENANDA_LINGKAR_KEPALA = 43.21;

    protected function setUp(): void
    {
        parent::setUp();

        $this->bersihkanPemeriksaanUji();
    }

    protected function tearDown(): void
    {
        $this->bersihkanPemeriksaanUji();

        parent::tearDown();
    }

    public function test_kader_membuat_melihat_mengubah_dan_membatalkan_rujukan(): void
    {
        $kader = User::where('email', 'kader1@posyanduku.test')->firstOrFail();
        $balita = Balita::where('nama', 'Bima Saputra')->firstOrFail();
        $pemeriksaan = Pemeriksaan::create([
            'balita_id' => $balita->id,
            'kader_id' => $kader->kader->id,
            'tanggal' => today()->toDateString(),
            'umur_bulan' => 8,
            'berat' => 6.5,
            'tinggi' => 63.0,
            'lingkar_kepala' => self::PENANDA_LINGKAR_KEPALA,
            'berisiko_stunting' => true,
        ]);
        $this->browse(function (Browser $browser) use ($kader, $pemeriksaan, $balita) {
            $browser->loginAs($kader)
                ->visit('/kader/rujukan')
                ->assertSee('Rujukan Balita')
                ->clickLink('Buat Rujukan')
                ->assertPathIs('/kader/rujukan/create')
                ->select('pemeriksaan_id', (string) $pemeriksaan->id)
                ->type('alasan', 'Pertumbuhan perlu ditindaklanjuti oleh bidan.')
                ->press('Simpan Rujukan')
                ->assertPathIs('/kader/rujukan')
                ->assertSee('Rujukan balita berhasil dibuat.')
                ->assertSee($balita->nama)
                ->clickLink('Detail')
                ->assertSee('Pertumbuhan perlu ditindaklanjuti oleh bidan.')
                ->clickLink('Ubah Rujukan')
                ->type('alasan', 'Mohon penanganan bidan sesegera mungkin.')
                ->press('Simpan Perubahan')
                ->assertSee('Rujukan balita berhasil diperbarui.')
                ->assertSee('Mohon penanganan bidan sesegera mungkin.')
                ->press('Batalkan Rujukan')
                ->acceptDialog()
                ->assertSee('Rujukan balita berhasil dibatalkan.');
        });

        $rujukan = Rujukan::where('pemeriksaan_id', $pemeriksaan->id)->firstOrFail();
        $this->assertSame(Rujukan::STATUS_DIBATALKAN, $rujukan->status);
        $this->assertSame('Mohon penanganan bidan sesegera mungkin.', $rujukan->alasan);
    }

    private function bersihkanPemeriksaanUji(): void
    {
        $pemeriksaan = Pemeriksaan::withTrashed()
            ->where('lingkar_kepala', self::PENANDA_LINGKAR_KEPALA)
            ->first();

        if ($pemeriksaan) {
            Rujukan::where('pemeriksaan_id', $pemeriksaan->id)->delete();
            $pemeriksaan->forceDelete();
        }
    }
}
