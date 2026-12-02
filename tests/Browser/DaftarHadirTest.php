<?php

namespace Tests\Browser;

use App\Models\Balita;
use App\Models\DaftarHadir;
use App\Models\JadwalPosyandu;
use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\Rsvp;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji otomatis browser Laravel Dusk untuk PBI-15 (Kelola Daftar Hadir Kegiatan) / PSKC-15.
 *
 * Menguji seluruh kriteria penerimaan:
 * 1. Create & Batch Presensi Kader (menampilkan badge status RSVP dari PBI-14).
 * 2. Cegah duplikasi data hadir balita pada jadwal yang sama.
 * 3. Read Rekap Kader dan Riwayat Kehadiran Orang Tua.
 * 4. Update status kehadiran balita oleh Kader.
 * 5. Delete catatan daftar hadir melalui modal konfirmasi <x-hapus>.
 */
class DaftarHadirTest extends DuskTestCase
{
    public function test_alur_lengkap_crud_daftar_hadir_kader_dan_riwayat_orang_tua(): void
    {
        $kaderUser = User::where('email', 'kader1@posyanduku.test')->firstOrFail();
        $ortuUser = User::where('email', 'ortu1@posyanduku.test')->firstOrFail();
        $orangTua = OrangTua::where('user_id', $ortuUser->id)->firstOrFail();
        $posyandu = Posyandu::where('id', $orangTua->posyandu_id)->firstOrFail();
        $balita = Balita::where('orang_tua_id', $orangTua->id)->where('nama', 'Aqila Putri')->firstOrFail();

        // Bersihkan sisa data pengujian sebelumnya
        DaftarHadir::whereHas('jadwal', function ($q) {
            $q->where('kegiatan', 'like', '%[PBI-15 Dusk]%');
        })->delete();
        Rsvp::whereHas('jadwal', function ($q) {
            $q->where('kegiatan', 'like', '%[PBI-15 Dusk]%');
        })->delete();
        JadwalPosyandu::where('kegiatan', 'like', '%[PBI-15 Dusk]%')->delete();

        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal' => today()->toDateString(),
            'jam' => '09:00:00',
            'lokasi' => 'Balai Warga RW 01 Sukamaju',
            'kegiatan' => '[PBI-15 Dusk] Penimbangan & Pemberian Vitamin A',
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ]);

        // Buat RSVP hadir agar badge RSVP dari PBI-14 tampil di halaman presensi kader
        Rsvp::create([
            'jadwal_id' => $jadwal->id,
            'balita_id' => $balita->id,
            'orang_tua_id' => $orangTua->id,
            'status' => Rsvp::STATUS_HADIR,
            'catatan' => 'Siap hadir tepat waktu',
        ]);

        $this->browse(function (Browser $browser) use ($kaderUser, $ortuUser, $balita, $jadwal) {
            // =========================================================================
            // 1. (Read Index & Create Batch Presensi): Kader mencatat kehadiran balita
            // =========================================================================
            $browser->loginAs($kaderUser)
                ->visit('/kader/daftar-hadir')
                ->assertPathIs('/kader/daftar-hadir')
                ->assertSee('Kelola Daftar Hadir Kegiatan')
                ->assertSee('[PBI-15 Dusk] Penimbangan & Pemberian Vitamin A')
                ->visit('/kader/daftar-hadir/create?jadwal_id='.$jadwal->id)
                ->assertSee('Catat Daftar Hadir Kegiatan')
                ->assertSee($balita->nama)
                ->assertSee('RSVP: Hadir')
                ->click("#hadir-{$balita->id}")
                ->press('Simpan Daftar Hadir')
                ->waitForLocation("/kader/daftar-hadir/jadwal/{$jadwal->id}")
                ->assertSee('Berhasil mencatat daftar hadir untuk 1 balita.')
                ->assertSee($balita->nama)
                ->assertSee('Hadir');

            // =========================================================================
            // 2. (Prevent Duplicate): Balita yang sudah tercatat tidak dapat diinput ulang
            // =========================================================================
            $browser->visit('/kader/daftar-hadir/create?jadwal_id='.$jadwal->id)
                ->assertSee('Tercatat: Hadir')
                ->assertMissing("#hadir-{$balita->id}");

            // =========================================================================
            // 3. (Read Orang Tua): Orang tua melihat riwayat kehadiran anaknya
            // =========================================================================
            $browser->loginAs($ortuUser)
                ->visit('/orang-tua/daftar-hadir')
                ->assertPathIs('/orang-tua/daftar-hadir')
                ->assertSee('Riwayat Kehadiran Balita')
                ->assertSee($balita->nama)
                ->assertSee('[PBI-15 Dusk] Penimbangan & Pemberian Vitamin A')
                ->assertSee('Hadir');

            // =========================================================================
            // 4. (Update Kader): Kader mengubah status kehadiran menjadi Tidak Hadir
            // =========================================================================
            $browser->loginAs($kaderUser)
                ->visit("/kader/daftar-hadir/jadwal/{$jadwal->id}")
                ->clickLink('Ubah')
                ->assertSee('Ubah Status Kehadiran Balita')
                ->click('#status-tidak-hadir')
                ->press('Simpan Perubahan')
                ->waitForLocation("/kader/daftar-hadir/jadwal/{$jadwal->id}")
                ->assertSee('Status kehadiran balita berhasil diperbarui.')
                ->assertSee('Tidak Hadir');

            // =========================================================================
            // 5. (Delete Kader): Kader menghapus catatan hadir melalui modal <x-hapus>
            // =========================================================================
            $browser->press('Hapus')
                ->waitForText('Konfirmasi hapus')
                ->press('Ya, hapus')
                ->waitForLocation("/kader/daftar-hadir/jadwal/{$jadwal->id}")
                ->assertSee('Catatan daftar hadir balita berhasil dihapus.')
                ->assertSee('Belum ada catatan daftar hadir balita untuk jadwal ini.');
        });
    }
}
