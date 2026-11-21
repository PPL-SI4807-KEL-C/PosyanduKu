<?php

namespace Tests\Feature;

use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_registration_creates_pending_parent_and_redirects_to_parent_page(): void
    {
        $posyandu = Posyandu::factory()->create();

        $this->post(route('register'), [
            'name' => 'Dina Orang Tua',
            'email' => 'dina@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'posyandu_id' => $posyandu->id,
        ])
            ->assertRedirect(route('orang-tua.jadwal.index'))
            ->assertSessionHas('sukses', 'Pendaftaran berhasil. Akun Anda menunggu verifikasi kader posyandu.');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'dina@example.test',
            'role' => 'orang_tua',
        ]);
        $this->assertDatabaseHas('orang_tua', [
            'posyandu_id' => $posyandu->id,
            'status_verifikasi' => OrangTua::STATUS_MENUNGGU,
        ]);

        $this->get(route('orang-tua.jadwal.index'))
            ->assertOk()
            ->assertSee('Pendaftaran berhasil. Akun Anda menunggu verifikasi kader posyandu.');
    }

    public function test_parent_login_redirects_away_from_admin_dashboard(): void
    {
        $posyandu = Posyandu::factory()->create();
        $user = User::factory()->create([
            'email' => 'dina@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'orang_tua',
            'aktif' => true,
        ]);

        OrangTua::create([
            'user_id' => $user->id,
            'posyandu_id' => $posyandu->id,
            'status_verifikasi' => OrangTua::STATUS_MENUNGGU,
        ]);

        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->post(route('login'), [
            'email' => 'dina@example.test',
            'password' => 'Password123!',
        ])
            ->assertRedirect(route('orang-tua.jadwal.index'));

        $this->get(route('orang-tua.jadwal.index'))
            ->assertOk();
    }
}
