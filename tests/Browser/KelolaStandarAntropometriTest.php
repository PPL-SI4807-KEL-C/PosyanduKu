<?php

namespace Tests\Browser;

use App\Models\StandarAntropometri;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji browser PBI-07 Kelola Standar Antropometri (PSKC-7).
 *
 * Memakai akun admin dari MasterDataSeeder. Baris uji memakai acuan TB/U perempuan umur 60 bulan
 * dan dibersihkan di awal setiap test.
 */
class KelolaStandarAntropometriTest extends DuskTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        StandarAntropometri::where('indeks', 'TB/U')->where('jenis_kelamin', 'P')->where('umur_bulan', 60)->delete();
    }

    public function test_admin_menambah_memfilter_mengubah_dan_menghapus_baris_standar(): void
    {
        $this->browse(function (Browser $browser) {
            // (C) Tambah baris acuan manual
            $browser->loginAs(User::where('email', 'admin@posyanduku.test')->firstOrFail())
                ->visit('/admin/antropometri')
                ->assertSee('Tabel Standar Antropometri')
                ->clickLink('Tambah Baris')
                ->assertPathIs('/admin/antropometri/create')
                ->select('indeks', 'TB/U')
                ->select('jenis_kelamin', 'P')
                ->type('umur_bulan', '60')
                ->type('sd_min3', '95.2')
                ->type('sd_min2', '99.9')
                ->type('sd_min1', '104.7')
                ->type('median', '109.4')
                ->type('sd_plus1', '114.2')
                ->type('sd_plus2', '118.9')
                ->type('sd_plus3', '123.7')
                ->press('Simpan Baris')
                ->assertPathIs('/admin/antropometri')
                ->assertSee('berhasil ditambahkan');

            // (R) Daftar per indeks dan jenis kelamin
            $browser->visit('/admin/antropometri?indeks=TB%2FU&jenis_kelamin=P')
                ->assertSeeIn('table', '60 bln')
                ->assertSeeIn('table', '109.4');

            // (U) Nilai SD harus berurutan naik
            $browser->clickLink('Ubah')
                ->assertSee('Ubah Nilai Standar Antropometri')
                ->type('median', '90')
                ->press('Simpan Perubahan')
                ->assertPathBeginsWith('/admin/antropometri/')
                ->assertSee('Nilai SD harus berurutan naik');

            $browser->type('median', '109.8')
                ->press('Simpan Perubahan')
                ->assertPathIs('/admin/antropometri')
                ->assertSee('berhasil diperbarui');

            // (D) Hapus dengan konfirmasi
            $browser->visit('/admin/antropometri?indeks=TB%2FU&jenis_kelamin=P')
                ->assertSeeIn('table', '109.8')
                ->press('Hapus')
                ->waitFor('dialog[open]')
                ->within('dialog[open]', fn (Browser $dialog) => $dialog->press('Ya, hapus'))
                ->assertPathIs('/admin/antropometri')
                ->assertSee('berhasil dihapus');
        });

        $this->assertDatabaseMissing('standar_antropometri', ['indeks' => 'TB/U', 'jenis_kelamin' => 'P', 'umur_bulan' => 60]);
    }
}
