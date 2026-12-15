CREATE DATABASE IF NOT EXISTS praktikum_crud;
USE praktikum_crud;

-- Tabel User Login
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','mahasiswa') NOT NULL
);

-- Akun Demo: passwordnya admin123 / mhs123 (sudah di-MD5)
INSERT INTO users (username, password, role) VALUES
('admin', MD5('admin123'), 'admin'),
('mahasiswa', MD5('mhs123'), 'mahasiswa');

-- Tabel Mahasiswa (CRUD utama)
CREATE TABLE IF NOT EXISTS mahasiswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  prodi VARCHAR(50) NOT NULL,
  nilai INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO mahasiswa (nim, nama, prodi, nilai) VALUES
('2024001','Aglom Neoala','Informatika',90),
('2024002','Maria Lobo','Informatika',85),
('2024003','Yohanis Kase','Sistem Informasi',78),
('2024004','Sinta Bunga','PGSD',88),
('2024005','Petrus Mali','Informatika',92);