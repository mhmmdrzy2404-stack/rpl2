CREATE DATABASE IF NOT EXISTS inventory_db;
USE inventory_db;

-- Tabel users
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role ENUM('Administrator', 'Staff', 'Viewer') DEFAULT 'Staff',
    status ENUM('Aktif', 'Non-Aktif') DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel categories (kategori produk)
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel products (produk)
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode_produk VARCHAR(50) UNIQUE NOT NULL,
    nama_produk VARCHAR(255) NOT NULL,
    kategori_id INT,
    harga_beli DECIMAL(10,2),
    harga_jual DECIMAL(10,2),
    stok INT DEFAULT 0,
    satuan VARCHAR(50),
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES categories(id)
);

-- Tabel suppliers (pemasok)
CREATE TABLE suppliers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode_supplier VARCHAR(50) UNIQUE NOT NULL,
    nama_supplier VARCHAR(255) NOT NULL,
    telepon VARCHAR(20),
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel transactions (transaksi)
CREATE TABLE transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode_transaksi VARCHAR(50) UNIQUE NOT NULL,
    jenis ENUM('Masuk', 'Keluar') NOT NULL,
    product_id INT,
    quantity INT NOT NULL,
    harga DECIMAL(10,2),
    supplier_id INT,
    tanggal DATE,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id)
);

-- Insert sample data
INSERT INTO users (username, password, email, role, status) VALUES 
('admin', 'password', 'admin@inventory.com', 'Administrator', 'Aktif'),
('staff', 'password', 'staff@inventory.com', 'Staff', 'Aktif'),
('viewer', 'password', 'viewer@inventory.com', 'Viewer', 'Aktif');

INSERT INTO categories (nama_kategori, deskripsi) VALUES 
('Elektronik', 'Produk elektronik dan gadget'),
('ATK', 'Alat tulis kantor'),
('Furniture', 'Mebel dan perabotan kantor');

INSERT INTO products (kode_produk, nama_produk, kategori_id, harga_beli, harga_jual, stok, satuan) VALUES 
('PRD001', 'Laptop ASUS X441', 1, 5000000, 6000000, 10, 'Unit'),
('PRD002', 'Printer Epson L3110', 1, 1500000, 1800000, 5, 'Unit'),
('PRD003', 'Kertas A4', 2, 45000, 55000, 100, 'Rim'),
('PRD004', 'Meja Kantor', 3, 750000, 900000, 8, 'Unit');

INSERT INTO suppliers (kode_supplier, nama_supplier, telepon, alamat) VALUES 
('SUP001', 'PT Elektronik Jaya', '021-123456', 'Jl. Merdeka No. 123 Jakarta'),
('SUP002', 'CV Sumber ATK', '021-654321', 'Jl. Sudirman No. 456 Jakarta');

INSERT INTO transactions (kode_transaksi, jenis, product_id, quantity, harga, supplier_id, tanggal, keterangan) VALUES 
('TRX001', 'Masuk', 1, 5, 5000000, 1, '2025-01-20', 'Pembelian awal'),
('TRX002', 'Masuk', 2, 3, 1500000, 1, '2025-01-21', 'Stock tambahan'),
('TRX003', 'Keluar', 1, 2, 6000000, NULL, '2025-01-22', 'Penjualan ke customer');