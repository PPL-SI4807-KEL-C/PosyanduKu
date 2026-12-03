<?php

namespace Tests\Feature;

use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfilOrangTuaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_orang_tua_dapat_melihat_halaman_profil(): void
    {
        $posyandu = Posyandu::factory()->create();
        $user = User::factory()->create([
            'role' => 'orang_tua',
            'aktif' => true,
        ]);

        OrangTua::create([
            'user_id' => $user->id,
            'posyandu_id' => $posyandu->id,
            'alamat' => 'Jl. Melati No. 1',
            'telepon' => '081234567890',
            'status_verifikasi' => OrangTua::STATUS_MENUNGGU,
        ]);

        $this->actingAs($user)
            ->get(route('orang-tua.profil.edit'))
            ->assertOk()
            ->assertSeeText('Profil Orang Tua / Wali')
            ->assertSeeText($user->name);
    }

    public function test_orang_tua_dapat_memperbarui_profil(): void
    {
        $posyandu = Posyandu::factory()->create();
        $user = User::factory()->create([
            'role' => 'orang_tua',
            'aktif' => true,
        ]);

        OrangTua::create([
            'user_id' => $user->id,
            'posyandu_id' => $posyandu->id,
            'alamat' => 'Jl. Melati No. 1',
            'telepon' => '081234567890',
            'status_verifikasi' => OrangTua::STATUS_MENUNGGU,
        ]);

        $this->actingAs($user)
            ->put(route('orang-tua.profil.update'), [
                'name' => 'Dina Orang Tua',
                'email' => 'dina.orangtua@example.test',
                'telepon' => '081234567891',
                'alamat' => 'Jl. Melati No. 2',
            ])
            ->assertRedirect(route('orang-tua.profil.edit'))
            ->assertSessionHas('sukses', 'Profil dan kontak Anda berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Dina Orang Tua',
            'email' => 'dina.orangtua@example.test',
        ]);
        $this->assertDatabaseHas('orang_tua', [
            'user_id' => $user->id,
            'telepon' => '081234567891',
            'alamat' => 'Jl. Melati No. 2',
        ]);
    }
}
