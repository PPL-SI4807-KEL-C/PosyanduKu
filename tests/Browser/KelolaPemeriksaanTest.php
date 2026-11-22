<?php

namespace Tests\Browser;

use App\Models\Balita;
use App\Models\Pemeriksaan;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji browser PBI-08 Kelola Pemeriksaan Bulanan (PSKC-8).
 *
 * Memakai kader1 (Posyandu Melati 01) dan balita "Bima Saputra" dari MasterDataSeeder.
 * Data uji ditandai lingkar kepala 44.4 cm dan dibersihkan (termasuk yang soft delete) di awal test.
 */
class KelolaPemeriksaanTest extends DuskTestCase
{
    private const PENANDA_LINGKAR_KEPALA = 44.4;

    protected function setUp(): void
    {
        parent::setUp();

        Pemeriksaan::withTrashed()->where('lingkar_kepala', self::PENANDA_LINGKAR_KEPALA)->forceDelete();
    }

    public function test_kader_mencatat_melihat_mengoreksi_dan_menghapus_pemeriksaan(): void
    {
        $balita = Balita::where('nama', 'Bima Saputra')->firstOrFail();

        $this->browse(function (Browser $browser) use ($balita) {
            // (C) Input pemeriksaan; umur dan status gizi dihitung otomatis
            $browser->loginAs(User::where('email', 'kader1@posyanduku.test')->firstOrFail())
                ->visit('/kader/pemeriksaan')
                ->assertSee('Pemeriksaan Bulanan Balita')
                ->clickLink('Catat Pemeriksaan')
                ->assertPathIs('/kader/pemeriksaan/create')
                ->assertDontSee('Dafa Pratama') // balita Posyandu Mawar tidak bisa dipilih
                ->select('balita_id', (string) $balita->id)
                ->type('berat', '8.3')
                ->type('tinggi', '70.5')
                ->type('lingkar_kepala', (string) self::PENANDA_LINGKAR_KEPALA)
                ->press('Simpan Pemeriksaan')
                ->assertPathIs('/kader/pemeriksaan')
                ->assertSee('Pemeriksaan Bima Saputra berhasil dicatat');

            // (R) Riwayat per balita beserta grafik dan catatan bukan diagnosis medis
            $browser->visit('/kader/pemeriksaan?balita_id='.$balita->id)
                ->assertSeeIn('table', 'Bima Saputra')
                ->assertSee('bukan diagnosis medis')
                ->clickLink('Detail & Grafik')
                ->assertPresent('canvas');

            // (U) Koreksi dengan alasan
            $browser->visit('/kader/pemeriksaan?balita_id='.$balita->id)
                ->clickLink('Koreksi')
                ->type('berat', '8.6')
                ->type('alasan_koreksi', 'Timbangan belum dikalibrasi saat input pertama.')
                ->press('Simpan Koreksi')
                ->assertPathIs('/kader/pemeriksaan')
                ->assertSee('berhasil diperbarui');

            // (D) Hapus dengan alasan wajib (soft delete)
            $browser->visit('/kader/pemeriksaan?balita_id='.$balita->id)
                ->press('Hapus')
                ->waitFor('dialog[open]')
                ->within('dialog[open]', fn (Browser $dialog) => $dialog
                    ->type('alasan_hapus', 'Salah input data balita')
                    ->press('Ya, hapus'))
                ->assertPathIs('/kader/pemeriksaan')
                ->assertSee('berhasil dihapus');
        });

        $pemeriksaan = Pemeriksaan::withTrashed()->where('lingkar_kepala', self::PENANDA_LINGKAR_KEPALA)->firstOrFail();
        $this->assertSoftDeleted($pemeriksaan);
        $this->assertSame('Salah input data balita', $pemeriksaan->alasan_hapus);
        $this->assertEquals(8.6, (float) $pemeriksaan->berat);
    }
}
