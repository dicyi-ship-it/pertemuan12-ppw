<?php
require 'header.php';

$sql = "SELECT p.id_pesanan, c.nama_pelanggan, p.tanggal_pesanan, p.status_pesanan
        FROM pesanan p
        JOIN pelanggan c ON p.id_pelanggan = c.id_pelanggan
        ORDER BY p.id_pesanan";
$hasil = mysqli_query($koneksi, $sql);
?>
<h1>Pesanan</h1>
<table>
    <tr>
        <th>ID Pesanan</th>
        <th>Nama Pelanggan</th>
        <th>Tanggal Pesanan</th>
        <th>Status Pesanan</th>
    </tr>
    <?php while ($data = mysqli_fetch_assoc($hasil)) { ?>
    <tr>
        <td><?= teksHtml($data['id_pesanan']) ?></td>
        <td><?= teksHtml($data['nama_pelanggan']) ?></td>
        <td><?= teksHtml($data['tanggal_pesanan']) ?></td>
        <td><?= teksHtml($data['status_pesanan']) ?></td>
    </tr>
    <?php } ?>
</table>
<?php require 'footer.php'; ?>
