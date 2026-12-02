<?php

namespace Tests\Browser;

use App\Models\Balita;
use App\Models\Imunisasi;
use App\Models\JenisVaksin;
use App\Models\Kader;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji browser PBI-11 Kelola Catatan Imunisasi (PSKC-11).
 *
 * Memakai kader1 dan ortu1 (Posyandu Melati 01) dari MasterDataSeeder. Test membuat jenis vaksin
 * sendiri berawalan "Dusk PBI-11" agar tidak bentrok dengan catatan imunisasi contoh.
 */
class KelolaImunisasiTest extends DuskTestCase
{
    private const AWALAN = 'Dusk PBI-11';

    private JenisVaksin $vaksin;

    protected function setUp(): void
    {
        parent::setUp();

        $lama = JenisVaksin::where('nama', 'like', self::AWALAN.'%')->pluck('id');
        Imunisasi::whereIn('jenis_vaksin_id', $lama)->delete();
        JenisVaksin::whereIn('id', $lama)->delete();

        $this->vaksin = JenisVaksin::create([
            'nama' => self::AWALAN.' Vaksin Uji',
            'dosis_ke' => 1,
            'usia_pemberian_bulan' => 6,
            'aktif' => true,
        ]);
    }

    public function test_kader_mencatat_mengoreksi_dan_menghapus_imunisasi(): void
    {
        $balita = Balita::where('nama', 'Bima Saputra')->firstOrFail();
        $kader = Kader::whereHas('user', fn ($q) => $q->where('email', 'kader1@posyanduku.test'))->firstOrFail();
        $tanggalKoreksi = now()->subDays(3)->toDateString();

        $this->browse(function (Browser $browser) use ($balita, $kader, $tanggalKoreksi) {
            // (C) Catat vaksin dari master aktif
            $browser->loginAs($kader->user)
                ->visit('/kader/imunisasi')
                ->assertSee('Catatan Imunisasi')
                ->assertDontSee('Dafa Pratama') // balita Posyandu Mawar tidak tampil
                ->clickLink('+ Catat Imunisasi')
                ->select('balita_id', (string) $balita->id)
                ->select('jenis_vaksin_id', (string) $this->vaksin->id)
                ->select('kader_id', (string) $kader->id)
                ->press('Simpan')
                ->assertPathIs('/imunisasi')
                ->assertSee('Catatan imunisasi berhasil disimpan.');

            // (C) Vaksin yang sama tidak dapat dicatat dua kali
            $browser->visit('/imunisasi/create')
                ->select('balita_id', (string) $balita->id)
                ->select('jenis_vaksin_id', (string) $this->vaksin->id)
                ->select('kader_id', (string) $kader->id)
                ->press('Simpan')
                ->assertSee('Balita ini sudah menerima jenis vaksin tersebut.');

            // (R) Riwayat per balita dengan jadwal berikutnya
            $browser->visit('/imunisasi?balita_id='.$balita->id)
                ->assertSeeIn('table', self::AWALAN.' Vaksin Uji')
                ->clickLink('Detail')
                ->assertSee('Jadwal Imunisasi Berikutnya');

            // (U) Koreksi tanggal
            $browser->visit('/imunisasi?balita_id='.$balita->id)
                ->clickLink('Edit')
                ->assertSee('Edit Catatan Imunisasi')
                ->script("document.getElementById('tanggal').value = '{$tanggalKoreksi}';");

            $browser->press('Perbarui')
                ->assertPathIs('/imunisasi')
                ->assertSee('Catatan imunisasi berhasil diperbarui.');

            // (D) Hapus dengan konfirmasi
            $browser->visit('/imunisasi?balita_id='.$balita->id)
                ->assertSeeIn('table', self::AWALAN.' Vaksin Uji')
                ->press('Hapus')
                ->acceptDialog()
                ->waitForText('Catatan imunisasi berhasil dihapus.');
        });

        $this->assertDatabaseMissing('imunisasi', ['jenis_vaksin_id' => $this->vaksin->id]);
    }

    public function test_orang_tua_hanya_melihat_imunisasi_anaknya_tanpa_tombol_kelola(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs(User::where('email', 'ortu1@posyanduku.test')->firstOrFail())
                ->visit('/orang-tua/imunisasi')
                ->assertSee('Catatan Imunisasi')
                ->assertDontSee('Dafa Pratama')
                ->assertDontSee('Citra Lestari')
                ->assertDontSee('+ Catat Imunisasi')
                ->visit('/imunisasi/create')
                ->assertSee('403');
        });
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->logout()
                ->visit('/imunisasi')
                ->assertPathIs('/login');
        });
    }
}
