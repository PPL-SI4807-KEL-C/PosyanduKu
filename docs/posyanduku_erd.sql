-- =====================================================================
-- PosyanduKu - Skema Basis Data (MySQL 8)
-- Disesuaikan dengan 21 PBI versi revisi (Jira PSKC-1 s.d. PSKC-21)
-- Impor ke MySQL Workbench: File > Import > Reverse Engineer MySQL Create Script
-- =====================================================================

CREATE DATABASE IF NOT EXISTS posyanduku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE posyanduku;

-- ---------------------------------------------------------------------
-- Pengguna dan master wilayah
-- ---------------------------------------------------------------------

-- Akun semua role (autentikasi: non-PBI)
CREATE TABLE users (
  id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,      -- 'name' agar kompatibel dengan auth Laravel
  email         VARCHAR(100) NOT NULL UNIQUE,
  password      VARCHAR(255) NOT NULL,
  role          ENUM('admin','kader','orang_tua') NOT NULL,
  aktif         BOOLEAN NOT NULL DEFAULT TRUE,
  created_at    TIMESTAMP NULL,
  updated_at    TIMESTAMP NULL
) ENGINE=InnoDB;

-- PBI-01 Kelola data posyandu
CREATE TABLE posyandu (
  id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama          VARCHAR(100) NOT NULL,
  alamat        TEXT NOT NULL,
  wilayah       VARCHAR(100) NOT NULL,
  status        ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  created_at    TIMESTAMP NULL,
  updated_at    TIMESTAMP NULL,
  UNIQUE KEY uq_posyandu_nama_wilayah (nama, wilayah)
) ENGINE=InnoDB;

-- PBI-02 Kelola akun kader
CREATE TABLE kader (
  id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id       BIGINT UNSIGNED NOT NULL UNIQUE,
  posyandu_id   BIGINT UNSIGNED NOT NULL,
  telepon       VARCHAR(20) NOT NULL,
  created_at    TIMESTAMP NULL,
  updated_at    TIMESTAMP NULL,
  CONSTRAINT fk_kader_user     FOREIGN KEY (user_id)     REFERENCES users(id),
  CONSTRAINT fk_kader_posyandu FOREIGN KEY (posyandu_id) REFERENCES posyandu(id)
) ENGINE=InnoDB;

-- PBI-03 Kelola inventaris alat posyandu
CREATE TABLE inventaris_alat (
  id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  posyandu_id       BIGINT UNSIGNED NOT NULL,
  nama              VARCHAR(100) NOT NULL,
  jenis             VARCHAR(50) NOT NULL,
  jumlah            INT UNSIGNED NOT NULL DEFAULT 1,
  kondisi           ENUM('baik','rusak') NOT NULL DEFAULT 'baik',
  tanggal_kalibrasi DATE NULL,
  created_at        TIMESTAMP NULL,
  updated_at        TIMESTAMP NULL,
  CONSTRAINT fk_inventaris_posyandu FOREIGN KEY (posyandu_id) REFERENCES posyandu(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Orang tua dan balita
-- ---------------------------------------------------------------------

-- PBI-04 Kelola dan verifikasi data orang tua/wali (akun dibuat lewat Register)
CREATE TABLE orang_tua (
  id                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id            BIGINT UNSIGNED NOT NULL UNIQUE,
  posyandu_id        BIGINT UNSIGNED NOT NULL,
  alamat             TEXT NULL,
  telepon            VARCHAR(20) NULL,
  status_verifikasi  ENUM('menunggu','terverifikasi','ditolak') NOT NULL DEFAULT 'menunggu',
  alasan_penolakan   VARCHAR(255) NULL,
  diverifikasi_oleh  BIGINT UNSIGNED NULL,
  created_at         TIMESTAMP NULL,
  updated_at         TIMESTAMP NULL,
  CONSTRAINT fk_orang_tua_user      FOREIGN KEY (user_id)           REFERENCES users(id),
  CONSTRAINT fk_orang_tua_posyandu  FOREIGN KEY (posyandu_id)       REFERENCES posyandu(id),
  CONSTRAINT fk_orang_tua_verifikator FOREIGN KEY (diverifikasi_oleh) REFERENCES users(id)
) ENGINE=InnoDB;

-- PBI-05 Kelola data balita
CREATE TABLE balita (
  id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  orang_tua_id  BIGINT UNSIGNED NOT NULL,
  posyandu_id   BIGINT UNSIGNED NOT NULL,
  nama          VARCHAR(100) NOT NULL,
  tgl_lahir     DATE NOT NULL,
  jenis_kelamin ENUM('L','P') NOT NULL,
  status        ENUM('aktif','arsip') NOT NULL DEFAULT 'aktif',
  alasan_arsip  VARCHAR(255) NULL,
  created_at    TIMESTAMP NULL,
  updated_at    TIMESTAMP NULL,
  deleted_at    TIMESTAMP NULL,         -- soft delete
  CONSTRAINT fk_balita_orang_tua FOREIGN KEY (orang_tua_id) REFERENCES orang_tua(id),
  CONSTRAINT fk_balita_posyandu  FOREIGN KEY (posyandu_id)  REFERENCES posyandu(id)
) ENGINE=InnoDB;

-- PBI-06 Kelola data kelahiran balita (1-1 dengan balita)
CREATE TABLE data_kelahiran (
  id                    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  balita_id             BIGINT UNSIGNED NOT NULL UNIQUE,
  berat_lahir_gram      SMALLINT UNSIGNED NOT NULL,
  panjang_lahir_cm      DECIMAL(4,1) NOT NULL,
  usia_kehamilan_minggu TINYINT UNSIGNED NOT NULL,
  tempat_lahir          VARCHAR(100) NULL,
  created_at            TIMESTAMP NULL,
  updated_at            TIMESTAMP NULL,
  CONSTRAINT fk_kelahiran_balita FOREIGN KEY (balita_id) REFERENCES balita(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Pertumbuhan dan rujukan
-- ---------------------------------------------------------------------

-- PBI-07 Kelola standar antropometri (acuan Permenkes No. 2 Tahun 2020)
CREATE TABLE standar_antropometri (
  id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  indeks        ENUM('BB/U','TB/U','BB/TB') NOT NULL,
  jenis_kelamin ENUM('L','P') NOT NULL,
  umur_bulan    TINYINT UNSIGNED NULL,      -- dipakai indeks BB/U dan TB/U
  tinggi_cm     DECIMAL(4,1) NULL,          -- dipakai indeks BB/TB
  sd_min3       DECIMAL(5,2) NOT NULL,
  sd_min2       DECIMAL(5,2) NOT NULL,
  sd_min1       DECIMAL(5,2) NOT NULL,
  median        DECIMAL(5,2) NOT NULL,
  sd_plus1      DECIMAL(5,2) NOT NULL,
  sd_plus2      DECIMAL(5,2) NOT NULL,
  sd_plus3      DECIMAL(5,2) NOT NULL,
  created_at    TIMESTAMP NULL,
  updated_at    TIMESTAMP NULL,
  UNIQUE KEY uq_standar (indeks, jenis_kelamin, umur_bulan, tinggi_cm)
) ENGINE=InnoDB;

-- PBI-08 Kelola pemeriksaan bulanan + status gizi otomatis
CREATE TABLE pemeriksaan (
  id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  balita_id         BIGINT UNSIGNED NOT NULL,
  kader_id          BIGINT UNSIGNED NOT NULL,
  tanggal           DATE NOT NULL,
  umur_bulan        TINYINT UNSIGNED NOT NULL,
  berat             DECIMAL(5,2) NOT NULL,
  tinggi            DECIMAL(5,2) NOT NULL,
  lingkar_kepala    DECIMAL(5,2) NULL,
  z_bbu             DECIMAL(4,2) NULL,
  z_tbu             DECIMAL(4,2) NULL,
  z_bbtb            DECIMAL(4,2) NULL,
  status_gizi       VARCHAR(50) NULL,
  berisiko_stunting BOOLEAN NOT NULL DEFAULT FALSE,
  alasan_koreksi    VARCHAR(255) NULL,
  alasan_hapus      VARCHAR(255) NULL,
  created_at        TIMESTAMP NULL,
  updated_at        TIMESTAMP NULL,
  deleted_at        TIMESTAMP NULL,         -- soft delete
  CONSTRAINT fk_pemeriksaan_balita FOREIGN KEY (balita_id) REFERENCES balita(id),
  CONSTRAINT fk_pemeriksaan_kader  FOREIGN KEY (kader_id)  REFERENCES kader(id)
) ENGINE=InnoDB;

-- PBI-09 Kelola rujukan balita berisiko
CREATE TABLE rujukan (
  id                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  balita_id          BIGINT UNSIGNED NOT NULL,
  pemeriksaan_id     BIGINT UNSIGNED NOT NULL,
  kader_id           BIGINT UNSIGNED NOT NULL,
  alasan             TEXT NOT NULL,
  status             ENUM('menunggu','diterima','ditolak','dibatalkan') NOT NULL DEFAULT 'menunggu',
  tanggal_penanganan DATE NULL,
  catatan_bidan      TEXT NULL,
  ditanggapi_oleh    BIGINT UNSIGNED NULL,
  created_at         TIMESTAMP NULL,
  updated_at         TIMESTAMP NULL,
  CONSTRAINT fk_rujukan_balita      FOREIGN KEY (balita_id)       REFERENCES balita(id),
  CONSTRAINT fk_rujukan_pemeriksaan FOREIGN KEY (pemeriksaan_id)  REFERENCES pemeriksaan(id),
  CONSTRAINT fk_rujukan_kader       FOREIGN KEY (kader_id)        REFERENCES kader(id),
  CONSTRAINT fk_rujukan_bidan       FOREIGN KEY (ditanggapi_oleh) REFERENCES users(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Imunisasi dan suplementasi
-- ---------------------------------------------------------------------

-- PBI-10 Kelola master jenis vaksin (satu baris per dosis)
CREATE TABLE jenis_vaksin (
  id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama                 VARCHAR(100) NOT NULL,
  dosis_ke             TINYINT UNSIGNED NOT NULL DEFAULT 1,
  usia_pemberian_bulan TINYINT UNSIGNED NOT NULL,
  aktif                BOOLEAN NOT NULL DEFAULT TRUE,
  created_at           TIMESTAMP NULL,
  updated_at           TIMESTAMP NULL,
  UNIQUE KEY uq_vaksin_dosis (nama, dosis_ke)
) ENGINE=InnoDB;

-- PBI-11 Kelola catatan imunisasi (jadwal berikutnya dihitung dari jenis_vaksin)
CREATE TABLE imunisasi (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  balita_id       BIGINT UNSIGNED NOT NULL,
  jenis_vaksin_id BIGINT UNSIGNED NOT NULL,
  kader_id        BIGINT UNSIGNED NOT NULL,
  tanggal         DATE NOT NULL,
  created_at      TIMESTAMP NULL,
  updated_at      TIMESTAMP NULL,
  UNIQUE KEY uq_imunisasi (balita_id, jenis_vaksin_id),
  CONSTRAINT fk_imunisasi_balita FOREIGN KEY (balita_id)       REFERENCES balita(id),
  CONSTRAINT fk_imunisasi_vaksin FOREIGN KEY (jenis_vaksin_id) REFERENCES jenis_vaksin(id),
  CONSTRAINT fk_imunisasi_kader  FOREIGN KEY (kader_id)        REFERENCES kader(id)
) ENGINE=InnoDB;

-- PBI-12 Kelola vitamin A dan obat cacing
CREATE TABLE suplementasi (
  id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  balita_id   BIGINT UNSIGNED NOT NULL,
  kader_id    BIGINT UNSIGNED NOT NULL,
  jenis       ENUM('vitamin_a_biru','vitamin_a_merah','obat_cacing') NOT NULL,
  tanggal     DATE NOT NULL,
  dosis       VARCHAR(50) NOT NULL,
  created_at  TIMESTAMP NULL,
  updated_at  TIMESTAMP NULL,
  CONSTRAINT fk_suplementasi_balita FOREIGN KEY (balita_id) REFERENCES balita(id),
  CONSTRAINT fk_suplementasi_kader  FOREIGN KEY (kader_id)  REFERENCES kader(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Jadwal dan kehadiran
-- ---------------------------------------------------------------------

-- PBI-13 Kelola jadwal kegiatan posyandu
CREATE TABLE jadwal_posyandu (
  id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  posyandu_id BIGINT UNSIGNED NOT NULL,
  tanggal     DATE NOT NULL,
  jam         TIME NOT NULL,
  lokasi      VARCHAR(255) NOT NULL,
  kegiatan    TEXT NOT NULL,
  status      ENUM('dijadwalkan','dibatalkan') NOT NULL DEFAULT 'dijadwalkan',
  created_at  TIMESTAMP NULL,
  updated_at  TIMESTAMP NULL,
  CONSTRAINT fk_jadwal_posyandu FOREIGN KEY (posyandu_id) REFERENCES posyandu(id)
) ENGINE=InnoDB;

-- PBI-14 Kelola RSVP kehadiran (orang tua)
CREATE TABLE rsvp (
  id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  jadwal_id    BIGINT UNSIGNED NOT NULL,
  balita_id    BIGINT UNSIGNED NOT NULL,
  orang_tua_id BIGINT UNSIGNED NOT NULL,
  status       ENUM('hadir','tidak_hadir') NOT NULL,
  catatan      VARCHAR(255) NULL,
  created_at   TIMESTAMP NULL,
  updated_at   TIMESTAMP NULL,
  UNIQUE KEY uq_rsvp (jadwal_id, balita_id),
  CONSTRAINT fk_rsvp_jadwal    FOREIGN KEY (jadwal_id)    REFERENCES jadwal_posyandu(id),
  CONSTRAINT fk_rsvp_balita    FOREIGN KEY (balita_id)    REFERENCES balita(id),
  CONSTRAINT fk_rsvp_orang_tua FOREIGN KEY (orang_tua_id) REFERENCES orang_tua(id)
) ENGINE=InnoDB;

-- PBI-15 Kelola daftar hadir kegiatan (kader)
CREATE TABLE daftar_hadir (
  id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  jadwal_id   BIGINT UNSIGNED NOT NULL,
  balita_id   BIGINT UNSIGNED NOT NULL,
  kader_id    BIGINT UNSIGNED NOT NULL,
  hadir       BOOLEAN NOT NULL,
  created_at  TIMESTAMP NULL,
  updated_at  TIMESTAMP NULL,
  UNIQUE KEY uq_daftar_hadir (jadwal_id, balita_id),
  CONSTRAINT fk_hadir_jadwal FOREIGN KEY (jadwal_id) REFERENCES jadwal_posyandu(id),
  CONSTRAINT fk_hadir_balita FOREIGN KEY (balita_id) REFERENCES balita(id),
  CONSTRAINT fk_hadir_kader  FOREIGN KEY (kader_id)  REFERENCES kader(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Pelaporan, kunjungan rumah, dan konsultasi
-- ---------------------------------------------------------------------

-- PBI-16 Kelola laporan SKDN bulanan
CREATE TABLE laporan_skdn (
  id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  posyandu_id       BIGINT UNSIGNED NOT NULL,
  kader_id          BIGINT UNSIGNED NOT NULL,
  bulan             TINYINT UNSIGNED NOT NULL,
  tahun             SMALLINT UNSIGNED NOT NULL,
  s                 INT UNSIGNED NOT NULL,   -- jumlah balita sasaran
  k                 INT UNSIGNED NOT NULL,   -- balita yang memiliki KMS/buku KIA
  d                 INT UNSIGNED NOT NULL,   -- balita yang datang ditimbang
  n                 INT UNSIGNED NOT NULL,   -- balita yang berat badannya naik
  status            ENUM('draft','dikirim','diverifikasi','dikembalikan') NOT NULL DEFAULT 'draft',
  catatan_admin     TEXT NULL,
  diverifikasi_oleh BIGINT UNSIGNED NULL,
  created_at        TIMESTAMP NULL,
  updated_at        TIMESTAMP NULL,
  UNIQUE KEY uq_skdn_periode (posyandu_id, bulan, tahun),
  CONSTRAINT chk_skdn_bulan CHECK (bulan BETWEEN 1 AND 12),
  CONSTRAINT chk_skdn_nilai CHECK (k <= s AND d <= s AND n <= d),
  CONSTRAINT fk_skdn_posyandu FOREIGN KEY (posyandu_id)       REFERENCES posyandu(id),
  CONSTRAINT fk_skdn_kader    FOREIGN KEY (kader_id)          REFERENCES kader(id),
  CONSTRAINT fk_skdn_admin    FOREIGN KEY (diverifikasi_oleh) REFERENCES users(id)
) ENGINE=InnoDB;

-- PBI-17 Kelola kunjungan rumah (penanganan medis tetap lewat rujukan)
CREATE TABLE kunjungan_rumah (
  id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  balita_id   BIGINT UNSIGNED NOT NULL,
  kader_id    BIGINT UNSIGNED NOT NULL,
  tanggal     DATE NOT NULL,
  tujuan      ENUM('tidak_hadir','edukasi') NOT NULL,
  hasil       TEXT NOT NULL,
  created_at  TIMESTAMP NULL,
  updated_at  TIMESTAMP NULL,
  CONSTRAINT fk_kunjungan_balita FOREIGN KEY (balita_id) REFERENCES balita(id),
  CONSTRAINT fk_kunjungan_kader  FOREIGN KEY (kader_id)  REFERENCES kader(id)
) ENGINE=InnoDB;

-- PBI-18 Kelola konsultasi tanya bidan
CREATE TABLE konsultasi (
  id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  orang_tua_id  BIGINT UNSIGNED NOT NULL,
  balita_id     BIGINT UNSIGNED NULL,
  judul         VARCHAR(150) NOT NULL,
  pertanyaan    TEXT NOT NULL,
  jawaban       TEXT NULL,
  status        ENUM('menunggu','dijawab','ditutup') NOT NULL DEFAULT 'menunggu',
  dijawab_oleh  BIGINT UNSIGNED NULL,
  created_at    TIMESTAMP NULL,
  updated_at    TIMESTAMP NULL,
  CONSTRAINT fk_konsultasi_orang_tua FOREIGN KEY (orang_tua_id) REFERENCES orang_tua(id),
  CONSTRAINT fk_konsultasi_balita    FOREIGN KEY (balita_id)    REFERENCES balita(id),
  CONSTRAINT fk_konsultasi_bidan     FOREIGN KEY (dijawab_oleh) REFERENCES users(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Edukasi
-- ---------------------------------------------------------------------

-- PBI-19 Kelola artikel edukasi
CREATE TABLE artikel (
  id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  penulis_id  BIGINT UNSIGNED NOT NULL,
  judul       VARCHAR(255) NOT NULL,
  isi         TEXT NOT NULL,
  kategori    ENUM('gizi','mpasi','kebersihan','pengasuhan','imunisasi') NOT NULL,
  status      ENUM('draft','terbit','arsip') NOT NULL DEFAULT 'draft',
  created_at  TIMESTAMP NULL,
  updated_at  TIMESTAMP NULL,
  CONSTRAINT fk_artikel_penulis FOREIGN KEY (penulis_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- PBI-20 Kelola skrining perkembangan anak (KPSP)
CREATE TABLE skrining_kpsp (
  id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  balita_id            BIGINT UNSIGNED NOT NULL,
  kader_id             BIGINT UNSIGNED NOT NULL,
  tanggal              DATE NOT NULL,
  kelompok_usia_bulan  TINYINT UNSIGNED NOT NULL,   -- 3, 6, 9, ... 72 bulan
  jumlah_ya            TINYINT UNSIGNED NOT NULL,   -- 0-10 jawaban "ya"
  hasil                ENUM('sesuai','meragukan','penyimpangan') NOT NULL,  -- 9-10 / 7-8 / <=6
  catatan              VARCHAR(255) NULL,
  created_at           TIMESTAMP NULL,
  updated_at           TIMESTAMP NULL,
  CONSTRAINT chk_kpsp_jumlah_ya CHECK (jumlah_ya BETWEEN 0 AND 10),
  CONSTRAINT fk_kpsp_balita FOREIGN KEY (balita_id) REFERENCES balita(id),
  CONSTRAINT fk_kpsp_kader  FOREIGN KEY (kader_id)  REFERENCES kader(id)
) ENGINE=InnoDB;

-- PBI-21 Kelola pendataan PHBS rumah tangga (satu keluarga per periode)
CREATE TABLE pendataan_phbs (
  id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  orang_tua_id      BIGINT UNSIGNED NOT NULL,
  kader_id          BIGINT UNSIGNED NOT NULL,
  bulan             TINYINT UNSIGNED NOT NULL,
  tahun             SMALLINT UNSIGNED NOT NULL,
  persalinan_nakes  BOOLEAN NOT NULL DEFAULT FALSE,
  asi_eksklusif     BOOLEAN NOT NULL DEFAULT FALSE,
  timbang_balita    BOOLEAN NOT NULL DEFAULT FALSE,
  air_bersih        BOOLEAN NOT NULL DEFAULT FALSE,
  cuci_tangan       BOOLEAN NOT NULL DEFAULT FALSE,
  jamban_sehat      BOOLEAN NOT NULL DEFAULT FALSE,
  berantas_jentik   BOOLEAN NOT NULL DEFAULT FALSE,
  makan_sayur_buah  BOOLEAN NOT NULL DEFAULT FALSE,
  aktivitas_fisik   BOOLEAN NOT NULL DEFAULT FALSE,
  tidak_merokok     BOOLEAN NOT NULL DEFAULT FALSE,
  jumlah_terpenuhi  TINYINT UNSIGNED NOT NULL DEFAULT 0,
  created_at        TIMESTAMP NULL,
  updated_at        TIMESTAMP NULL,
  UNIQUE KEY uq_phbs_periode (orang_tua_id, bulan, tahun),
  CONSTRAINT fk_phbs_orang_tua FOREIGN KEY (orang_tua_id) REFERENCES orang_tua(id),
  CONSTRAINT fk_phbs_kader     FOREIGN KEY (kader_id)     REFERENCES kader(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Non-PBI
-- ---------------------------------------------------------------------

-- Notifikasi dalam aplikasi (wajib, tidak dihitung PBI)
CREATE TABLE notifikasi (
  id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id      BIGINT UNSIGNED NOT NULL,
  judul        VARCHAR(150) NOT NULL,
  isi          TEXT NOT NULL,
  dibaca_pada  TIMESTAMP NULL,
  created_at   TIMESTAMP NULL,
  updated_at   TIMESTAMP NULL,
  CONSTRAINT fk_notifikasi_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
