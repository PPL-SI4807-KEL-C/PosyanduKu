<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data contoh artikel edukasi untuk PBI-19 (PSKC-19).
 * Data ini bersifat dummy, bukan artikel medis sesungguhnya.
 */
class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $adminId = DB::table('users')->where('role', 'admin')->value('id');

        if (! $adminId) {
            $this->command->warn('ArtikelSeeder: akun admin belum ada, lewati.');

            return;
        }

        $artikel = [
            [
                'judul'    => 'Pentingnya ASI Eksklusif untuk Tumbuh Kembang Bayi',
                'isi'      => "ASI eksklusif adalah pemberian ASI tanpa makanan atau minuman tambahan selama 6 bulan pertama kehidupan bayi.\n\nASI mengandung zat gizi yang lengkap dan antibodi alami yang melindungi bayi dari berbagai penyakit. Pemberian ASI eksklusif terbukti menurunkan risiko infeksi saluran napas, diare, dan alergi pada bayi.\n\nOrganisasi Kesehatan Dunia (WHO) merekomendasikan ASI eksklusif selama 6 bulan dan dilanjutkan bersama MPASI hingga anak berusia 2 tahun.",
                'kategori' => 'gizi',
                'status'   => 'terbit',
            ],
            [
                'judul'    => 'Panduan MPASI Pertama untuk Bayi 6 Bulan',
                'isi'      => "Makanan Pendamping ASI (MPASI) diberikan saat bayi berusia 6 bulan, ketika ASI saja tidak lagi mencukupi kebutuhan gizi bayi.\n\nCiri-ciri bayi siap MPASI:\n- Bisa duduk dengan kepala tegak tanpa bantuan\n- Tertarik melihat makanan\n- Refleks muntah berkurang\n\nMulai dengan tekstur halus seperti bubur saring, lalu tingkatkan bertahap. Hindari garam, gula, dan madu pada bayi di bawah 1 tahun.",
                'kategori' => 'mpasi',
                'status'   => 'terbit',
            ],
            [
                'judul'    => 'Cara Mencuci Tangan yang Benar untuk Anak',
                'isi'      => "Cuci tangan adalah cara paling sederhana dan efektif mencegah penyebaran kuman.\n\nLangkah mencuci tangan yang benar (6 langkah WHO):\n1. Basahi tangan dengan air mengalir\n2. Sabuni telapak tangan\n3. Gosok punggung tangan\n4. Gosok sela-sela jari\n5. Gosok ujung jari dan bawah kuku\n6. Bilas dan keringkan\n\nAjarkan anak cuci tangan sebelum makan, setelah buang air, dan setelah bermain.",
                'kategori' => 'kebersihan',
                'status'   => 'terbit',
            ],
            [
                'judul'    => 'Stimulasi Tumbuh Kembang Bayi 0–6 Bulan',
                'isi'      => "Stimulasi dini sangat penting untuk perkembangan otak dan kemampuan bayi.\n\nStimulasi yang dapat dilakukan:\n- Sering mengajak bicara dan tersenyum\n- Memperkenalkan berbagai warna dan suara\n- Skin-to-skin contact (kontak kulit)\n- Pijat bayi secara lembut\n\nLakukan stimulasi dalam suasana yang menyenangkan dan tanpa paksaan.",
                'kategori' => 'pengasuhan',
                'status'   => 'terbit',
            ],
            [
                'judul'    => 'Jadwal Imunisasi Lengkap Bayi 0–12 Bulan',
                'isi'      => "Imunisasi adalah cara terbaik melindungi anak dari penyakit berbahaya.\n\nJadwal imunisasi dasar lengkap:\n- Lahir: Hepatitis B-1, Polio-0\n- 2 bulan: BCG, DPT-1, Polio-1, Hib-1\n- 3 bulan: DPT-2, Polio-2, Hib-2\n- 4 bulan: DPT-3, Polio-3, Hib-3\n- 9 bulan: Campak\n\nPastikan anak mendapat imunisasi tepat waktu sesuai jadwal posyandu.",
                'kategori' => 'imunisasi',
                'status'   => 'terbit',
            ],
            [
                'judul'    => 'Mengenal Tanda-Tanda Stunting pada Anak',
                'isi'      => "Stunting adalah kondisi gagal tumbuh pada anak akibat kekurangan gizi kronis.\n\nDraft artikel ini sedang disusun oleh tim posyandu.",
                'kategori' => 'gizi',
                'status'   => 'draft',
            ],
        ];

        foreach ($artikel as $data) {
            DB::table('artikel')->insert([
                'penulis_id' => $adminId,
                'judul'      => $data['judul'],
                'isi'        => $data['isi'],
                'kategori'   => $data['kategori'],
                'status'     => $data['status'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
