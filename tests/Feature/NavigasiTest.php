<?php

namespace Tests\Feature;

use App\Models\Posyandu;
use App\Models\User;
use App\Support\Navigasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Layout dan navigasi per role (PSKC-32).
 */
class NavigasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function pengguna(string $role): User
    {
        return User::factory()->create(['role' => $role, 'aktif' => true]);
    }

    /**
     * @return list<string>
     */
    private function labelMenu(?User $user): array
    {
        return array_column(Navigasi::untuk($user), 'label');
    }

    public function test_admin_hanya_melihat_menu_admin(): void
    {
        $label = $this->labelMenu($this->pengguna(Navigasi::ROLE_ADMIN));

        $this->assertContains('Posyandu', $label);
        $this->assertContains('Standar Antropometri', $label);
        $this->assertNotContains('Skrining KPSP', $label);
        $this->assertNotContains('Anak Saya', $label);
    }

    public function test_setiap_pbi_punya_menu(): void
    {
        $pbi = collect(Navigasi::MENU)->flatten(1)->pluck('pbi')->filter(fn (string $kode) => str_starts_with($kode, 'PBI-'))->unique();

        foreach (range(1, 21) as $nomor) {
            $this->assertContains(sprintf('PBI-%02d', $nomor), $pbi);
        }
    }

    public function test_kader_hanya_melihat_menu_kader(): void
    {
        $label = $this->labelMenu($this->pengguna(Navigasi::ROLE_KADER));

        $this->assertContains('Skrining KPSP', $label);
        $this->assertNotContains('Posyandu', $label);
    }

    public function test_orang_tua_hanya_melihat_menu_orang_tua(): void
    {
        $label = $this->labelMenu($this->pengguna(Navigasi::ROLE_ORANG_TUA));

        $this->assertContains('Anak Saya', $label);
        $this->assertContains('Artikel', $label);
        $this->assertNotContains('Dashboard', $label);
        $this->assertNotContains('Posyandu', $label);
    }

    public function test_menu_fitur_yang_belum_dibuat_membuka_halaman_sedang_dikembangkan(): void
    {
        $menu = collect(Navigasi::untuk($this->pengguna(Navigasi::ROLE_KADER)))->keyBy('label');

        $this->assertTrue($menu['Skrining KPSP']['tersedia']);
        $this->assertSame(route('kader.skrining-kpsp.index'), $menu['Skrining KPSP']['url']);
        $this->assertTrue($menu['Vitamin A & Obat Cacing']['tersedia']);
        $this->assertSame(route('kader.suplementasi.index'), $menu['Vitamin A & Obat Cacing']['url']);
        $this->assertTrue($menu['Inventaris Alat']['tersedia']);
        $this->assertSame(route('kader.inventaris.index'), $menu['Inventaris Alat']['url']);
        $this->assertFalse($menu['Daftar Hadir']['tersedia']);
        $this->assertSame(route('fitur.segera', 'kader.daftar-hadir.index'), $menu['Daftar Hadir']['url']);
    }

    public function test_halaman_sedang_dikembangkan_menampilkan_pbi_dan_pic(): void
    {
        $item = collect(Navigasi::MENU[Navigasi::ROLE_KADER])->firstWhere('route', 'kader.daftar-hadir.index');

        $this->assertNotNull($item, 'Menu daftar hadir kader tidak ditemukan di Navigasi::MENU.');

        $respons = $this->actingAs($this->pengguna(Navigasi::ROLE_KADER))
            ->get(route('fitur.segera', 'kader.daftar-hadir.index'))
            ->assertOk()
            ->assertSee('Fitur ini sedang dikembangkan.')
            ->assertSee($item['pbi'])
            ->assertSee('aria-current="page"', false);

        if (isset($item['pic'])) {
            $respons->assertSee($item['pic']);
        }
    }

    public function test_halaman_sedang_dikembangkan_hanya_untuk_menu_terdaftar(): void
    {
        $this->get(route('fitur.segera', 'tidak.ada'))->assertNotFound();
    }

    public function test_tamu_tidak_melihat_menu_dan_diarahkan_ke_masuk_atau_daftar(): void
    {
        $this->assertSame([], $this->labelMenu(null));

        $this->get(route('fitur.segera', 'kader.rujukan.index'))
            ->assertOk()
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false);
    }

    public function test_layout_menampilkan_menu_dan_role_pengguna(): void
    {
        $this->actingAs($this->pengguna(Navigasi::ROLE_ADMIN))
            ->get(route('admin.posyandu.index'))
            ->assertOk()
            ->assertSee('aria-current="page"', false)
            ->assertSee('Admin')
            ->assertSee('Kelompok C PPL-SI4807')
            ->assertDontSee('Skrining KPSP');
    }

    public function test_tombol_hapus_memakai_dialog_konfirmasi(): void
    {
        $posyandu = Posyandu::factory()->create(['nama' => 'Posyandu Melati 01']);

        $this->actingAs($this->pengguna(Navigasi::ROLE_ADMIN))
            ->get(route('admin.posyandu.index'))
            ->assertOk()
            ->assertSee('<dialog', false)
            ->assertSee('Hapus posyandu Posyandu Melati 01?')
            ->assertSee('action="'.route('admin.posyandu.destroy', $posyandu).'"', false)
            ->assertSee('name="_method" value="DELETE"', false);
    }
}
