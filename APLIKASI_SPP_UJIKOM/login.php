<?php
session_start();
require_once "config/koneksi.php";

$error = "";
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $q = mysqli_query($koneksi, "SELECT * FROM tabel_petugas WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($q) > 0) {
        $data = mysqli_fetch_assoc($q);
        $_SESSION['username'] = $data['username'];
        $_SESSION['nama_petugas'] = $data['nama_petugas'];
        echo "<script>alert('Login berhasil'); window.location='index.php?page=dashboard';</script>";
        exit;
    } else {
        $error = "Username atau password salah";
        echo "<script>alert('Login gagal, username atau password salah');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Aplikasi SPP</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
    <form method="post" class="login-box">
        <h2>Login Admin</h2>
        <?php if($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
        <small>username: admin | password: admin</small>
    </form>
</body>
</html>
