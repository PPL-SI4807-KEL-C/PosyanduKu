<?php

namespace Tests\Feature;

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
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user;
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

        $this->assertSame(['Dashboard', 'Posyandu'], $label);
    }

    public function test_kader_hanya_melihat_menu_kader(): void
    {
        $label = $this->labelMenu($this->pengguna(Navigasi::ROLE_KADER));

        $this->assertContains('Skrining KPSP', $label);
        $this->assertNotContains('Posyandu', $label);
    }

    public function test_orang_tua_hanya_melihat_artikel(): void
    {
        $label = $this->labelMenu($this->pengguna(Navigasi::ROLE_ORANG_TUA));

        $this->assertSame(['Artikel'], $label);
    }

    public function test_tamu_melihat_semua_menu_selama_fitur_login_belum_ada(): void
    {
        $label = $this->labelMenu(null);

        $this->assertContains('Posyandu', $label);
        $this->assertContains('Skrining KPSP', $label);
        $this->assertSame(1, count(array_keys($label, 'Dashboard')), 'Menu yang sama untuk beberapa role hanya tampil sekali.');
    }

    public function test_layout_menampilkan_menu_dan_role_pengguna(): void
    {
        $this->actingAs($this->pengguna(Navigasi::ROLE_ADMIN))
            ->get(route('admin.posyandu.index'))
            ->assertOk()
            ->assertSee('aria-current="page"', false)
            ->assertSee('Admin')
            ->assertDontSee('Skrining KPSP');
    }
}
