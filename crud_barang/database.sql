CREATE DATABASE IF NOT EXISTS toko_barang;
USE toko_barang;

CREATE TABLE IF NOT EXISTS barang (
    kode_barang INT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0
);

-- Data contoh (opsional, boleh dihapus)
INSERT INTO barang (kode_barang, nama_barang, harga, stok) VALUES
(1, 'Monitor', 2500000, 3),
(2, 'Keyboard', 70000, 2),
(3, 'Mouse Wireless', 125000, 4),
(4, 'Web Camera', 350000, 6),
(5, 'Wireless Pointer', 100000, 4),
(6, 'Adaptor Laptop', 300000, 4),
(7, 'Apple Watch', 35000000, 6);
    
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user'
);

-- Data user default
-- admin  -> username: admin, password: admin123 (role admin)
-- user   -> username: user,  password: user123  (role user)
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$JMnxM6GduDOxVPx5hyT7aOAoI0En3qWCgALT76loyjbUK6at1kOCO', 'admin'),
('user',  '$2y$10$q93OWilJpUVmBrcLyRTQyurlDPUPmASIHnrmFEWxMRMX6/v/ZVGem', 'user');

-- --------------------------------------------------------------------------
-- CATATAN MIGRASI
-- Database lama (sebelum fitur role) memakai tabel `admin` tanpa kolom role.
-- Jika database kamu sudah terlanjur dibuat dengan skema lama, jalankan query
-- berikut SATU KALI di phpMyAdmin / MySQL (tabel users akan terbentuk):
-- --------------------------------------------------------------------------
-- RENAME TABLE admin TO users;
-- ALTER TABLE users ADD COLUMN role ENUM('admin', 'user') NOT NULL DEFAULT 'user' AFTER password;
-- UPDATE users SET role = 'admin' WHERE username = 'admin';
-- INSERT INTO users (username, password, role) VALUES
-- ('user', '$2y$10$q93OWilJpUVmBrcLyRTQyurlDPUPmASIHnrmFEWxMRMX6/v/ZVGem', 'user');
