<?php

namespace Tests\Browser;

use App\Models\JadwalPosyandu;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji otomatis browser Laravel Dusk untuk PBI-13 (Kelola Jadwal Kegiatan) / PSKC-13.
 * Menguji alur lengkap Create, Read, Update, Delete (dengan modal konfirmasi), dan Orang Tua View.
 */
class JadwalKegiatanTest extends DuskTestCase
{
    /**
     * Uji alur lengkap CRUD jadwal kegiatan posyandu untuk Kader dan Orang Tua.
     */
    public function test_alur_lengkap_kelola_jadwal_kegiatan_pbi_13(): void
    {
        // Gunakan akun kader dan orang tua dari MasterDataSeeder (Posyandu Melati 01)
        $kader = User::where('email', 'kader1@posyanduku.test')->firstOrFail();
        $orangTua = User::where('email', 'ortu1@posyanduku.test')->firstOrFail();

        // Pastikan tidak ada jadwal sisa pengujian sebelumnya untuk posyandu Melati
        JadwalPosyandu::where('kegiatan', 'like', '%PBI-13 Dusk%')->delete();

        $tanggalKegiatan = now()->addDays(7)->format('Y-m-d');
        $tanggalJadwalUlang = now()->addDays(10)->format('Y-m-d');

        $this->browse(function (Browser $browser) use ($kader, $orangTua, $tanggalKegiatan, $tanggalJadwalUlang) {
            // =========================================================================
            // 1. (Read - Awal): Kader Login dan Buka Halaman Index Jadwal
            // =========================================================================
            $browser->loginAs($kader)
                ->visit('/kader/jadwal')
                ->assertPathIs('/kader/jadwal')
                ->assertSee('Jadwal Kegiatan Posyandu')
                ->assertSee('Posyandu Melati 01')
                ->assertSee('+ Tambah Jadwal');

            // =========================================================================
            // 2. (Create): Form Tambah Jadwal Baru
            // =========================================================================
            $browser->clickLink('+ Tambah Jadwal')
                ->assertPathIs('/kader/jadwal/create')
                ->assertSee('Tambah Jadwal Kegiatan')
                ->script("document.getElementById('tanggal').value = '{$tanggalKegiatan}'; document.getElementById('jam').value = '08:30';");

            $browser->type('lokasi', 'Balai Warga RW 01 Melati')
                ->type('kegiatan', '[PBI-13 Dusk] Penimbangan balita rutin dan imunisasi polio')
                ->press('Simpan Jadwal')
                ->assertPathIs('/kader/jadwal')
                ->assertSee('berhasil ditambahkan')
                ->assertSee('[PBI-13 Dusk] Penimbangan balita rutin dan imunisasi polio')
                ->assertSee('Balai Warga RW 01 Melati')
                ->assertSee('Dijadwalkan');

            // =========================================================================
            // 3. (Read & Filter): Pencarian dan Filter Status Jadwal
            // =========================================================================
            $browser->type('cari', 'RW 01 Melati')
                ->press('Cari')
                ->assertSee('[PBI-13 Dusk] Penimbangan balita rutin dan imunisasi polio')
                ->type('cari', 'LokasiTidakAdaXYZ999')
                ->press('Cari')
                ->assertSee('Belum ada jadwal kegiatan posyandu')
                ->clickLink('Reset')
                ->assertSee('[PBI-13 Dusk] Penimbangan balita rutin dan imunisasi polio');

            // =========================================================================
            // 4. (Update): Edit / Jadwalkan Ulang Agenda Kegiatan
            // =========================================================================
            $browser->clickLink('Ubah')
                ->assertSee('Jadwalkan Ulang / Edit Kegiatan')
                ->script("document.getElementById('tanggal').value = '{$tanggalJadwalUlang}'; document.getElementById('jam').value = '09:00';");

            $browser->type('lokasi', 'Posyandu Terpadu Gedung Serbaguna RW 01')
                ->type('kegiatan', '[PBI-13 Dusk] Agenda Diperbarui: Penimbangan, Vitamin A, dan PMT')
                ->press('Simpan Perubahan')
                ->assertPathIs('/kader/jadwal')
                ->assertSee('berhasil diperbarui')
                ->assertSee('[PBI-13 Dusk] Agenda Diperbarui: Penimbangan, Vitamin A, dan PMT')
                ->assertSee('Posyandu Terpadu Gedung Serbaguna RW 01');

            // =========================================================================
            // 5. (Orang Tua View): Orang Tua Melihat Jadwal Posyandu Anaknya
            // =========================================================================
            $browser->loginAs($orangTua)
                ->visit('/orang-tua/jadwal')
                ->assertPathIs('/orang-tua/jadwal')
                ->assertSee('Jadwal Kegiatan Posyandu')
                ->assertSee('Posyandu Melati 01')
                ->assertSee('[PBI-13 Dusk] Agenda Diperbarui: Penimbangan, Vitamin A, dan PMT')
                ->assertSee('Posyandu Terpadu Gedung Serbaguna RW 01')
                ->assertSee('Pukul 09:00 WIB')
                ->assertSee('Informasi untuk Orang Tua');

            // =========================================================================
            // 6. (Delete / Cancel): Kader Membatalkan / Menghapus Jadwal via Modal Konfirmasi
            // =========================================================================
            $browser->loginAs($kader)
                ->visit('/kader/jadwal')
                ->assertSee('[PBI-13 Dusk] Agenda Diperbarui: Penimbangan, Vitamin A, dan PMT')
                ->press('Batalkan / Hapus')
                ->waitFor('dialog[open]')
                ->within('dialog[open]', function (Browser $modal) {
                    $modal->assertSee('Konfirmasi hapus')
                        ->press('Ya, hapus');
                })
                ->assertPathIs('/kader/jadwal')
                ->assertSee('berhasil')
                ->assertDontSee('[PBI-13 Dusk] Agenda Diperbarui: Penimbangan, Vitamin A, dan PMT');
        });
    }

    /**
     * Uji validasi form tambah jadwal kegiatan (tanggal tidak boleh di masa lampau).
     */
    public function test_validasi_form_jadwal_tidak_boleh_di_masa_lampau(): void
    {
        $kader = User::where('email', 'kader1@posyanduku.test')->firstOrFail();

        $this->browse(function (Browser $browser) use ($kader) {
            $browser->loginAs($kader)
                ->visit('/kader/jadwal/create')
                ->assertPathIs('/kader/jadwal/create')
                ->script("document.querySelector('form[action$=\"/kader/jadwal\"]').setAttribute('novalidate', 'true'); document.getElementById('tanggal').value = '".now()->subDays(2)->format('Y-m-d')."'; document.getElementById('jam').value = '08:00';");

            $browser->type('lokasi', 'Pos RW 01')
                ->type('kegiatan', 'Kegiatan masa lalu')
                ->press('Simpan Jadwal')
                ->assertPathIs('/kader/jadwal/create')
                ->assertSee('Tanggal kegiatan tidak boleh di masa lampau');
        });
    }
}
