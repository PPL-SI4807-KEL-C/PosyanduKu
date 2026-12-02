<?php

namespace Tests\Browser;

use App\Models\InventarisAlat;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji browser PBI-03 Kelola Inventaris Alat (PSKC-3).
 *
 * Memakai akun kader1 (Posyandu Melati 01), kader2 (Posyandu Mawar 02), dan admin dari MasterDataSeeder.
 * Data buatan test ditandai awalan "[Dusk PBI-03]" dan dibersihkan di awal setiap test.
 */
class KelolaInventarisAlatTest extends DuskTestCase
{
    private const AWALAN = '[Dusk PBI-03]';

    /**
     * Tunggu halaman hasil pencarian selesai dimuat agar assertion tidak membaca halaman lama.
     */
    private const HASIL_CARI_DIMUAT = "new URLSearchParams(window.location.search).has('cari') && document.readyState === 'complete'";

    protected function setUp(): void
    {
        parent::setUp();

        InventarisAlat::where('nama', 'like', self::AWALAN.'%')->delete();
    }

    private function akun(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_kader_menambah_mencari_mengubah_dan_menghapus_alat(): void
    {
        $nama = self::AWALAN.' Dacin Uji';

        $this->browse(function (Browser $browser) use ($nama) {
            // (C) Tambah alat; validasi tanggal kalibrasi tidak di masa depan
            $browser->loginAs($this->akun('kader1@posyanduku.test'))
                ->visit('/kader/inventaris')
                ->assertSee('Inventaris Alat')
                ->assertSee('Posyandu Melati 01')
                ->clickLink('Tambah Alat')
                ->assertPathIs('/kader/inventaris/create')
                ->type('nama', $nama)
                ->type('jenis', 'Timbangan dacin')
                ->type('jumlah', '2')
                ->select('kondisi', InventarisAlat::KONDISI_BAIK)
                ->script("document.getElementById('tanggal_kalibrasi').removeAttribute('max'); document.getElementById('tanggal_kalibrasi').value = '".now()->addDays(3)->toDateString()."';");

            $browser->press('Simpan')
                ->assertPathIs('/kader/inventaris/create')
                ->assertSee('Tanggal kalibrasi tidak boleh di masa depan.')
                ->script("document.getElementById('tanggal_kalibrasi').value = '".now()->subMonths(2)->toDateString()."';");

            $browser->press('Simpan')
                ->assertPathIs('/kader/inventaris')
                ->assertSee('berhasil ditambahkan');

            // (R) Pencarian; alat posyandu lain tidak tampil
            $browser->type('cari', 'Dusk PBI-03')
                ->press('Cari')
                ->waitUntil(self::HASIL_CARI_DIMUAT)
                ->assertSeeIn('table', $nama)
                ->assertSeeIn('table', 'Baik')
                ->assertDontSeeIn('table', 'Kalibrasi > 1 tahun');

            // (U) Ubah kondisi dan tanggal kalibrasi; alat langsung ditandai
            $browser->clickLink('Ubah')
                ->assertSee('Ubah Alat')
                ->select('kondisi', InventarisAlat::KONDISI_RUSAK)
                ->script("document.getElementById('tanggal_kalibrasi').value = '".now()->subMonths(15)->toDateString()."';");

            $browser->press('Simpan Perubahan')
                ->assertPathIs('/kader/inventaris')
                ->assertSee('berhasil diperbarui')
                ->type('cari', 'Dusk PBI-03')
                ->press('Cari')
                ->waitUntil(self::HASIL_CARI_DIMUAT)
                ->assertSeeIn('table', 'Rusak')
                ->assertSeeIn('table', 'Kalibrasi > 1 tahun');

            // (D) Batal di dialog tidak menghapus, lalu hapus dengan konfirmasi
            $browser->press('Hapus')
                ->waitFor('dialog[open]')
                ->within('dialog[open]', fn (Browser $dialog) => $dialog->assertSee('Konfirmasi hapus')->press('Batal'))
                ->assertSeeIn('table', $nama)
                ->press('Hapus')
                ->waitFor('dialog[open]')
                ->within('dialog[open]', fn (Browser $dialog) => $dialog->press('Ya, hapus'))
                ->assertPathIs('/kader/inventaris')
                ->assertSee('berhasil dihapus')
                ->assertDontSeeIn('table', $nama);
        });

        $this->assertDatabaseMissing('inventaris_alat', ['nama' => $nama]);
    }

    public function test_kader_lain_tidak_melihat_alat_dan_admin_melihat_semua_posyandu(): void
    {
        $alat = InventarisAlat::create([
            'posyandu_id' => $this->akun('kader1@posyanduku.test')->kader->posyandu_id,
            'nama' => self::AWALAN.' Microtoise Melati',
            'jenis' => 'Microtoise',
            'jumlah' => 1,
            'kondisi' => InventarisAlat::KONDISI_BAIK,
            'tanggal_kalibrasi' => now()->subMonths(13)->toDateString(),
        ]);

        $this->browse(function (Browser $browser) use ($alat) {
            // Kader posyandu lain tidak melihat dan tidak dapat mengubah alat Melati
            $browser->loginAs($this->akun('kader2@posyanduku.test'))
                ->visit('/kader/inventaris?cari='.urlencode('Dusk PBI-03'))
                ->assertSee('Posyandu Mawar 02')
                ->assertDontSee($alat->nama)
                ->visit('/kader/inventaris/'.$alat->id.'/edit')
                ->assertSee('403');

            // Admin melihat semua posyandu, tanpa tombol tambah/ubah/hapus
            $browser->loginAs($this->akun('admin@posyanduku.test'))
                ->visit('/admin/inventaris?cari='.urlencode('Dusk PBI-03'))
                ->assertSee('Inventaris Alat Seluruh Posyandu')
                ->assertSeeIn('table', $alat->nama)
                ->assertSeeIn('table', 'Posyandu Melati 01')
                ->assertSeeIn('table', 'Kalibrasi > 1 tahun')
                ->assertDontSee('Tambah Alat')
                ->assertMissing('table button');
        });
    }
}
