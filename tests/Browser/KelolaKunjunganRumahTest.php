<?php

namespace Tests\Browser;

use App\Models\Balita;
use App\Models\KunjunganRumah;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji browser PBI-17 Kelola Kunjungan Rumah (PSKC-17).
 *
 * Memakai kader1 (Posyandu Melati 01) dan balita "Citra Lestari" dari MasterDataSeeder.
 * Catatan uji ditandai awalan "[Dusk PBI-17]" pada kolom hasil dan dibersihkan di awal setiap test.
 */
class KelolaKunjunganRumahTest extends DuskTestCase
{
    private const AWALAN = '[Dusk PBI-17]';

    protected function setUp(): void
    {
        parent::setUp();

        KunjunganRumah::where('hasil', 'like', self::AWALAN.'%')->delete();
    }

    public function test_kader_mencatat_melihat_mengubah_dan_menghapus_kunjungan(): void
    {
        $balita = Balita::where('nama', 'Citra Lestari')->firstOrFail();

        $this->browse(function (Browser $browser) use ($balita) {
            // (C) Catat balita, tanggal, tujuan, dan hasil
            $browser->loginAs(User::where('email', 'kader1@posyanduku.test')->firstOrFail())
                ->visit('/kunjungan')
                ->assertSee('Kunjungan Rumah')
                ->clickLink('Catat Kunjungan')
                ->assertDontSee('Dafa Pratama') // balita Posyandu Mawar tidak bisa dipilih
                ->select('balita_id', (string) $balita->id)
                ->select('tujuan', 'tidak_hadir')
                ->type('hasil', self::AWALAN.' Balita demam, dijadwalkan hadir bulan depan.')
                ->press('Simpan')
                ->assertPathIs('/kunjungan')
                ->assertSee('Kunjungan rumah berhasil dicatat.');

            // (R) Riwayat kunjungan per balita
            $browser->visit('/kunjungan?balita_id='.$balita->id)
                ->assertSee('Menampilkan riwayat kunjungan satu balita.')
                ->assertSeeIn('table', 'Citra Lestari')
                ->clickLink('Detail')
                ->assertSee(self::AWALAN);

            // (U) Ubah catatan
            $browser->clickLink('Edit')
                ->select('tujuan', 'edukasi')
                ->type('hasil', self::AWALAN.' Edukasi MPASI kepada ibu.')
                ->press('Simpan Perubahan')
                ->assertSee('Kunjungan rumah berhasil diperbarui.')
                ->assertSee('Edukasi MPASI kepada ibu.');

            // (D) Hapus dengan konfirmasi
            $browser->press('Hapus')
                ->acceptDialog()
                ->waitForText('Kunjungan rumah berhasil dihapus.')
                ->assertPathIs('/kunjungan');
        });

        $this->assertDatabaseMissing('kunjungan_rumah', ['balita_id' => $balita->id, 'hasil' => self::AWALAN.' Edukasi MPASI kepada ibu.']);
    }
}
