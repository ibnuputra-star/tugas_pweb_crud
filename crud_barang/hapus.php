<?php
require "config.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Hanya admin yang boleh menghapus barang
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$query = "DELETE FROM barang WHERE kode_barang = '$id'";

if ($koneksi->query($query)) {
    header("Location: index.php?pesan=hapus");
    exit;
} else {
    echo "Gagal menghapus data: " . $koneksi->error;
}
?>
