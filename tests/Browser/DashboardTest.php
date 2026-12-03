<?php

namespace Tests\Browser;

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji browser akses dashboard per role (FR-10, PSKC-35).
 *
 * Memakai akun admin, kader1 (Posyandu Melati 01), dan ortu1 dari MasterDataSeeder.
 */
class DashboardTest extends DuskTestCase
{
    private function akun(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_admin_melihat_ringkasan_semua_posyandu(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->akun('admin@posyanduku.test'))
                ->visit('/dashboard')
                ->assertSee('Ringkasan semua posyandu')
                ->assertPresent('[data-ringkasan="posyandu-aktif"]')
                ->assertPresent('[data-ringkasan="alat-perlu-perhatian"]')
                ->assertSee('Jadwal terdekat')
                ->clickLink('Lihat inventaris')
                ->assertPathIs('/admin/inventaris');
        });
    }

    public function test_kader_hanya_melihat_ringkasan_posyandunya(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->akun('kader1@posyanduku.test'))
                ->visit('/dashboard')
                ->assertSee('Posyandu Melati 01')
                ->assertMissing('[data-ringkasan="posyandu-aktif"]')
                ->assertPresent('[data-ringkasan="jumlah-balita"]')
                ->clickLink('Lihat inventaris')
                ->assertPathIs('/kader/inventaris');
        });
    }

    public function test_orang_tua_tidak_dapat_membuka_dashboard(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->akun('ortu1@posyanduku.test'))
                ->visit('/dashboard')
                ->assertSee('403');
        });
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->logout()
                ->visit('/dashboard')
                ->assertPathIs('/login');
        });
    }
}
