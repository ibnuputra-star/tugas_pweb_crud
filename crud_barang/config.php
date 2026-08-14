<?php

session_start();

$host   = "localhost";   // alamat server database
$user   = "root";        // username database (default XAMPP/Laragon: root)
$pass   = "";            // password database (default XAMPP/Laragon: kosong)
$dbname = "toko_barang"; // nama database yang dibuat dari database.sql

// Membuat koneksi menggunakan mysqli
$koneksi = new mysqli($host, $user, $pass, $dbname);

// Cek apakah koneksi berhasil
if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

// Set karakter agar teks (termasuk Rp, huruf, dsb) tampil normal
$koneksi->set_charset("utf8mb4");
?>
