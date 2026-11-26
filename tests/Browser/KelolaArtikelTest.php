<?php

namespace Tests\Browser;

use App\Models\Artikel;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji browser PBI-19 Kelola Artikel Edukasi (PSKC-19).
 *
 * Memakai akun kader1, admin, dan ortu1 dari MasterDataSeeder. Artikel buatan test ditandai
 * awalan "[Dusk PBI-19]" dan dibersihkan di awal setiap test.
 */
class KelolaArtikelTest extends DuskTestCase
{
    private const AWALAN = '[Dusk PBI-19]';

    protected function setUp(): void
    {
        parent::setUp();

        Artikel::where('judul', 'like', self::AWALAN.'%')->delete();
    }

    private function akun(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function tulisArtikel(Browser $browser, string $judul): Browser
    {
        return $browser->visit('/artikel')
            ->clickLink('Tulis Artikel')
            ->type('judul', $judul)
            ->select('kategori', 'mpasi')
            ->type('isi', 'Berikan MPASI bertahap mulai usia 6 bulan dengan tekstur yang sesuai.')
            ->press('Simpan sebagai Draft')
            ->assertPathIs('/artikel')
            ->assertSee('berhasil disimpan sebagai draft');
    }

    public function test_kader_menulis_admin_mempublikasikan_dan_orang_tua_membaca(): void
    {
        $judul = self::AWALAN.' MPASI Pertama';

        $this->browse(function (Browser $browser) use ($judul) {
            // (C) Kader menulis artikel; tersimpan sebagai draft
            $browser->loginAs($this->akun('kader1@posyanduku.test'));
            $this->tulisArtikel($browser, $judul)->assertSeeIn('table', $judul);

            // (U) Kader mengubah isi, tetapi tidak dapat mempublikasikan
            $browser->clickLink('Ubah')
                ->assertSee('Hanya admin yang dapat mempublikasikan atau mengarsipkan artikel.')
                ->assertMissing('select[name=status]')
                ->type('isi', 'Isi diperbarui: MPASI dimulai usia 6 bulan, tetap lanjutkan ASI.')
                ->press('Perbarui')
                ->assertSee('berhasil diperbarui');

            // (R) Orang tua belum melihat artikel draft
            $browser->loginAs($this->akun('ortu1@posyanduku.test'))
                ->visit('/artikel/publik')
                ->assertDontSee($judul);

            // (U) Admin mempublikasikan
            $browser->loginAs($this->akun('admin@posyanduku.test'))
                ->visit('/artikel')
                ->clickLink('Ubah')
                ->select('status', Artikel::STATUS_TERBIT)
                ->press('Perbarui')
                ->assertSee('berhasil diperbarui');

            // (R) Orang tua membaca artikel terbit dan memfilter per kategori
            $browser->loginAs($this->akun('ortu1@posyanduku.test'))
                ->visit('/artikel/publik?kategori=mpasi')
                ->assertSee($judul)
                ->visit('/artikel/publik?kategori=gizi')
                ->assertDontSee($judul);
        });

        $this->assertSame(Artikel::STATUS_TERBIT, Artikel::where('judul', $judul)->value('status'));
    }

    public function test_kader_menghapus_artikel_draft_dengan_konfirmasi(): void
    {
        $judul = self::AWALAN.' Draft Salah Input';

        $this->browse(function (Browser $browser) use ($judul) {
            $browser->loginAs($this->akun('kader1@posyanduku.test'));
            $this->tulisArtikel($browser, $judul);

            // (D) Batal di dialog tidak menghapus, lalu hapus dengan konfirmasi
            $browser->press('Hapus')
                ->dismissDialog()
                ->assertSeeIn('table', $judul)
                ->press('Hapus')
                ->acceptDialog()
                ->waitForText('berhasil dihapus')
                ->assertDontSeeIn('table', $judul);
        });

        $this->assertDatabaseMissing('artikel', ['judul' => $judul]);
    }
}
