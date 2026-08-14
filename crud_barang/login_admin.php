<?php
require "config.php";

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $koneksi->real_escape_string(trim($_POST['username']));
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username' AND role = 'admin' LIMIT 1";
    $hasil = $koneksi->query($query);

    if ($hasil && $hasil->num_rows > 0) {
        $admin = $hasil->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['username'] = $admin['username'];
            $_SESSION['role']     = $admin['role'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Username atau password salah.";
        }
    } else {
        $error = "Akun ini bukan admin atau tidak terdaftar.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body class="page-login-admin">
    <div class="login-wrap">
        <div class="login-card">
            <div class="login-logo">🔐</div>
            <div class="page-title">
                <h1>Login <span>Admin</span></h1>
            </div>

            <?php if ($error != ""): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="form-box">
                <form method="POST" action="login_admin.php" autocomplete="off">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required placeholder="Masukkan username">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required placeholder="Masukkan password">
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-login">Masuk</button>
                    </div>
                    <p class="login-switch">Login sebagai <a href="login.php">User</a>?</p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
