-- ============================================================
--  DATABASE: Apotek Stok Obat
--  Matakuliah: Pemrograman Web
--  Universitas Indo Global Mandiri
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_apotek;
USE db_apotek;

-- ============================================================
-- TABEL: kategori_obat
-- ============================================================
CREATE TABLE IF NOT EXISTS kategori_obat (
    id_kategori   INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi     TEXT,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABEL: supplier
-- ============================================================
CREATE TABLE IF NOT EXISTS supplier (
    id_supplier   INT AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(150) NOT NULL,
    alamat        TEXT,
    no_telp       VARCHAR(20),
    email         VARCHAR(100),
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABEL: obat
-- ============================================================
CREATE TABLE IF NOT EXISTS obat (
    id_obat       INT AUTO_INCREMENT PRIMARY KEY,
    kode_obat     VARCHAR(20) NOT NULL UNIQUE,
    nama_obat     VARCHAR(150) NOT NULL,
    id_kategori   INT NOT NULL,
    id_supplier   INT NOT NULL,
    satuan        VARCHAR(30) NOT NULL COMMENT 'tablet, botol, kapsul, sachet, dll',
    harga_beli    DECIMAL(12,2) NOT NULL DEFAULT 0,
    harga_jual    DECIMAL(12,2) NOT NULL DEFAULT 0,
    stok          INT NOT NULL DEFAULT 0,
    stok_minimum  INT NOT NULL DEFAULT 10 COMMENT 'batas stok untuk notifikasi',
    tanggal_kadaluarsa DATE,
    deskripsi     TEXT,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_obat_kategori FOREIGN KEY (id_kategori) REFERENCES kategori_obat(id_kategori) ON DELETE RESTRICT,
    CONSTRAINT fk_obat_supplier FOREIGN KEY (id_supplier)  REFERENCES supplier(id_supplier)      ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- TABEL: transaksi_masuk  (stok masuk / pembelian dari supplier)
-- ============================================================
CREATE TABLE IF NOT EXISTS transaksi_masuk (
    id_masuk      INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(30) NOT NULL UNIQUE,
    id_obat       INT NOT NULL,
    id_supplier   INT NOT NULL,
    jumlah        INT NOT NULL,
    harga_beli    DECIMAL(12,2) NOT NULL,
    tanggal_masuk DATE NOT NULL,
    keterangan    TEXT,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_masuk_obat     FOREIGN KEY (id_obat)     REFERENCES obat(id_obat)         ON DELETE RESTRICT,
    CONSTRAINT fk_masuk_supplier FOREIGN KEY (id_supplier) REFERENCES supplier(id_supplier) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- TABEL: transaksi_keluar  (penjualan / pengeluaran stok)
-- ============================================================
CREATE TABLE IF NOT EXISTS transaksi_keluar (
    id_keluar     INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(30) NOT NULL UNIQUE,
    id_obat       INT NOT NULL,
    jumlah        INT NOT NULL,
    harga_jual    DECIMAL(12,2) NOT NULL,
    total_harga   DECIMAL(14,2) GENERATED ALWAYS AS (jumlah * harga_jual) STORED,
    nama_pembeli  VARCHAR(150),
    tanggal_keluar DATE NOT NULL,
    keterangan    TEXT,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_keluar_obat FOREIGN KEY (id_obat) REFERENCES obat(id_obat) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- TABEL: users (Sistem Login & Registrasi)
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id_user       INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50) NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL COMMENT 'Hashed atau Plaintext',
    nama_lengkap  VARCHAR(150) NOT NULL,
    role          ENUM('admin', 'apoteker', 'staff') NOT NULL DEFAULT 'staff',
    email         VARCHAR(100),
    is_active     TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = aktif, 0 = nonaktif',
    last_login    DATETIME DEFAULT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TRIGGER: Update stok setelah transaksi masuk
-- ============================================================
DELIMITER $$
CREATE TRIGGER trg_stok_masuk
AFTER INSERT ON transaksi_masuk
FOR EACH ROW
BEGIN
    UPDATE obat SET stok = stok + NEW.jumlah WHERE id_obat = NEW.id_obat;
END$$
DELIMITER ;

-- ============================================================
-- TRIGGER: Update stok setelah transaksi keluar
-- ============================================================
DELIMITER $$
CREATE TRIGGER trg_stok_keluar
AFTER INSERT ON transaksi_keluar
FOR EACH ROW
BEGIN
    UPDATE obat SET stok = stok - NEW.jumlah WHERE id_obat = NEW.id_obat;
END$$
DELIMITER ;

-- ============================================================
-- DATA SAMPLE: kategori_obat
-- ============================================================
INSERT INTO kategori_obat (nama_kategori, deskripsi) VALUES
('Antibiotik',      'Obat untuk membunuh atau menghambat pertumbuhan bakteri'),
('Analgesik',       'Obat pereda nyeri dan demam'),
('Antasida',        'Obat untuk menetralkan asam lambung'),
('Vitamin & Suplemen', 'Suplemen untuk mendukung kesehatan tubuh'),
('Antihipertensi',  'Obat penurun tekanan darah tinggi'),
('Antidiabetik',    'Obat untuk mengontrol kadar gula darah'),
('Obat Batuk Pilek','Obat untuk mengatasi gejala batuk dan flu');

-- ============================================================
-- DATA SAMPLE: supplier
-- ============================================================
INSERT INTO supplier (nama_supplier, alamat, no_telp, email) VALUES
('PT Kimia Farma',    'Jl. Veteran No.9, Jakarta Pusat', '021-3847709', 'info@kimiafarma.co.id'),
('PT Kalbe Farma',    'Jl. M.T. Haryono Kav.58, Jakarta', '021-7806700', 'info@kalbe.co.id'),
('PT Sanbe Farma',    'Jl. Industri No.6, Bandung', '022-6040646', 'info@sanbe.com'),
('PT Dexa Medica',    'Jl. Jend. Sudirman, Palembang', '0711-3624', 'info@dexa-medica.com');

-- ============================================================
-- DATA SAMPLE: obat
-- ============================================================
INSERT INTO obat (kode_obat, nama_obat, id_kategori, id_supplier, satuan, harga_beli, harga_jual, stok, stok_minimum, tanggal_kadaluarsa) VALUES
('OBT-001', 'Amoxicillin 500mg',       1, 1, 'Kapsul',  800,   1500,  200, 20, '2026-12-31'),
('OBT-002', 'Paracetamol 500mg',       2, 2, 'Tablet',  200,    500,  500, 50, '2027-06-30'),
('OBT-003', 'Ibuprofen 400mg',         2, 3, 'Tablet',  300,    700,  300, 30, '2027-03-31'),
('OBT-004', 'Antasida Doen',           3, 1, 'Tablet',  150,    400,  400, 40, '2026-09-30'),
('OBT-005', 'Vitamin C 1000mg',        4, 2, 'Tablet',  500,   1200,  600, 60, '2027-12-31'),
('OBT-006', 'Amlodipine 5mg',          5, 4, 'Tablet', 1200,   2500,  150, 15, '2026-11-30'),
('OBT-007', 'Metformin 500mg',         6, 1, 'Tablet',  600,   1300,  180, 20, '2027-01-31'),
('OBT-008', 'OBH Combi Batuk Berdahak',7, 2, 'Botol', 12000,  18000,   80, 10, '2026-08-31'),
('OBT-009', 'CTM 4mg',                 7, 3, 'Tablet',  100,    300,  350, 30, '2027-05-31'),
('OBT-010', 'Omeprazole 20mg',         3, 4, 'Kapsul', 2000,   4000,  120, 15, '2027-02-28');

-- ============================================================
-- DATA SAMPLE: transaksi_masuk
-- ============================================================
INSERT INTO transaksi_masuk (kode_transaksi, id_obat, id_supplier, jumlah, harga_beli, tanggal_masuk) VALUES
('TM-2026-001', 1, 1, 100, 800,  '2026-05-01'),
('TM-2026-002', 2, 2, 200, 200,  '2026-05-01'),
('TM-2026-003', 5, 2, 300, 500,  '2026-05-03'),
('TM-2026-004', 6, 4,  50, 1200, '2026-05-05'),
('TM-2026-005', 8, 2,  40, 12000,'2026-05-10');

-- ============================================================
-- DATA SAMPLE: transaksi_keluar
-- ============================================================
INSERT INTO transaksi_keluar (kode_transaksi, id_obat, jumlah, harga_jual, nama_pembeli, tanggal_keluar) VALUES
('TK-2026-001', 1,  20, 1500, 'Budi Santoso',  '2026-05-02'),
('TK-2026-002', 2,  50,  500, 'Siti Rahayu',   '2026-05-04'),
('TK-2026-003', 5,  30, 1200, 'Andi Wijaya',   '2026-05-06'),
('TK-2026-004', 3,  15,  700, 'Dewi Lestari',  '2026-05-08'),
('TK-2026-005', 8,  10, 18000,'Rudi Hartono',  '2026-05-12');

-- ============================================================
-- DATA SAMPLE: users (Password default: admin123)
-- ============================================================
INSERT INTO users (username, password, nama_lengkap, role, email) VALUES
('admin',    'admin123', 'Administrator Sistem', 'admin',    'admin@apoteksehat.com'),
('apoteker', 'admin123', 'Apt. Siti Rahmawati',  'apoteker', 'siti@apoteksehat.com'),
('staff1',   'admin123', 'Budi Santoso',        'staff',    'budi@apoteksehat.com')
ON DUPLICATE KEY UPDATE username=username;

-- ============================================================
-- VIEW: laporan stok obat (berguna untuk halaman lihat data)
-- ============================================================
CREATE OR REPLACE VIEW v_stok_obat AS
SELECT
    o.id_obat,
    o.kode_obat,
    o.nama_obat,
    k.nama_kategori,
    s.nama_supplier,
    o.satuan,
    o.stok,
    o.stok_minimum,
    CASE WHEN o.stok <= o.stok_minimum THEN 'Stok Menipis' ELSE 'Stok Aman' END AS status_stok,
    o.harga_jual,
    o.tanggal_kadaluarsa
FROM obat o
JOIN kategori_obat k ON o.id_kategori = k.id_kategori
JOIN supplier      s ON o.id_supplier = s.id_supplier;

-- ============================================================
-- VIEW: rekap transaksi masuk
-- ============================================================
CREATE OR REPLACE VIEW v_transaksi_masuk AS
SELECT
    tm.kode_transaksi,
    o.nama_obat,
    s.nama_supplier,
    tm.jumlah,
    tm.harga_beli,
    (tm.jumlah * tm.harga_beli) AS total_harga,
    tm.tanggal_masuk
FROM transaksi_masuk tm
JOIN obat     o ON tm.id_obat     = o.id_obat
JOIN supplier s ON tm.id_supplier = s.id_supplier;

-- ============================================================
-- VIEW: rekap transaksi keluar
-- ============================================================
CREATE OR REPLACE VIEW v_transaksi_keluar AS
SELECT
    tk.kode_transaksi,
    o.nama_obat,
    tk.nama_pembeli,
    tk.jumlah,
    tk.harga_jual,
    tk.total_harga,
    tk.tanggal_keluar
FROM transaksi_keluar tk
JOIN obat o ON tk.id_obat = o.id_obat;

SELECT 'Database db_apotek berhasil dibuat!' AS pesan;
