<?php

namespace Tests\Browser;

use App\Models\Kader;
use App\Models\Posyandu;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji browser PBI-02 Kelola Akun Kader (PSKC-2).
 *
 * Memakai data MasterDataSeeder; jalankan `php artisan migrate:fresh --seed` sebelum `php artisan dusk`.
 * Akun buatan test memakai email berakhiran "@dusk-pbi02.test" dan dibersihkan di awal setiap test.
 */
class KelolaKaderTest extends DuskTestCase
{
    private const DOMAIN = '@dusk-pbi02.test';

    protected function setUp(): void
    {
        parent::setUp();

        $userIds = User::where('email', 'like', '%'.self::DOMAIN)->pluck('id');
        Kader::whereIn('user_id', $userIds)->delete();
        User::whereIn('id', $userIds)->delete();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@posyanduku.test')->firstOrFail();
    }

    public function test_admin_membuat_mengubah_menonaktifkan_dan_menghapus_akun_kader(): void
    {
        $email = 'kader.anggrek'.self::DOMAIN;

        $this->browse(function (Browser $browser) use ($email) {
            // (C) Buat akun kader yang terhubung ke satu posyandu
            $browser->loginAs($this->admin())
                ->visit('/admin/kader')
                ->assertSee('Akun Kader')
                ->clickLink('Tambah Kader')
                ->assertPathIs('/admin/kader/create')
                ->type('name', 'Kader Anggrek Dusk')
                ->type('email', $email)
                ->select('posyandu_id', (string) $this->posyanduId('Posyandu Melati 01'))
                ->type('telepon', '081211112222')
                ->type('password', 'rahasia123')
                ->type('password_confirmation', 'rahasia123')
                ->press('Simpan')
                ->assertPathIs('/admin/kader')
                ->assertSee('berhasil dibuat')
                ->assertSee('Kader Anggrek Dusk');

            // (C) Email harus unik
            $browser->visit('/admin/kader/create')
                ->type('name', 'Kader Duplikat')
                ->type('email', $email)
                ->select('posyandu_id', (string) $this->posyanduId('Posyandu Melati 01'))
                ->type('telepon', '081211113333')
                ->type('password', 'rahasia123')
                ->type('password_confirmation', 'rahasia123')
                ->press('Simpan')
                ->assertPathIs('/admin/kader/create')
                ->assertSee('Email sudah dipakai akun lain.');

            // (R) Daftar kader per posyandu dan pencarian
            $browser->visit('/admin/kader')
                ->select('posyandu', (string) $this->posyanduId('Posyandu Mawar 02'))
                ->press('Tampilkan')
                ->assertSee('Kader Mawar')
                ->assertDontSee('Kader Anggrek Dusk')
                ->select('posyandu', '')
                ->type('cari', 'Anggrek Dusk')
                ->press('Tampilkan')
                ->assertSee('Kader Anggrek Dusk');

            // (U) Pindahkan posyandu dan nonaktifkan
            $browser->clickLink('Ubah')
                ->assertSee('Ubah Akun Kader')
                ->select('posyandu_id', (string) $this->posyanduId('Posyandu Mawar 02'))
                ->select('aktif', '0')
                ->press('Simpan Perubahan')
                ->assertPathIs('/admin/kader')
                ->assertSee('berhasil diperbarui')
                ->type('cari', 'Anggrek Dusk')
                ->press('Tampilkan')
                ->assertSee('Posyandu Mawar 02')
                ->assertSee('Nonaktif');

            // (D) Hapus dengan konfirmasi
            $browser->press('Hapus')
                ->waitFor('dialog[open]')
                ->within('dialog[open]', fn (Browser $dialog) => $dialog->assertSee('Konfirmasi hapus')->press('Ya, hapus'))
                ->assertPathIs('/admin/kader')
                ->assertSee('berhasil dihapus')
                ->assertDontSeeIn('table', 'Kader Anggrek Dusk');
        });
    }

    public function test_kader_yang_sudah_tercatat_di_data_lain_hanya_dapat_dinonaktifkan(): void
    {
        $kader = Kader::whereHas('user', fn ($query) => $query->where('email', 'kader1@posyanduku.test'))->firstOrFail();

        // Kader dari seeder dipakai sebagai verifikator orang tua, sehingga tercatat di data lain.
        $this->assertTrue($kader->isDipakai());

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin())
                ->visit('/admin/kader?cari=kader1%40posyanduku.test')
                ->assertSee('Kader Melati')
                ->press('Hapus')
                ->waitFor('dialog[open]')
                ->within('dialog[open]', fn (Browser $dialog) => $dialog->press('Ya, hapus'))
                ->assertSee('tidak dapat dihapus')
                ->assertSee('Kader Melati');
        });
    }

    public function test_admin_memfilter_kader_per_posyandu_dan_mencari_nama(): void
    {
        $this->browse(function (Browser $browser) {
            // (R) Filter per posyandu
            $browser->loginAs($this->admin())
                ->visit('/admin/kader')
                ->assertSeeIn('table', 'Kader Melati')
                ->assertSeeIn('table', 'Kader Mawar')
                ->select('posyandu', (string) $this->posyanduId('Posyandu Mawar 02'))
                ->press('Tampilkan')
                ->waitUntil("new URLSearchParams(window.location.search).has('posyandu') && document.readyState === 'complete'")
                ->assertSeeIn('table', 'Kader Mawar')
                ->assertDontSeeIn('table', 'Kader Melati');

            // (R) Pencarian nama tanpa hasil menampilkan pesan kosong
            $browser->visit('/admin/kader?cari='.urlencode('Tidak Ada Kader'))
                ->assertSee('Tidak ada akun kader yang cocok dengan filter.');
        });
    }

    private function posyanduId(string $nama): int
    {
        return (int) Posyandu::where('nama', $nama)->value('id');
    }
}
