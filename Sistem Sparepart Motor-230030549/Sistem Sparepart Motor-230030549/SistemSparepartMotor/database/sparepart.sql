-- =====================================================
-- Database: Sistem Manajemen Sparepart Motor
-- Description: Database untuk menyimpan data sparepart motor
-- Author: Sistem Sparepart Motor
-- Version: 1.0
-- =====================================================

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS db_sparepart_motor 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

-- Gunakan database
USE db_sparepart_motor;

-- =====================================================
-- Tabel: sparepart
-- Deskripsi: Menyimpan data sparepart motor
-- =====================================================

CREATE TABLE IF NOT EXISTS sparepart (
    -- Primary Key: ID Sparepart (unik untuk setiap sparepart)
    id_sparepart VARCHAR(10) PRIMARY KEY,
    
    -- Nama sparepart
    nama_sparepart VARCHAR(100) NOT NULL,
    
    -- Merk sparepart
    merk VARCHAR(50) NOT NULL,
    
    -- Harga sparepart dalam Rupiah
    harga INT NOT NULL DEFAULT 0,
    
    -- Jumlah stok tersedia
    stok INT NOT NULL DEFAULT 0,
    
    -- Timestamp untuk tracking
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Data Sample (Opsional - untuk testing)
-- =====================================================

-- Insert data sample untuk testing
INSERT INTO sparepart (id_sparepart, nama_sparepart, merk, harga, stok) VALUES
('SP001', 'Kampas Rem Depan', 'Honda', 85000, 25),
('SP002', 'Kampas Rem Belakang', 'Yamaha', 75000, 18),
('SP003', 'Oli Mesin 10W-40', 'Shell', 65000, 50),
('SP004', 'Filter Udara', 'Honda', 45000, 12),
('SP005', 'Busi Iridium', 'NGK', 95000, 8),
('SP006', 'Rantai Motor', 'DID', 185000, 15),
('SP007', 'Gear Set', 'Honda', 145000, 10),
('SP008', 'Aki Motor', 'Yuasa', 280000, 6),
('SP009', 'Lampu Depan LED', 'Osram', 125000, 20),
('SP010', 'Spion Motor', 'Honda', 65000, 30);

-- =====================================================
-- Query untuk statistik (bisa digunakan di aplikasi)
-- =====================================================

-- Total sparepart
-- SELECT COUNT(*) as total FROM sparepart;

-- Sparepart dengan stok rendah (kurang dari 10)
-- SELECT COUNT(*) as stok_rendah FROM sparepart WHERE stok < 10;

-- Sparepart termahal
-- SELECT * FROM sparepart ORDER BY harga DESC LIMIT 1;

-- Sparepart terbaru
-- SELECT * FROM sparepart ORDER BY created_at DESC LIMIT 1;
