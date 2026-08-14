<?php
require "config.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Hanya admin yang boleh mengubah barang
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Ambil id dari URL, contoh: edit.php?id=3
$id = (int) $_GET['id'];

// Jika form disubmit (klik tombol Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama      = $koneksi->real_escape_string($_POST['nama_barang']);
    $harga     = (float) $_POST['harga'];
    $stok      = (int) $_POST['stok'];
    $kode_baru = (int) $_POST['kode_barang'];
    $kode_lama = (int) $_POST['kode_lama'];

    // Cek apakah kode baru sudah dipakai baris lain (primary key harus unik)
    $cek = $koneksi->query("SELECT kode_barang FROM barang WHERE kode_barang = '$kode_baru' AND kode_barang != '$kode_lama'");
    if ($cek && $cek->num_rows > 0) {
        echo "Kode barang sudah digunakan oleh data lain.";
    } else {
        $query = "UPDATE barang SET kode_barang='$kode_baru', nama_barang='$nama', harga='$harga', stok='$stok' WHERE kode_barang='$kode_lama'";

        if ($koneksi->query($query)) {
            header("Location: index.php?pesan=edit");
            exit;
        } else {
            echo "Gagal memperbarui data: " . $koneksi->error;
        }
    }
}

// Ambil data lama berdasarkan id untuk ditampilkan di form
$query = "SELECT * FROM barang WHERE kode_barang = '$id'";
$hasil = $koneksi->query($query);

if ($hasil->num_rows == 0) {
    die("Data barang tidak ditemukan.");
}
$barang = $hasil->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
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
            <h1>✏️ Edit <span>Barang</span></h1>
            <p>Perbarui data barang yang dipilih</p>
        </div>

        <div class="form-box">
            <form method="POST" action="edit.php">
                <input type="hidden" name="kode_lama" value="<?= $barang['kode_barang'] ?>">
                <div class="form-group">
                    <label>Kode Barang</label>
                    <input type="number" name="kode_barang" required value="<?= $barang['kode_barang'] ?>" min="1">
                </div>
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" required value="<?= htmlspecialchars($barang['nama_barang']) ?>">
                </div>
                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" required value="<?= $barang['harga'] ?>" min="0">
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" required value="<?= $barang['stok'] ?>" min="0">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-simpan">Update</button>
                    <a href="index.php" class="btn btn-batal">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
