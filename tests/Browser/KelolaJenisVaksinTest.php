<?php

namespace Tests\Browser;

use App\Models\JenisVaksin;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji browser PBI-10 Kelola Jenis Vaksin (PSKC-10).
 *
 * Data buatan test ditandai awalan "Dusk PBI-10" dan dibersihkan di awal setiap test.
 */
class KelolaJenisVaksinTest extends DuskTestCase
{
    private const AWALAN = 'Dusk PBI-10';

    protected function setUp(): void
    {
        parent::setUp();

        JenisVaksin::where('nama', 'like', self::AWALAN.'%')->delete();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@posyanduku.test')->firstOrFail();
    }

    public function test_admin_menambah_mengubah_menonaktifkan_dan_menghapus_jenis_vaksin(): void
    {
        $nama = self::AWALAN.' Rotavirus';

        $this->browse(function (Browser $browser) use ($nama) {
            // (C) Tambah vaksin
            $browser->loginAs($this->admin())
                ->visit('/admin/jenis-vaksin')
                ->assertSee('Daftar Jenis Vaksin')
                ->clickLink('+ Tambah Jenis Vaksin')
                ->type('nama', $nama)
                ->type('dosis_ke', '1')
                ->type('usia_pemberian_bulan', '2')
                ->press('Simpan')
                ->assertPathIs('/vaksin')
                ->assertSee('Jenis vaksin berhasil ditambahkan.');

            // (C) Kombinasi nama dan dosis harus unik
            $browser->visit('/vaksin/create')
                ->type('nama', $nama)
                ->type('dosis_ke', '1')
                ->type('usia_pemberian_bulan', '2')
                ->press('Simpan')
                ->assertSee('Kombinasi nama vaksin dan dosis ke sudah ada.');

            // (R) Daftar urut usia pemberian, dapat dicari
            $browser->visit('/vaksin?search='.urlencode(self::AWALAN))
                ->assertSeeIn('table', $nama);

            // (U) Ubah data, lalu nonaktifkan
            $browser->clickLink('Edit')
                ->assertSee('Edit Jenis Vaksin')
                ->type('usia_pemberian_bulan', '3')
                ->press('Perbarui')
                ->assertPathIs('/vaksin')
                ->assertSee('Jenis vaksin berhasil diperbarui.')
                ->visit('/vaksin?search='.urlencode(self::AWALAN))
                ->press('Nonaktifkan')
                ->assertSee('Jenis vaksin berhasil dinonaktifkan.');

            // (D) Hapus karena belum dipakai di catatan imunisasi
            $browser->visit('/vaksin?search='.urlencode(self::AWALAN))
                ->press('Hapus')
                ->acceptDialog()
                ->waitForText('Jenis vaksin berhasil dihapus.')
                ->assertDontSeeIn('table', $nama);
        });

        $this->assertDatabaseMissing('jenis_vaksin', ['nama' => $nama]);
    }

    public function test_vaksin_yang_sudah_dipakai_tidak_dapat_dihapus(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin())
                ->visit('/vaksin?search='.urlencode('BCG'))
                ->press('Hapus')
                ->acceptDialog()
                ->waitForText('tidak bisa dihapus')
                ->assertSeeIn('table', 'BCG');
        });
    }

    public function test_kader_tidak_dapat_membuka_jenis_vaksin(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs(User::where('email', 'kader1@posyanduku.test')->firstOrFail())
                ->visit('/vaksin')
                ->assertSee('403');
        });
    }
}
