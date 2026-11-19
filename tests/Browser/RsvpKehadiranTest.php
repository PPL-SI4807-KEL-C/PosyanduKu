<?php

namespace Tests\Browser;

use App\Models\Balita;
use App\Models\JadwalPosyandu;
use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\Rsvp;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Uji otomatis browser Laravel Dusk untuk PBI-14 (Kelola RSVP Kehadiran) / PSKC-14.
 *
 * Menguji seluruh kriteria penerimaan:
 * 1. Create & Read Orang Tua (Konfirmasi Hadir beserta catatan).
 * 2. Prevent Duplicate (Penolakan sistem terhadap duplikasi RSVP balita pada jadwal yang sama).
 * 3. Read Rekap Kader (Rekap jumlah balita hadir/tidak hadir dan daftar rinciannya).
 * 4. Update & Delete H-1 (Pengubahan status menjadi Tidak Hadir dan pembatalan melalui modal konfirmasi).
 * 5. Validasi Batas H-1 (Penguncian aksi Ubah dan Batalkan jika sudah hari H atau lewat).
 */
class RsvpKehadiranTest extends DuskTestCase
{
    /**
     * Uji alur lengkap end-to-end PBI-14:
     * - Create RSVP oleh Orang Tua
     * - Validasi penolakan duplikasi balita pada jadwal yang sama
     * - Kader melihat rekap & rincian kehadiran
     * - Orang Tua mengubah (Update) RSVP
     * - Orang Tua membatalkan (Delete) RSVP via dialog konfirmasi
     */
    public function test_alur_lengkap_crud_rekap_dan_cegah_duplikasi_rsvp(): void
    {
        $kaderUser = User::where('email', 'kader1@posyanduku.test')->firstOrFail();
        $ortuUser = User::where('email', 'ortu1@posyanduku.test')->firstOrFail();
        $orangTua = OrangTua::where('user_id', $ortuUser->id)->firstOrFail();
        $posyandu = Posyandu::where('id', $orangTua->posyandu_id)->firstOrFail();
        $balita = Balita::where('orang_tua_id', $orangTua->id)->where('nama', 'Aqila Putri')->firstOrFail();

        // Bersihkan sisa data pengujian sebelumnya
        Rsvp::whereHas('jadwal', function ($q) {
            $q->where('kegiatan', 'like', '%[PBI-14 Dusk]%');
        })->delete();
        JadwalPosyandu::where('kegiatan', 'like', '%[PBI-14 Dusk]%')->delete();

        // Buat jadwal posyandu mendatang (H+5)
        $jadwalMendatang = JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal' => now()->addDays(5)->toDateString(),
            'jam' => '08:30:00',
            'lokasi' => 'Balai Warga RW 01 Sukamaju',
            'kegiatan' => '[PBI-14 Dusk] Penimbangan Rutin dan Imunisasi Polio',
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ]);

        $this->browse(function (Browser $browser) use ($kaderUser, $ortuUser, $balita, $jadwalMendatang) {
            // =========================================================================
            // 1. (Create & Read): Orang Tua Membuka Halaman RSVP dan Konfirmasi Kehadiran
            // =========================================================================
            $browser->loginAs($ortuUser)
                ->visit('/orang-tua/rsvp')
                ->assertPathIs('/orang-tua/rsvp')
                ->assertSee('Jadwal & RSVP Kehadiran')
                ->assertSee('+ Konfirmasi Kehadiran (RSVP)')
                ->clickLink('+ Konfirmasi Kehadiran (RSVP)')
                ->assertPathIs('/orang-tua/rsvp/create')
                ->assertSee('Konfirmasi Kehadiran (RSVP)')
                ->select('jadwal_id', (string) $jadwalMendatang->id)
                ->select('balita_id', (string) $balita->id)
                ->radio('status', Rsvp::STATUS_HADIR)
                ->type('catatan', 'Hadir tepat waktu membawa buku KIA')
                ->press('Simpan Konfirmasi')
                ->assertPathIs('/orang-tua/rsvp')
                ->assertSee('berhasil disimpan')
                ->assertSee('Aqila Putri')
                ->assertSee('[PBI-14 Dusk] Penimbangan Rutin dan Imunisasi Polio')
                ->assertSee('Hadir')
                ->assertSee('Hadir tepat waktu membawa buku KIA');

            // =========================================================================
            // 2. (Prevent Duplicate): Sistem Menolak RSVP Kedua untuk Balita & Jadwal Sama
            // =========================================================================
            $browser->clickLink('+ Konfirmasi Kehadiran (RSVP)')
                ->assertPathIs('/orang-tua/rsvp/create')
                ->select('jadwal_id', (string) $jadwalMendatang->id)
                ->select('balita_id', (string) $balita->id)
                ->radio('status', Rsvp::STATUS_HADIR)
                ->type('catatan', 'Mencoba kirim ulang duplikat')
                ->press('Simpan Konfirmasi')
                ->assertPathIs('/orang-tua/rsvp/create')
                ->assertSee('RSVP kehadiran untuk anak ini pada jadwal tersebut sudah pernah dibuat.');

            // =========================================================================
            // 3. (Read Rekap Kader): Kader Melihat Rekap Jumlah dan Rincian Balita Hadir
            // =========================================================================
            $browser->loginAs($kaderUser)
                ->visit('/kader/rsvp')
                ->assertPathIs('/kader/rsvp')
                ->assertSee('Rekap RSVP Kehadiran')
                ->assertSee('[PBI-14 Dusk] Penimbangan Rutin dan Imunisasi Polio')
                ->assertSee('1 Balita') // Jumlah hadir
                ->visit("/kader/rsvp/{$jadwalMendatang->id}")
                ->assertPathIs("/kader/rsvp/{$jadwalMendatang->id}")
                ->assertSee('Rincian RSVP: [PBI-14 Dusk] Penimbangan Rutin dan Imunisasi Polio')
                ->assertSee('Daftar Balita Hadir')
                ->assertSee('Aqila Putri')
                ->assertSee('Hadir tepat waktu membawa buku KIA');

            // =========================================================================
            // 4. (Update): Orang Tua Mengubah Status RSVP Menjadi Tidak Hadir (Maksimal H-1)
            // =========================================================================
            $browser->loginAs($ortuUser)
                ->visit('/orang-tua/rsvp')
                ->assertSee('Aqila Putri')
                ->clickLink('Ubah')
                ->assertSee('Ubah Konfirmasi Kehadiran')
                ->assertSee('Aqila Putri')
                ->assertSee('[PBI-14 Dusk] Penimbangan Rutin dan Imunisasi Polio')
                ->radio('status', Rsvp::STATUS_TIDAK_HADIR)
                ->type('catatan', 'Maaf berhalangan hadir karena Aqila sedang demam tinggi')
                ->press('Simpan Perubahan')
                ->assertPathIs('/orang-tua/rsvp')
                ->assertSee('berhasil diperbarui')
                ->assertSee('Tidak Hadir')
                ->assertSee('Maaf berhalangan hadir karena Aqila sedang demam tinggi');

            // =========================================================================
            // 5. (Delete / Cancel): Orang Tua Membatalkan RSVP via Modal Konfirmasi
            // =========================================================================
            $browser->press('Batalkan')
                ->waitFor('dialog[open]')
                ->within('dialog[open]', function (Browser $modal) {
                    $modal->assertSee('Konfirmasi hapus')
                        ->press('Ya, hapus');
                })
                ->assertPathIs('/orang-tua/rsvp')
                ->assertSee('berhasil dibatalkan')
                ->assertDontSee('Maaf berhalangan hadir karena Aqila sedang demam tinggi');
        });
    }

    /**
     * Uji pembatasan batas waktu H-1:
     * - Pada hari H (H-0) atau setelahnya, tombol Ubah dan Batalkan terkunci.
     * - Akses langsung ke URL edit ditolak oleh controller.
     */
    public function test_pembatasan_batas_h_minus_1_pada_hari_h_dan_setelahnya(): void
    {
        $ortuUser = User::where('email', 'ortu1@posyanduku.test')->firstOrFail();
        $orangTua = OrangTua::where('user_id', $ortuUser->id)->firstOrFail();
        $posyandu = Posyandu::where('id', $orangTua->posyandu_id)->firstOrFail();
        $balita = Balita::where('orang_tua_id', $orangTua->id)->where('nama', 'Aqila Putri')->firstOrFail();

        // Bersihkan data pengujian hari H
        Rsvp::whereHas('jadwal', function ($q) {
            $q->where('kegiatan', 'like', '%[PBI-14 Dusk] Kegiatan Pelayanan Hari Ini%');
        })->delete();
        JadwalPosyandu::where('kegiatan', 'like', '%[PBI-14 Dusk] Kegiatan Pelayanan Hari Ini%')->delete();

        // Buat jadwal kegiatan posyandu H-0 (hari ini)
        $jadwalHariH = JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal' => today()->toDateString(),
            'jam' => '08:00:00',
            'lokasi' => 'Posyandu Terpadu Hari H',
            'kegiatan' => '[PBI-14 Dusk] Kegiatan Pelayanan Hari Ini',
            'status' => JadwalPosyandu::STATUS_DIJADWALKAN,
        ]);

        $rsvpHariH = Rsvp::create([
            'jadwal_id' => $jadwalHariH->id,
            'balita_id' => $balita->id,
            'orang_tua_id' => $orangTua->id,
            'status' => Rsvp::STATUS_HADIR,
            'catatan' => 'Konfirmasi tepat waktu hari H',
        ]);

        $this->browse(function (Browser $browser) use ($ortuUser, $rsvpHariH) {
            // Pada daftar RSVP orang tua, baris kegiatan hari H menampilkan keterangan terkunci
            $browser->loginAs($ortuUser)
                ->visit('/orang-tua/rsvp')
                ->assertPathIs('/orang-tua/rsvp')
                ->assertSee('[PBI-14 Dusk] Kegiatan Pelayanan Hari Ini')
                ->assertSee('Terkunci (H-1 telah lewat)');

            // Akses URL edit langsung ditolak oleh controller dan dialihkan kembali
            $browser->visit("/orang-tua/rsvp/{$rsvpHariH->id}/edit")
                ->assertPathIs('/orang-tua/rsvp')
                ->assertSee('hanya dapat diubah paling lambat H-1');
        });
    }
}
