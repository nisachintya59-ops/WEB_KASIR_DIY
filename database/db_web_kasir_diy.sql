-- WEB KASIR MR.DIY - Skema database MySQL
-- Pilih salah satu cara instalasi: jalankan migrate + seeder, ATAU impor file SQL ini.
-- Jika mengimpor file ini, database beserta data master dan akun uji dibuat sekaligus.

CREATE DATABASE IF NOT EXISTS db_web_kasir_diy
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_web_kasir_diy;

CREATE TABLE IF NOT EXISTS pengguna (
  id_pengguna BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  nama_pengguna VARCHAR(100) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'kasir',
  status TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (id_pengguna),
  UNIQUE KEY uq_pengguna_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS toko (
  id_toko VARCHAR(20) NOT NULL,
  nama_toko VARCHAR(100) NOT NULL,
  alamat_toko TEXT NOT NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (id_toko)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS kasir (
  id_kasir VARCHAR(30) NOT NULL,
  nama_kasir VARCHAR(100) NOT NULL,
  id_pengguna BIGINT UNSIGNED NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (id_kasir),
  UNIQUE KEY uq_kasir_pengguna (id_pengguna),
  CONSTRAINT fk_kasir_pengguna FOREIGN KEY (id_pengguna)
    REFERENCES pengguna (id_pengguna) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS kategori (
  id_kategori VARCHAR(10) NOT NULL,
  nama_kategori VARCHAR(100) NOT NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (id_kategori),
  UNIQUE KEY uq_kategori_nama (nama_kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS barang (
  kode_barang VARCHAR(30) NOT NULL,
  nama_barang VARCHAR(150) NOT NULL,
  id_kategori VARCHAR(10) NOT NULL,
  harga DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (kode_barang),
  KEY idx_barang_kategori (id_kategori),
  CONSTRAINT fk_barang_kategori FOREIGN KEY (id_kategori)
    REFERENCES kategori (id_kategori) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS transaksi (
  id_transaksi VARCHAR(30) NOT NULL,
  tanggal DATETIME NOT NULL,
  id_toko VARCHAR(20) NOT NULL,
  id_kasir VARCHAR(30) NOT NULL,
  total_item INT UNSIGNED NOT NULL DEFAULT 0,
  total_belanja DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
  pembayaran VARCHAR(30) NOT NULL,
  cash DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
  kembalian DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (id_transaksi),
  KEY idx_transaksi_tanggal (tanggal),
  KEY idx_transaksi_toko (id_toko),
  KEY idx_transaksi_kasir (id_kasir),
  CONSTRAINT fk_transaksi_toko FOREIGN KEY (id_toko)
    REFERENCES toko (id_toko) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_transaksi_kasir FOREIGN KEY (id_kasir)
    REFERENCES kasir (id_kasir) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS detail_transaksi (
  id_detail BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_transaksi VARCHAR(30) NOT NULL,
  kode_barang VARCHAR(30) NOT NULL,
  qty INT UNSIGNED NOT NULL DEFAULT 1,
  harga_satuan DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
  subtotal DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (id_detail),
  UNIQUE KEY uq_detail_transaksi_barang (id_transaksi, kode_barang),
  KEY idx_detail_barang (kode_barang),
  CONSTRAINT fk_detail_transaksi FOREIGN KEY (id_transaksi)
    REFERENCES transaksi (id_transaksi) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detail_barang FOREIGN KEY (kode_barang)
    REFERENCES barang (kode_barang) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data awal dari sheet 3NF.
INSERT IGNORE INTO toko (id_toko, nama_toko, alamat_toko, created_at, updated_at)
VALUES ('TOKO001', 'MR.DIY', 'Jalan Kelapa Dua, Entrop, Jayapura', NOW(), NOW());

INSERT IGNORE INTO kategori (id_kategori, nama_kategori, created_at, updated_at) VALUES
('K001', 'aksesoris', NOW(), NOW()),
('K002', 'alat rumah tangga', NOW(), NOW()),
('K003', 'perabotan', NOW(), NOW());

INSERT IGNORE INTO barang (kode_barang, nama_barang, id_kategori, harga, created_at, updated_at) VALUES
('9058120', 'jay clip ( transparent)', 'K001', 12000, NOW(), NOW()),
('9058297', 'hair band BLK', 'K001', 9000, NOW(), NOW()),
('9058001', 'dispenser sabun', 'K002', 25000, NOW(), NOW()),
('9058770', 'gantungan baju', 'K003', 10000, NOW(), NOW()),
('9058210', 'kotak penyimpanan plastIk', 'K003', 30000, NOW(), NOW());

-- Akun uji untuk tahap pengembangan login. Ganti setelah dipakai.
INSERT IGNORE INTO pengguna (username, password_hash, nama_pengguna, role, status, created_at, updated_at)
VALUES ('admin', '$2y$12$.6M3KfJkq.VuSFzAZkKQj.0JKZ9qGkxWeS60u7rsby0taOaeoLFsW', 'Administrator MR.DIY', 'admin', 1, NOW(), NOW());
INSERT IGNORE INTO pengguna (username, password_hash, nama_pengguna, role, status, created_at, updated_at)
VALUES ('indah', '$2y$12$2Hh/F1ZQHo69otfjGMcVgOxglDlpldTrMNjGbOF8wuGyxJ649GChC', 'indah nurhayati', 'kasir', 1, NOW(), NOW());

SET @user_kasir_indah = (SELECT id_pengguna FROM pengguna WHERE username = 'indah' LIMIT 1);
INSERT IGNORE INTO kasir (id_kasir, nama_kasir, id_pengguna, created_at, updated_at)
VALUES ('XROP-INDAH', 'indah nurhayati', @user_kasir_indah, NOW(), NOW());

-- Tidak ada transaksi contoh yang dimasukkan karena Excel mencatat Rp131.000,
-- sedangkan foto struk contoh memperlihatkan Rp21.000.
