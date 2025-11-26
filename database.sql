-- Buat database
CREATE DATABASE IF NOT EXISTS aemin_db;
USE aemin_db;

-- Tabel users
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role ENUM('Administrator', 'Dokter', 'Staff', 'Pengawas') DEFAULT 'Staff',
    status ENUM('Aktif', 'Non-Aktif') DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel animals (data hewan)
CREATE TABLE animals (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_hewan VARCHAR(100) NOT NULL,
    jenis_hewan VARCHAR(50),
    umur INT,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel schedules (jadwal)
CREATE TABLE schedules (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    tanggal DATE,
    waktu TIME,
    lokasi VARCHAR(255),
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel reports (laporan)
CREATE TABLE reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    jenis ENUM('Kunjungan', 'Pemeriksaan', 'Konsultasi'),
    jumlah INT DEFAULT 0,
    status ENUM('Selesai', 'Proses', 'Draft'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data users
INSERT INTO users (username, password, email, role, status) VALUES 
('admin', 'password', 'admin@aemin.com', 'Administrator', 'Aktif'),
('dokter', 'password', 'dokter@aemin.com', 'Dokter', 'Aktif'),
('staff', 'password', 'staff@aemin.com', 'Staff', 'Aktif'),
('pengawas', 'password', 'pengawas@aemin.com', 'Pengawas', 'Aktif');

-- Insert sample data animals
INSERT INTO animals (nama_hewan, jenis_hewan, umur, deskripsi) VALUES 
('Budi', 'Sapi', 3, 'Sapi perah sehat'),
('Molly', 'Kambing', 2, 'Kambing etawa'),
('Tommy', 'Ayam', 1, 'Ayam kampung'),
('Rex', 'Anjing', 4, 'Anjing herder');

-- Insert sample data schedules
INSERT INTO schedules (judul, tanggal, waktu, lokasi, deskripsi) VALUES 
('Pemeriksaan Rutin', '2025-01-25', '08:00:00', 'Kandang A', 'Pemeriksaan kesehatan rutin'),
('Vaksinasi', '2025-01-26', '09:30:00', 'Klinik', 'Vaksinasi hewan ternak'),
('Konsultasi', '2025-01-27', '10:00:00', 'Ruang Meeting', 'Konsultasi peternak');

-- Insert sample data reports
INSERT INTO reports (judul, jenis, jumlah, status) VALUES 
('Laporan Kunjungan Januari', 'Kunjungan', 15, 'Selesai'),
('Pemeriksaan Kesehatan', 'Pemeriksaan', 8, 'Proses'),
('Konsultasi Peternak', 'Konsultasi', 5, 'Selesai');