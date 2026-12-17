<?php
session_start();
if (!isset($_SESSION['nama'])) {
    header('Location: login.php');
    exit;
}
require 'koneksi.php';
?>
<!doctype html>
<html lang="id">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Toko Kampus</title>
<link rel="stylesheet" href="style.css">
<body>
<!-- Navbar -->
<header>
    <strong>Toko Kampus</strong>
    <span><?= teksHtml($_SESSION['nama']) ?></span>
    <form action="logout.php" method="post"><button>Keluar</button></form>
</header>
<div class="layout">
    <!-- Sidebar -->
    <nav>
        <a href="index.php">Dashboard</a>
        <b>Data Master</b>
        <a href="kategori.php">Kategori</a>
        <a href="produk.php">Produk</a>
        <a href="pelanggan.php">Pelanggan</a>
        <a href="admin.php">Admin</a>
        <b>Transaksi</b>
        <a href="pesanan.php">Pesanan</a>
        <a href="detail_pesanan.php">Detail Pesanan</a>
    </nav>
    <main>
