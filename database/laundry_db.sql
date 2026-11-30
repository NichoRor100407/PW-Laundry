-- ============================================================
-- LaundryKu — Schema + Data Contoh
-- Import melalui phpMyAdmin atau:
--   mysql -u root -p < database/laundry_db.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS laundry_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE laundry_db;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS order_laundry;
DROP TABLE IF EXISTS paket_layanan;
DROP TABLE IF EXISTS pelanggan;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- 1. Pelanggan
-- ------------------------------------------------------------
CREATE TABLE pelanggan (
    id_pelanggan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama          VARCHAR(100) NOT NULL,
    no_hp         VARCHAR(20)  NOT NULL,
    alamat        TEXT         NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
                                ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_pelanggan_nama (nama),
    INDEX idx_pelanggan_no_hp (no_hp)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2. Paket Layanan
-- ------------------------------------------------------------
CREATE TABLE paket_layanan (
    id_paket      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_paket    VARCHAR(100)   NOT NULL,
    jenis         ENUM('kiloan', 'satuan') NOT NULL,
    harga         DECIMAL(12, 2) UNSIGNED NOT NULL,
    estimasi_hari TINYINT UNSIGNED NOT NULL DEFAULT 3,
    aktif         TINYINT(1)     NOT NULL DEFAULT 1,
    created_at    DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP
                                  ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_paket_jenis (jenis),
    INDEX idx_paket_aktif (aktif)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. Order Laundry
--    berat       -> dipakai paket kiloan (kg)
--    jumlah_item -> dipakai paket satuan (pcs)
--    harga_satuan disimpan sebagai snapshot harga saat order dibuat
-- ------------------------------------------------------------
CREATE TABLE order_laundry (
    id_order         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomor_nota       VARCHAR(30)    NOT NULL,
    id_pelanggan     INT UNSIGNED   NOT NULL,
    id_paket         INT UNSIGNED   NOT NULL,
    harga_satuan     DECIMAL(12, 2) UNSIGNED NOT NULL,
    berat            DECIMAL(6, 2)  UNSIGNED NULL
                                     COMMENT 'kg, hanya untuk paket kiloan',
    jumlah_item      SMALLINT UNSIGNED NULL
                                     COMMENT 'pcs, hanya untuk paket satuan',
    total_biaya      DECIMAL(12, 2) UNSIGNED NOT NULL,
    status_cucian    ENUM(
                         'menunggu',
                         'dicuci',
                         'dikeringkan',
                         'disetrika',
                         'selesai',
                         'diambil'
                     ) NOT NULL DEFAULT 'menunggu',
    tanggal_masuk    DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estimasi_selesai DATE           NULL,
    tanggal_selesai  DATETIME       NULL,
    catatan          TEXT           NULL,
    created_at       DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP
                                     ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uq_order_nomor_nota (nomor_nota),
    INDEX idx_order_status (status_cucian),
    INDEX idx_order_tanggal (tanggal_masuk),
    INDEX idx_order_pelanggan (id_pelanggan),
    INDEX idx_order_paket (id_paket),

    CONSTRAINT fk_order_pelanggan
        FOREIGN KEY (id_pelanggan) REFERENCES pelanggan (id_pelanggan)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT fk_order_paket
        FOREIGN KEY (id_paket) REFERENCES paket_layanan (id_paket)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT chk_order_kuantitas CHECK (
        (berat IS NOT NULL AND berat > 0 AND jumlah_item IS NULL)
        OR
        (jumlah_item IS NOT NULL AND jumlah_item > 0 AND berat IS NULL)
    )
) ENGINE=InnoDB;

-- ============================================================
-- DATA CONTOH
-- ============================================================

INSERT INTO pelanggan (nama, no_hp, alamat) VALUES
('Budi Santoso',  '081234567890', 'Jl. Merdeka No. 12, Bandung'),
('Siti Aminah',   '082345678901', 'Jl. Melati No. 5, Bandung'),
('Rudi Hartono',  '083456789012', 'Jl. Kenanga No. 8, Bandung');

INSERT INTO paket_layanan (nama_paket, jenis, harga, estimasi_hari) VALUES
('Cuci Kering',   'kiloan',  7000.00, 2),
('Cuci Setrika',  'kiloan', 10000.00, 3),
('Setrika Saja',  'kiloan',  6000.00, 2),
('Kemeja',        'satuan',  5000.00, 2),
('Jas',           'satuan', 25000.00, 4),
('Selimut',       'satuan', 15000.00, 3);

INSERT INTO order_laundry (
    nomor_nota, id_pelanggan, id_paket, harga_satuan,
    berat, jumlah_item, total_biaya, status_cucian,
    tanggal_masuk, estimasi_selesai, tanggal_selesai, catatan
) VALUES
(
    CONCAT('LDR-', DATE_FORMAT(CURDATE(), '%Y%m%d'), '-0001'),
    1, 2, 10000.00,
    3.50, NULL, 35000.00, 'dicuci',
    NOW(), DATE_ADD(CURDATE(), INTERVAL 3 DAY), NULL,
    'Pisahkan pakaian putih'
),
(
    CONCAT('LDR-', DATE_FORMAT(CURDATE(), '%Y%m%d'), '-0002'),
    2, 4, 5000.00,
    NULL, 4, 20000.00, 'selesai',
    NOW(), DATE_ADD(CURDATE(), INTERVAL 2 DAY), NOW(),
    NULL
),
(
    CONCAT('LDR-', DATE_FORMAT(CURDATE(), '%Y%m%d'), '-0003'),
    3, 6, 15000.00,
    NULL, 1, 15000.00, 'menunggu',
    NOW(), DATE_ADD(CURDATE(), INTERVAL 3 DAY), NULL,
    'Selimut besar'
);
