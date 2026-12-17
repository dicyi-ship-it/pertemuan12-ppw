<?php
require 'header.php';

$sql = "SELECT id_pelanggan, nama_pelanggan, email, no_hp, alamat
        FROM pelanggan
        ORDER BY id_pelanggan";
$hasil = mysqli_query($koneksi, $sql);
?>
<h1>Pelanggan</h1>
<table>
    <tr>
        <th>ID Pelanggan</th>
        <th>Nama Pelanggan</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Alamat</th>
    </tr>
    <?php while ($data = mysqli_fetch_assoc($hasil)) { ?>
    <tr>
        <td><?= teksHtml($data['id_pelanggan']) ?></td>
        <td><?= teksHtml($data['nama_pelanggan']) ?></td>
        <td><?= teksHtml($data['email']) ?></td>
        <td><?= teksHtml($data['no_hp']) ?></td>
        <td><?= teksHtml($data['alamat']) ?></td>
    </tr>
    <?php } ?>
</table>
<?php require 'footer.php'; ?>
