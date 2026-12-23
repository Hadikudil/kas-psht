-- =====================================================================
-- SISTEM UANG KAS PSHT RAYON KEMUNING — RANTING CISOKA — CABANG KAB. TANGERANG
-- Database MySQL / MariaDB (cocok untuk XAMPP dan hosting cPanel)
--
-- Cara pakai:
--   phpMyAdmin -> buat database baru (misal: kas_psht) -> pilih database itu
--   -> tab Import -> pilih file ini -> Kirim/Go.
-- Sudah pernah import versi lama? Import ulang file ini saja: aman,
-- data lama tidak hilang (hanya menambah tabel yang belum ada).
-- Akun admin TIDAK dibuat di sini. Saat aplikasi pertama kali dibuka,
-- halaman "Masuk Admin" akan meminta Anda membuat akun admin pertama.
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS admin (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(50)  NOT NULL,
  nama          VARCHAR(100) NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admin_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pengaturan (
  id                    TINYINT UNSIGNED NOT NULL DEFAULT 1,
  nama_organisasi       VARCHAR(100) NOT NULL DEFAULT 'Persaudaraan Setia Hati Terate',
  cabang                VARCHAR(60)  NULL,
  ranting               VARCHAR(60)  NULL,
  rayon                 VARCHAR(60)  NULL,
  nominal_iuran_default BIGINT UNSIGNED NOT NULL DEFAULT 0,
  nama_bendahara        VARCHAR(100) NULL,
  updated_at            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS kategori (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama       VARCHAR(60)  NOT NULL,
  jenis      ENUM('pemasukan','pengeluaran') NOT NULL,
  sistem     TINYINT(1)   NOT NULL DEFAULT 0,   -- 1 = dipakai otomatis menu Iuran, tidak bisa dihapus
  created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_kategori (nama, jenis)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS anggota (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nia            VARCHAR(40)  NOT NULL,
  nama           VARCHAR(100) NOT NULL,
  tingkatan      VARCHAR(40)  NULL,
  no_hp          VARCHAR(20)  NULL,
  status         ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  tanggal_gabung DATE NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_anggota_nia (nia)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS transaksi (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  tanggal     DATE NOT NULL,
  jenis       ENUM('pemasukan','pengeluaran') NOT NULL,
  kategori_id INT UNSIGNED NOT NULL,
  nominal     BIGINT UNSIGNED NOT NULL,
  keterangan  VARCHAR(200) NULL,
  anggota_id  INT UNSIGNED NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_transaksi_tanggal (tanggal),
  CONSTRAINT fk_transaksi_kategori FOREIGN KEY (kategori_id) REFERENCES kategori (id) ON DELETE RESTRICT,
  CONSTRAINT fk_transaksi_anggota  FOREIGN KEY (anggota_id)  REFERENCES anggota (id)  ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS iuran (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  anggota_id    INT UNSIGNED NOT NULL,
  periode       DATE NOT NULL,                  -- selalu tanggal 1 tiap bulan
  nominal       BIGINT UNSIGNED NOT NULL,
  tanggal_bayar DATE NOT NULL,
  transaksi_id  INT UNSIGNED NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_iuran (anggota_id, periode),
  KEY idx_iuran_periode (periode),
  CONSTRAINT fk_iuran_anggota   FOREIGN KEY (anggota_id)   REFERENCES anggota (id)   ON DELETE RESTRICT,
  CONSTRAINT fk_iuran_transaksi FOREIGN KEY (transaksi_id) REFERENCES transaksi (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pengaturan_bayar (
  id        TINYINT UNSIGNED NOT NULL DEFAULT 1,
  aktif     TINYINT(1)   NOT NULL DEFAULT 1,           -- 1 = tombol "Bayar Iuran" tampil untuk anggota
  qris_file VARCHAR(255) NOT NULL DEFAULT 'assets/qris.jpg',
  info      VARCHAR(255) NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pembayaran (                -- konfirmasi bayar iuran dari anggota (menunggu verifikasi admin)
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  anggota_id        INT UNSIGNED NOT NULL,
  periode           VARCHAR(300) NOT NULL,             -- daftar bulan dipisah koma, cth: 2026-11-01,2026-12-01
  jumlah_bulan      TINYINT UNSIGNED NOT NULL,
  nominal_per_bulan BIGINT UNSIGNED NOT NULL,
  total             BIGINT UNSIGNED NOT NULL,
  metode            VARCHAR(20)  NOT NULL DEFAULT 'QRIS',
  tanggal_transfer  DATE NOT NULL,
  catatan           VARCHAR(200) NULL,
  bukti_file        VARCHAR(255) NOT NULL,
  status            ENUM('menunggu','diterima','ditolak') NOT NULL DEFAULT 'menunggu',
  alasan_tolak      VARCHAR(200) NULL,
  ip                VARCHAR(45)  NULL,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  diproses_at       DATETIME NULL,
  PRIMARY KEY (id),
  KEY idx_pembayaran_status (status, created_at),
  KEY idx_pembayaran_ip (ip, created_at),
  CONSTRAINT fk_pembayaran_anggota FOREIGN KEY (anggota_id) REFERENCES anggota (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- Data awal (konfigurasi, bisa diubah dari menu Pengaturan)
INSERT IGNORE INTO pengaturan (id, nama_organisasi, cabang, ranting, rayon, nominal_iuran_default, nama_bendahara)
VALUES (1, 'Persaudaraan Setia Hati Terate', 'Kabupaten Tangerang', 'Cisoka', 'Kemuning', 10000, NULL);

INSERT IGNORE INTO kategori (nama, jenis, sistem) VALUES
  ('Iuran Bulanan',        'pemasukan',   1),
  ('Sumbangan / Donasi',   'pemasukan',   0),
  ('Pemasukan Lain',       'pemasukan',   0),
  ('Konsumsi Latihan',     'pengeluaran', 0),
  ('Perlengkapan Latihan', 'pengeluaran', 0),
  ('Kegiatan & Acara',     'pengeluaran', 0),
  ('Pengeluaran Lain',     'pengeluaran', 0);

INSERT IGNORE INTO pengaturan_bayar (id, aktif, qris_file, info)
VALUES (1, 1, 'assets/qris.jpg', 'Pastikan nama penerima di aplikasi: PENCAK SILAT - ART');
