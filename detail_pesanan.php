<?php
require 'header.php';

$sql = "SELECT d.id_detail, d.id_pesanan, p.nama_produk, d.jumlah, d.harga_satuan, d.jumlah * d.harga_satuan AS subtotal
        FROM detail_pesanan d
        JOIN produk p ON d.id_produk = p.id_produk
        ORDER BY d.id_detail";
$hasil = mysqli_query($koneksi, $sql);
?>
<h1>Detail Pesanan</h1>
<table>
    <tr>
        <th>ID Detail</th>
        <th>ID Pesanan</th>
        <th>Nama Produk</th>
        <th>Jumlah</th>
        <th>Harga Satuan</th>
        <th>Subtotal</th>
    </tr>
    <?php while ($data = mysqli_fetch_assoc($hasil)) { ?>
    <tr>
        <td><?= teksHtml($data['id_detail']) ?></td>
        <td><?= teksHtml($data['id_pesanan']) ?></td>
        <td><?= teksHtml($data['nama_produk']) ?></td>
        <td><?= teksHtml($data['jumlah']) ?></td>
        <td><?= teksHtml($data['harga_satuan']) ?></td>
        <td><?= teksHtml($data['subtotal']) ?></td>
    </tr>
    <?php } ?>
</table>
<?php require 'footer.php'; ?>
