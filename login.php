<?php
session_start();
require 'koneksi.php';
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Dua tanda tanya diisi oleh email dan password dari formulir.
    $sql = "SELECT id, nama FROM admin WHERE email = ? AND password = SHA2(?, 256)";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, 'ss', $email, $password);
    mysqli_stmt_execute($stmt);
    $admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($admin) {
        session_regenerate_id(true);
        $_SESSION['nama'] = $admin['nama'];
        header('Location: index.php');
        exit;
    }
    $pesan = 'Email atau password salah.';
}
?>
<!doctype html>
<html lang="id">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Toko Kampus</title>
<link rel="stylesheet" href="style.css">
<form method="post" class="login">
    <h1>Login Toko Kampus</h1>
    <p><?= $pesan ?></p>
    <label>Email <input type="email" name="email" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button>Masuk</button>
</form>
</html>
