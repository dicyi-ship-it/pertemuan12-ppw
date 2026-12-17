<?php require 'header.php'; ?>
<h1>Dashboard</h1>
<p>Jumlah data di database <b>db_toko_kampus</b></p>
<table>
    <tr><th>Tabel</th><th>Jumlah baris</th></tr>
<?php
$daftar = ['kategori', 'produk', 'pelanggan', 'admin', 'pesanan', 'detail_pesanan'];
foreach ($daftar as $tabel) {
    $hasil = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM $tabel");
    $data = mysqli_fetch_assoc($hasil);
?>
    <tr>
        <td><a href="<?= $tabel ?>.php"><?= $tabel ?></a></td>
        <td><?= number_format($data['jumlah'], 0, ',', '.') ?></td>
    </tr>
<?php } ?>
</table>
<?php require 'footer.php'; ?>
