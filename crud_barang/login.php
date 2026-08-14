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

    $query = "SELECT * FROM users WHERE username = '$username' AND role = 'user' LIMIT 1";
    $hasil = $koneksi->query($query);

    if ($hasil && $hasil->num_rows > 0) {
        $user = $hasil->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Username atau password salah.";
        }
    } else {
        $error = "Akun ini bukan user atau tidak terdaftar.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login User</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body class="page-login-user">
    <div class="login-wrap">
        <div class="login-card">
            <div class="login-logo">🔐</div>
            <div class="page-title">
                <h1>Login <span>User</span></h1>
            </div>

            <?php if ($error != ""): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="form-box">
                <form method="POST" action="login.php" autocomplete="off">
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
                    <p class="login-switch">Login sebagai <a href="login_admin.php">Admin</a>?</p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>