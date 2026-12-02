<?php

namespace Tests\Browser;

use App\Models\Posyandu;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji browser PBI-01 Kelola Data Posyandu (PSKC-1).
 *
 * Memakai data MasterDataSeeder; jalankan `php artisan migrate:fresh --seed` sebelum `php artisan dusk`.
 * Data buatan test ditandai awalan "[Dusk PBI-01]" dan dibersihkan di awal setiap test.
 */
class KelolaPosyanduTest extends DuskTestCase
{
    private const AWALAN = '[Dusk PBI-01]';

    /**
     * Tunggu halaman hasil pencarian selesai dimuat agar assertion tidak membaca halaman lama.
     */
    private const HASIL_CARI_DIMUAT = "new URLSearchParams(window.location.search).has('cari') && document.readyState === 'complete'";

    protected function setUp(): void
    {
        parent::setUp();

        Posyandu::where('nama', 'like', self::AWALAN.'%')->delete();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@posyanduku.test')->firstOrFail();
    }

    public function test_admin_menambah_mencari_mengubah_dan_menghapus_posyandu(): void
    {
        $nama = self::AWALAN.' Posyandu Anggrek';

        $this->browse(function (Browser $browser) use ($nama) {
            // (C) Tambah posyandu
            $browser->loginAs($this->admin())
                ->visit('/admin/posyandu')
                ->assertSee('Data Posyandu')
                ->clickLink('Tambah Posyandu')
                ->assertPathIs('/admin/posyandu/create')
                ->type('nama', $nama)
                ->type('wilayah', 'Kelurahan Dusk')
                ->type('alamat', 'Balai Warga RW 09')
                ->press('Simpan')
                ->assertPathIs('/admin/posyandu')
                ->assertSee('berhasil ditambahkan')
                ->assertSee($nama);

            // (C) Nama unik dalam satu wilayah
            $browser->visit('/admin/posyandu/create')
                ->type('nama', $nama)
                ->type('wilayah', 'Kelurahan Dusk')
                ->type('alamat', 'Alamat lain')
                ->press('Simpan')
                ->assertPathIs('/admin/posyandu/create')
                ->assertSee('Nama posyandu sudah dipakai di wilayah ini.');

            // (R) Pencarian nama
            $browser->visit('/admin/posyandu')
                ->type('cari', 'Anggrek')
                ->press('Cari')
                ->waitUntil(self::HASIL_CARI_DIMUAT)
                ->assertSee($nama)
                ->assertDontSee('Posyandu Mawar 02');

            // (U) Ubah data dan nonaktifkan
            $browser->clickLink('Ubah')
                ->assertSee('Ubah Posyandu')
                ->type('alamat', 'Gedung Serbaguna RW 09')
                ->select('status', Posyandu::STATUS_NONAKTIF)
                ->press('Simpan Perubahan')
                ->assertPathIs('/admin/posyandu')
                ->assertSee('berhasil diperbarui')
                ->type('cari', 'Anggrek')
                ->press('Cari')
                ->waitUntil(self::HASIL_CARI_DIMUAT)
                ->assertSee('Gedung Serbaguna RW 09')
                ->assertSee('Nonaktif');

            // (D) Batal di dialog tidak menghapus, lalu hapus dengan konfirmasi
            $browser->press('Hapus')
                ->waitFor('dialog[open]')
                ->within('dialog[open]', fn (Browser $dialog) => $dialog->assertSee('Konfirmasi hapus')->press('Batal'))
                ->assertSee($nama)
                ->press('Hapus')
                ->waitFor('dialog[open]')
                ->within('dialog[open]', fn (Browser $dialog) => $dialog->press('Ya, hapus'))
                ->assertPathIs('/admin/posyandu')
                ->assertSee('berhasil dihapus')
                ->assertDontSeeIn('table', $nama);
        });
    }

    public function test_posyandu_yang_sudah_dipakai_hanya_dapat_dinonaktifkan(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin())
                ->visit('/admin/posyandu?cari=Melati+01')
                ->assertSee('Posyandu Melati 01')
                ->press('Hapus')
                ->waitFor('dialog[open]')
                ->within('dialog[open]', fn (Browser $dialog) => $dialog->press('Ya, hapus'))
                ->assertPathIs('/admin/posyandu')
                ->assertSee('tidak dapat dihapus')
                ->assertSee('Posyandu Melati 01');
        });
    }

    public function test_kader_tidak_dapat_membuka_halaman_posyandu(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs(User::where('email', 'kader1@posyanduku.test')->firstOrFail())
                ->visit('/admin/posyandu')
                ->assertSee('403');
        });
    }
}
