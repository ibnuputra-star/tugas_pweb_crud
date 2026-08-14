<?php

require "config.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Hanya admin yang boleh menambah barang
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Jika form disubmit (klik tombol Simpan)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form, dan bersihkan dari karakter berbahaya
    $kode  = (int) $_POST['kode_barang'];
    $nama  = $koneksi->real_escape_string($_POST['nama_barang']);
    $harga = (float) $_POST['harga'];
    $stok  = (int) $_POST['stok'];

    // Cek apakah kode sudah digunakan (primary key harus unik)
    $cek = $koneksi->query("SELECT kode_barang FROM barang WHERE kode_barang = '$kode'");
    if ($cek && $cek->num_rows > 0) {
        echo "Kode barang sudah digunakan.";
    } else {
        // Query untuk menyimpan data baru
        $query = "INSERT INTO barang (kode_barang, nama_barang, harga, stok) VALUES ('$kode', '$nama', '$harga', '$stok')";

        if ($koneksi->query($query)) {
            // Jika berhasil, kembali ke halaman utama dengan pesan sukses
            header("Location: index.php?pesan=tambah");
            exit;
        } else {
            echo "Gagal menyimpan data: " . $koneksi->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <div class="brand">📦 Crud <span>Barang</span></div>
            <div class="nav-right">
                <a href="index.php" class="btn btn-batal">← Kembali</a>
            </div>
        </div>
    </nav>

    <div class="container container-narrow">
        <div class="page-title">
            <h1>➕ Tambah <span>Barang</span></h1>
            <p>Isi data barang baru untuk ditambahkan</p>
        </div>

        <div class="form-box">
            <form method="POST" action="tambah.php">
                <div class="form-group">
                    <label>Kode Barang</label>
                    <input type="number" name="kode_barang" required placeholder="Contoh: 8" min="1">
                </div>
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" required placeholder="Contoh: Monitor">
                </div>
                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" required placeholder="Contoh: 2500000" min="0">
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" required placeholder="Contoh: 5" min="0">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-simpan">Simpan</button>
                    <a href="index.php" class="btn btn-batal">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
