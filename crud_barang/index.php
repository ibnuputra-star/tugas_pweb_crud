<?php
require "config.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$is_admin = ($_SESSION['role'] === 'admin');

// Ambil semua data dari tabel barang, urutkan dari terbaru
$query = "SELECT * FROM barang ORDER BY kode_barang ASC";
$hasil = $koneksi->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <div class="brand">📦 Crud <span>Barang</span></div>
            <div class="nav-right">
                <span class="user-chip">
                    Halo, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
                    <span class="badge <?= $is_admin ? 'badge-admin' : 'badge-user' ?>">
                        <?= $is_admin ? 'Admin' : 'User' ?>
                    </span>
                </span>
                <a href="logout.php" class="btn btn-logout">Keluar</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-title">
            <h1>Data <span>Barang</span></h1>
            <p>Daftar barang yang tersedia di toko</p>
        </div>

        <?php if (isset($_GET['pesan'])): ?>
            <div class="alert alert-success">
                <?php
                if ($_GET['pesan'] == 'tambah') echo "Barang berhasil ditambahkan.";
                if ($_GET['pesan'] == 'edit') echo "Barang berhasil diperbarui.";
                if ($_GET['pesan'] == 'hapus') echo "Barang berhasil dihapus.";
                ?>
            </div>
        <?php endif; ?>

        <div class="top-bar">
            <div>
                <?php if ($is_admin): ?>
                    <a href="tambah.php" class="btn btn-tambah">+ Tambah Barang</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <?php if ($is_admin): ?>
                                <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($hasil->num_rows > 0): ?>
                            <?php $no = 1; ?>
                            <?php while ($baris = $hasil->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td><?= $baris['kode_barang'] ?></td>
                                    <td><?= htmlspecialchars($baris['nama_barang']) ?></td>
                                    <td>Rp <?= number_format($baris['harga'], 0, ',', '.') ?></td>
                                    <td><?= $baris['stok'] ?></td>
                                    <?php if ($is_admin): ?>
                                        <td class="aksi">
                                            <a class="edit" href="edit.php?id=<?= $baris['kode_barang'] ?>">✏️ Edit</a>
                                            <a class="hapus" href="hapus.php?id=<?= $baris['kode_barang'] ?>"
                                               onclick="return confirm('Yakin ingin menghapus barang ini?')">🗑️ Hapus</a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                                <?php $no++; ?>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="<?= $is_admin ? 6 : 5 ?>" class="empty">Belum ada data barang.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
