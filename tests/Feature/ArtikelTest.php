<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * PBI-19 Kelola Artikel Edukasi (PSKC-19).
 */
class ArtikelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->create([
            'role' => 'kader',
            'aktif' => true,
        ]));
    }

    // -----------------------------------------------------------------------
    // (C) Tambah artikel
    // -----------------------------------------------------------------------

    public function test_kader_dapat_menyimpan_artikel_sebagai_draft(): void
    {
        $penulis = User::factory()->create();

        $this->post(route('kader.artikel.store'), [
            'judul' => 'Cara Menjaga Kesehatan Balita',
            'isi' => 'Isi artikel panjang tentang kesehatan balita.',
            'kategori' => 'gizi',
        ])->assertRedirect(route('kader.artikel.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('artikel', [
            'judul' => 'Cara Menjaga Kesehatan Balita',
            'kategori' => 'gizi',
            'status' => Artikel::STATUS_DRAFT,
            'penulis_id' => auth()->id(),
        ]);
    }

    public function test_judul_isi_dan_kategori_wajib_diisi(): void
    {
        $this->post(route('kader.artikel.store'), [])
            ->assertSessionHasErrors(['judul', 'isi', 'kategori']);

        $this->assertDatabaseCount('artikel', 0);
    }

    public function test_kategori_tidak_valid_ditolak(): void
    {
        $this->post(route('kader.artikel.store'), [
            'judul' => 'Judul Valid',
            'isi' => 'Isi valid.',
            'kategori' => 'kategori_tidak_ada',
        ])->assertSessionHasErrors('kategori');
    }

    public function test_foto_artikel_ditolak_saat_membuat_artikel(): void
    {
        $gambar = UploadedFile::fake()->image('artikel-gizi.jpg', 800, 600);

        $this->post(route('kader.artikel.store'), [
            'judul' => 'Artikel Tanpa Foto',
            'isi' => 'Isi artikel tanpa foto.',
            'kategori' => 'gizi',
            'gambar' => $gambar,
        ])->assertSessionHasErrors('gambar');

        $this->assertDatabaseCount('artikel', 0);
    }

    public function test_foto_artikel_ditolak_saat_memperbarui_artikel(): void
    {
        $artikel = Artikel::factory()->create(['isi' => 'Isi sebelum perubahan.']);

        $this->put(route('kader.artikel.update', $artikel), [
            'judul' => $artikel->judul,
            'isi' => 'Isi yang seharusnya tidak tersimpan.',
            'kategori' => $artikel->kategori,
            'status' => Artikel::STATUS_DRAFT,
            'gambar' => UploadedFile::fake()->image('artikel-gizi.jpg', 800, 600),
        ])->assertSessionHasErrors('gambar');

        $this->assertSame('Isi sebelum perubahan.', $artikel->refresh()->isi);
    }

    public function test_form_artikel_tidak_menampilkan_input_foto(): void
    {
        $this->assertFalse(Schema::hasColumn('artikel', 'gambar'));

        $this->get(route('kader.artikel.create'))
            ->assertOk()
            ->assertDontSee('type="file"', false)
            ->assertDontSee('Gambar artikel');

        $artikel = Artikel::factory()->create();

        $this->get(route('kader.artikel.edit', $artikel))
            ->assertOk()
            ->assertDontSee('type="file"', false)
            ->assertDontSee('Gambar artikel');
    }

    // -----------------------------------------------------------------------
    // (R) Daftar dan baca artikel
    // -----------------------------------------------------------------------

    public function test_daftar_artikel_menampilkan_semua_status(): void
    {
        Artikel::factory()->create(['judul' => 'Artikel Draft', 'status' => Artikel::STATUS_DRAFT]);
        Artikel::factory()->terbit()->create(['judul' => 'Artikel Terbit']);

        $this->get(route('kader.artikel.index'))
            ->assertOk()
            ->assertSee('Artikel Draft')
            ->assertSee('Artikel Terbit');
    }

    public function test_daftar_artikel_dapat_difilter_per_kategori(): void
    {
        Artikel::factory()->create(['judul' => 'Artikel Gizi', 'kategori' => 'gizi']);
        Artikel::factory()->create(['judul' => 'Artikel MPASI', 'kategori' => 'mpasi']);

        $this->get(route('kader.artikel.index', ['kategori' => 'gizi']))
            ->assertOk()
            ->assertSee('Artikel Gizi')
            ->assertDontSee('Artikel MPASI');
    }

    public function test_daftar_artikel_memakai_pagination(): void
    {
        Artikel::factory()->count(12)->create();

        $response = $this->get(route('kader.artikel.index'));

        $response->assertOk();
        $this->assertCount(10, $response->viewData('artikel'));
        $this->assertSame(12, $response->viewData('artikel')->total());
    }

    public function test_admin_dapat_membuka_halaman_kelola_artikel(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'aktif' => true]))
            ->get(route('kader.artikel.index'))
            ->assertOk();
    }

    public function test_orang_tua_dapat_membuka_halaman_artikel_publik(): void
    {
        Artikel::factory()->terbit()->create(['judul' => 'Artikel Terbit Publik']);

        $this->actingAs(User::factory()->create(['role' => 'orang_tua', 'aktif' => true]))
            ->get(route('kader.artikel.publik'))
            ->assertOk()
            ->assertSee('Artikel Terbit Publik');
    }

    public function test_orang_tua_tidak_dapat_membuka_halaman_kelola_artikel(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'orang_tua', 'aktif' => true]))
            ->get(route('kader.artikel.index'))
            ->assertForbidden();
    }

    public function test_orang_tua_hanya_melihat_artikel_terbit_di_halaman_publik(): void
    {
        Artikel::factory()->create(['judul' => 'Artikel Draft Tersembunyi', 'status' => Artikel::STATUS_DRAFT]);
        Artikel::factory()->terbit()->create(['judul' => 'Artikel Terbit Publik']);
        Artikel::factory()->arsip()->create(['judul' => 'Artikel Arsip Tersembunyi']);

        $this->actingAs(User::factory()->create(['role' => 'orang_tua', 'aktif' => true]))
            ->get(route('kader.artikel.publik'))
            ->assertOk()
            ->assertSee('Artikel Terbit Publik')
            ->assertDontSee('Artikel Draft Tersembunyi')
            ->assertDontSee('Artikel Arsip Tersembunyi');
    }

    public function test_halaman_publik_dapat_difilter_per_kategori(): void
    {
        Artikel::factory()->terbit()->create(['judul' => 'Artikel Gizi Publik', 'kategori' => 'gizi']);
        Artikel::factory()->terbit()->create(['judul' => 'Artikel Imunisasi Publik', 'kategori' => 'imunisasi']);

        $this->get(route('kader.artikel.publik', ['kategori' => 'gizi']))
            ->assertOk()
            ->assertSee('Artikel Gizi Publik')
            ->assertDontSee('Artikel Imunisasi Publik');
    }

    public function test_detail_artikel_dapat_dilihat(): void
    {
        $artikel = Artikel::factory()->terbit()->create(['judul' => 'Detail Artikel Terbit']);

        $this->get(route('kader.artikel.show', $artikel))
            ->assertOk()
            ->assertSee('Detail Artikel Terbit');
    }

    public function test_orang_tua_dapat_membuka_detail_artikel_terbit_dan_kembali_ke_daftar_publik(): void
    {
        $artikel = Artikel::factory()->terbit()->create(['judul' => 'Detail Artikel Publik']);

        $this->actingAs(User::factory()->create(['role' => 'orang_tua', 'aktif' => true]))
            ->get(route('kader.artikel.show', $artikel))
            ->assertOk()
            ->assertSee('Detail Artikel Publik')
            ->assertSee(route('kader.artikel.publik'))
            ->assertDontSee('Ubah');
    }

    public function test_orang_tua_tidak_dapat_membuka_detail_artikel_nonpublik(): void
    {
        $artikel = Artikel::factory()->create(['status' => Artikel::STATUS_DRAFT]);

        $this->actingAs(User::factory()->create(['role' => 'orang_tua', 'aktif' => true]))
            ->get(route('kader.artikel.show', $artikel))
            ->assertNotFound();
    }

    // -----------------------------------------------------------------------
    // (U) Ubah artikel & publikasikan / arsipkan
    // -----------------------------------------------------------------------

    public function test_kader_dapat_mengubah_isi_artikel(): void
    {
        $artikel = Artikel::factory()->create();

        $this->put(route('kader.artikel.update', $artikel), [
            'judul' => 'Judul Baru',
            'isi' => 'Isi baru yang sudah diperbarui.',
            'kategori' => 'pengasuhan',
            'status' => Artikel::STATUS_DRAFT,
        ])->assertRedirect(route('kader.artikel.index'))
            ->assertSessionHas('sukses');

        $artikel->refresh();
        $this->assertSame('Judul Baru', $artikel->judul);
        $this->assertSame('pengasuhan', $artikel->kategori);
    }

    public function test_admin_dapat_mempublikasikan_artikel(): void
    {
        $artikel = Artikel::factory()->create(['status' => Artikel::STATUS_DRAFT]);

        $this->actingAs(User::factory()->create(['role' => 'admin', 'aktif' => true]))
            ->put(route('kader.artikel.update', $artikel), [
                'judul' => $artikel->judul,
                'isi' => $artikel->isi,
                'kategori' => $artikel->kategori,
                'status' => Artikel::STATUS_TERBIT,
            ])->assertRedirect(route('kader.artikel.index'));

        $this->assertSame(Artikel::STATUS_TERBIT, $artikel->refresh()->status);
    }

    public function test_admin_dapat_mengarsipkan_artikel(): void
    {
        $artikel = Artikel::factory()->terbit()->create();

        $this->actingAs(User::factory()->create(['role' => 'admin', 'aktif' => true]))
            ->put(route('kader.artikel.update', $artikel), [
                'judul' => $artikel->judul,
                'isi' => $artikel->isi,
                'kategori' => $artikel->kategori,
                'status' => Artikel::STATUS_ARSIP,
            ])->assertRedirect(route('kader.artikel.index'));

        $this->assertSame(Artikel::STATUS_ARSIP, $artikel->refresh()->status);
    }

    public function test_kader_tidak_dapat_mempublikasikan_atau_mengarsipkan_artikel(): void
    {
        $artikel = Artikel::factory()->create(['status' => Artikel::STATUS_DRAFT]);

        foreach ([Artikel::STATUS_TERBIT, Artikel::STATUS_ARSIP] as $status) {
            $this->put(route('kader.artikel.update', $artikel), [
                'judul' => $artikel->judul,
                'isi' => $artikel->isi,
                'kategori' => $artikel->kategori,
                'status' => $status,
            ])->assertSessionHasErrors('status');
        }

        $this->assertSame(Artikel::STATUS_DRAFT, $artikel->refresh()->status);

        $this->get(route('kader.artikel.edit', $artikel))
            ->assertOk()
            ->assertSee('Hanya admin yang dapat mempublikasikan atau mengarsipkan artikel.');
    }

    public function test_status_yang_tidak_valid_ditolak_saat_ubah(): void
    {
        $artikel = Artikel::factory()->create();

        $this->put(route('kader.artikel.update', $artikel), [
            'judul' => $artikel->judul,
            'isi' => $artikel->isi,
            'kategori' => $artikel->kategori,
            'status' => 'tidak_valid',
        ])->assertSessionHasErrors('status');
    }

    // -----------------------------------------------------------------------
    // (D) Hapus artikel (hanya draft)
    // -----------------------------------------------------------------------

    public function test_artikel_draft_dapat_dihapus(): void
    {
        $artikel = Artikel::factory()->create(['status' => Artikel::STATUS_DRAFT]);

        $this->delete(route('kader.artikel.destroy', $artikel))
            ->assertRedirect(route('kader.artikel.index'))
            ->assertSessionHas('sukses');

        $this->assertModelMissing($artikel);
    }

    public function test_artikel_terbit_tidak_dapat_dihapus(): void
    {
        $artikel = Artikel::factory()->terbit()->create();

        $this->delete(route('kader.artikel.destroy', $artikel))
            ->assertRedirect(route('kader.artikel.index'))
            ->assertSessionHas('gagal');

        $this->assertModelExists($artikel);
    }

    public function test_artikel_arsip_tidak_dapat_dihapus(): void
    {
        $artikel = Artikel::factory()->arsip()->create();

        $this->delete(route('kader.artikel.destroy', $artikel))
            ->assertRedirect(route('kader.artikel.index'))
            ->assertSessionHas('gagal');

        $this->assertModelExists($artikel);
    }
}
