-- Database: nota_supply_sppg
-- Buat database terlebih dahulu

CREATE DATABASE IF NOT EXISTS nota_supply_sppg;
USE nota_supply_sppg;

-- Tabel Suppliers
CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_rekening VARCHAR(50),
    alamat TEXT,
    no_telp VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Barang
CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(200) NOT NULL,
    satuan VARCHAR(50) NOT NULL,
    harga_default DECIMAL(15,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Nota
CREATE TABLE IF NOT EXISTS nota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_nota VARCHAR(50) UNIQUE NOT NULL,
    supplier_id INT NOT NULL,
    tanggal_pengiriman DATE NOT NULL,
    sppg_tujuan VARCHAR(200) NOT NULL,
    alamat_tujuan TEXT,
    no_telp_tujuan VARCHAR(20),
    total_biaya DECIMAL(15,2) DEFAULT 0,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE
);

-- Tabel Detail Nota
CREATE TABLE IF NOT EXISTS nota_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nota_id INT NOT NULL,
    barang_id INT NOT NULL,
    nama_barang VARCHAR(200) NOT NULL,
    jumlah DECIMAL(10,2) NOT NULL,
    satuan VARCHAR(50) NOT NULL,
    harga_satuan DECIMAL(15,2) NOT NULL,
    harga_total DECIMAL(15,2) NOT NULL,
    FOREIGN KEY (nota_id) REFERENCES nota(id) ON DELETE CASCADE,
    FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE
);

-- Tabel Retur
CREATE TABLE IF NOT EXISTS retur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    supplier_id INT NOT NULL,
    nama_barang VARCHAR(200) NOT NULL,
    berat DECIMAL(10,2) NOT NULL,
    harga DECIMAL(15,2) NOT NULL,
    total DECIMAL(15,2) NOT NULL,
    status_bayar ENUM('Sudah Dibayar', 'Belum Dibayar') DEFAULT 'Belum Dibayar',
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE
);

-- Insert data suppliers
INSERT INTO suppliers (nama, no_rekening, alamat, no_telp) VALUES
('Gimbul Supplier', '1234567890', 'Jl. Pasar Induk No. 123', '081234567890'),
('Rudi Vegetables', '0987654321', 'Jl. Sayur Mayur No. 456', '081298765432');

-- Insert data barang contoh
INSERT INTO barang (nama_barang, satuan, harga_default) VALUES
('Bawang Merah', 'Kg', 35000),
('Bawang Putih', 'Kg', 45000),
('Cabai Merah', 'Kg', 50000),
('Cabai Rawit', 'Kg', 60000),
('Tomat', 'Kg', 15000),
('Kentang', 'Kg', 12000),
('Wortel', 'Kg', 10000),
('Sawi Hijau', 'Ikat', 3000),
('Kangkung', 'Ikat', 2500),
('Bayam', 'Ikat', 2500);
