<?php

namespace Tests\Browser;

use App\Models\Balita;
use App\Models\SkriningKpsp;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji browser PBI-20 Kelola Skrining Perkembangan Anak / KPSP (PSKC-20).
 *
 * Memakai kader1 dan ortu1 (Posyandu Melati 01) serta balita "Aqila Putri" dari MasterDataSeeder.
 * Catatan uji ditandai awalan "[Dusk PBI-20]" dan dibersihkan di awal setiap test.
 */
class KelolaSkriningKpspTest extends DuskTestCase
{
    private const AWALAN = '[Dusk PBI-20]';

    protected function setUp(): void
    {
        parent::setUp();

        SkriningKpsp::where('catatan', 'like', self::AWALAN.'%')->delete();
    }

    public function test_kader_mencatat_mengoreksi_dan_menghapus_skrining_kpsp(): void
    {
        $balita = Balita::where('nama', 'Aqila Putri')->firstOrFail();
        $hariIni = now()->toDateString();

        $this->browse(function (Browser $browser) use ($balita, $hariIni) {
            // (C) Catat skrining; hasil dikelompokkan otomatis (9–10 sesuai)
            $browser->loginAs(User::where('email', 'kader1@posyanduku.test')->firstOrFail())
                ->visit('/kader/skrining-kpsp')
                ->assertSee('Skrining Perkembangan Anak (KPSP)')
                ->clickLink('Catat Skrining')
                ->assertDontSee('Dafa Pratama') // balita Posyandu Mawar tidak bisa dipilih
                ->select('balita_id', (string) $balita->id)
                ->script("document.getElementById('tanggal').value = '{$hariIni}';");

            $browser->select('kelompok_usia_bulan', '24')
                ->type('jumlah_ya', '9')
                ->type('catatan', self::AWALAN.' Skrining rutin.')
                ->press('Simpan')
                ->assertPathIs('/kader/skrining-kpsp')
                ->assertSee('berhasil dicatat dengan hasil: Sesuai');

            // (R) Riwayat per balita dengan catatan bukan diagnosis medis
            $browser->visit('/kader/skrining-kpsp?balita_id='.$balita->id)
                ->assertSeeIn('table', 'Aqila Putri')
                ->clickLink('Detail')
                ->assertSee('bukan diagnosis medis');

            // (U) Koreksi; hasil dikelompokkan ulang (≤6 penyimpangan)
            $browser->visit('/kader/skrining-kpsp?balita_id='.$balita->id)
                ->clickLink('Ubah')
                ->type('jumlah_ya', '5')
                ->press('Perbarui')
                ->assertSee('Hasil baru: Penyimpangan');

            // (D) Hapus data salah input dengan konfirmasi
            $browser->visit('/kader/skrining-kpsp?balita_id='.$balita->id)
                ->press('Hapus')
                ->acceptDialog()
                ->waitForText('berhasil dihapus');
        });

        $this->assertDatabaseMissing('skrining_kpsp', ['catatan' => self::AWALAN.' Skrining rutin.']);
    }

    public function test_orang_tua_melihat_riwayat_skrining_anaknya(): void
    {
        $balita = Balita::where('nama', 'Aqila Putri')->firstOrFail();
        SkriningKpsp::create([
            'balita_id' => $balita->id,
            'kader_id' => User::where('email', 'kader1@posyanduku.test')->firstOrFail()->kader->id,
            'tanggal' => now()->toDateString(),
            'kelompok_usia_bulan' => 24,
            'jumlah_ya' => 7,
            'hasil' => SkriningKpsp::hitungHasil(7),
            'catatan' => self::AWALAN.' Dicek ulang dua minggu lagi.',
        ]);

        $this->browse(function (Browser $browser) {
            $browser->loginAs(User::where('email', 'ortu1@posyanduku.test')->firstOrFail())
                ->visit('/orang-tua/skrining-kpsp')
                ->assertSee('Riwayat Skrining Perkembangan Anak')
                ->assertSee('bukan diagnosis medis')
                ->assertSeeIn('table', 'Aqila Putri')
                ->assertSeeIn('table', 'Meragukan')
                ->assertDontSee('Dafa Pratama')
                ->visit('/kader/skrining-kpsp')
                ->assertSee('403');
        });
    }
}
