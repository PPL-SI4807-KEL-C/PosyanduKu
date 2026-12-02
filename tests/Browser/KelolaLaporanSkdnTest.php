<?php

namespace Tests\Browser;

use App\Models\LaporanSkdn;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji browser PBI-16 Kelola Laporan SKDN (PSKC-16).
 *
 * Memakai kader1 (Posyandu Melati 01) dan admin dari MasterDataSeeder. Laporan uji memakai
 * periode tahun 2021 agar tidak bentrok dengan data contoh, dan dibersihkan di awal setiap test.
 */
class KelolaLaporanSkdnTest extends DuskTestCase
{
    private const TAHUN_UJI = 2021;

    protected function setUp(): void
    {
        parent::setUp();

        LaporanSkdn::where('tahun', self::TAHUN_UJI)->delete();
    }

    private function kader(): User
    {
        return User::where('email', 'kader1@posyanduku.test')->firstOrFail();
    }

    private function isiLaporan(Browser $browser, int $bulan, int $s, int $k, int $d, int $n): Browser
    {
        return $browser->select('bulan', (string) $bulan)
            ->type('tahun', (string) self::TAHUN_UJI)
            ->type('s', (string) $s)
            ->type('k', (string) $k)
            ->type('d', (string) $d)
            ->type('n', (string) $n);
    }

    public function test_kader_membuat_mengubah_dan_menghapus_laporan_draft(): void
    {
        $this->browse(function (Browser $browser) {
            // (C) Validasi K ≤ S, D ≤ S, N ≤ D
            $browser->loginAs($this->kader())
                ->visit('/skdn')
                ->clickLink('Buat Laporan');

            $this->isiLaporan($browser, 1, 40, 41, 30, 31)
                ->press('Simpan sebagai Draft')
                ->assertSee('tidak boleh melebihi');

            // (C) Simpan laporan valid
            $this->isiLaporan($browser, 1, 40, 38, 30, 24)
                ->press('Simpan sebagai Draft')
                ->assertPathIs('/skdn')
                ->assertSee('Laporan SKDN berhasil dibuat.');

            // (C) Satu laporan per posyandu per periode
            $browser->visit('/skdn/create');
            $this->isiLaporan($browser, 1, 10, 10, 10, 10)
                ->press('Simpan sebagai Draft')
                ->assertSee('Laporan SKDN untuk periode ini sudah ada.');

            // (R) Daftar dengan persentase D/S dan N/D
            $browser->visit('/skdn?status=draft')
                ->assertSeeIn('table', 'Januari '.self::TAHUN_UJI)
                ->assertSeeIn('table', '75%')
                ->assertSeeIn('table', '80%');

            // (U) Ubah selama draft
            $laporan = LaporanSkdn::where('tahun', self::TAHUN_UJI)->firstOrFail();
            $browser->visit('/skdn/'.$laporan->id)
                ->clickLink('Edit Laporan')
                ->type('d', '32')
                ->press('Simpan Perubahan')
                ->assertPathIs('/skdn/'.$laporan->id)
                ->assertSee('Laporan SKDN berhasil diperbarui.')
                ->assertSee('32');

            // (D) Hapus selama draft
            $browser->press('Hapus')
                ->acceptDialog()
                ->waitForText('Laporan SKDN berhasil dihapus.')
                ->assertPathIs('/skdn');
        });

        $this->assertDatabaseMissing('laporan_skdn', ['tahun' => self::TAHUN_UJI]);
    }

    public function test_kader_mengirim_admin_memverifikasi_lalu_pdf_dapat_diunduh(): void
    {
        $kader = $this->kader();
        $laporan = LaporanSkdn::create([
            'posyandu_id' => $kader->kader->posyandu_id,
            'kader_id' => $kader->kader->id,
            'bulan' => 2,
            'tahun' => self::TAHUN_UJI,
            's' => 40, 'k' => 38, 'd' => 30, 'n' => 24,
            'status' => 'draft',
        ]);

        $this->browse(function (Browser $browser) use ($kader, $laporan) {
            // Kader mengirim laporan ke admin
            $browser->loginAs($kader)
                ->visit('/skdn/'.$laporan->id)
                ->press('Kirim ke Admin')
                ->acceptDialog()
                ->waitForText('berhasil dikirim untuk diverifikasi')
                ->assertDontSee('Edit Laporan');

            // Admin memverifikasi; laporan terverifikasi dapat diunduh dalam PDF
            $browser->loginAs(User::where('email', 'admin@posyanduku.test')->firstOrFail())
                ->visit('/skdn/'.$laporan->id)
                ->press('✅ Verifikasi')
                ->acceptDialog()
                ->waitForText('Laporan SKDN berhasil diverifikasi.')
                ->assertSeeLink('Unduh PDF');
        });

        $this->assertSame('diverifikasi', $laporan->refresh()->status);
    }
}
