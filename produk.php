<?php
require 'header.php';

$sql = "SELECT p.id_produk, p.nama_produk, k.nama_kategori, p.harga, p.stok
        FROM produk p
        JOIN kategori k ON p.id_kategori = k.id_kategori
        ORDER BY p.id_produk";
$hasil = mysqli_query($koneksi, $sql);
?>
<h1>Produk</h1>
<table>
    <tr>
        <th>ID Produk</th>
        <th>Nama Produk</th>
        <th>Nama Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
    </tr>
    <?php while ($data = mysqli_fetch_assoc($hasil)) { ?>
    <tr>
        <td><?= teksHtml($data['id_produk']) ?></td>
        <td><?= teksHtml($data['nama_produk']) ?></td>
        <td><?= teksHtml($data['nama_kategori']) ?></td>
        <td><?= teksHtml($data['harga']) ?></td>
        <td><?= teksHtml($data['stok']) ?></td>
    </tr>
    <?php } ?>
</table>
<?php require 'footer.php'; ?>
