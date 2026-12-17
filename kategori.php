<?php
require 'header.php';

$sql = "SELECT id_kategori, nama_kategori
        FROM kategori
        ORDER BY id_kategori";
$hasil = mysqli_query($koneksi, $sql);
?>
<h1>Kategori</h1>
<table>
    <tr>
        <th>ID Kategori</th>
        <th>Nama Kategori</th>
    </tr>
    <?php while ($data = mysqli_fetch_assoc($hasil)) { ?>
    <tr>
        <td><?= teksHtml($data['id_kategori']) ?></td>
        <td><?= teksHtml($data['nama_kategori']) ?></td>
    </tr>
    <?php } ?>
</table>
<?php require 'footer.php'; ?>
