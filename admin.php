<?php
require 'header.php';

$sql = "SELECT id, nama, email
        FROM admin
        ORDER BY id";
$hasil = mysqli_query($koneksi, $sql);
?>
<h1>Admin</h1>
<table>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
    </tr>
    <?php while ($data = mysqli_fetch_assoc($hasil)) { ?>
    <tr>
        <td><?= teksHtml($data['id']) ?></td>
        <td><?= teksHtml($data['nama']) ?></td>
        <td><?= teksHtml($data['email']) ?></td>
    </tr>
    <?php } ?>
</table>
<?php require 'footer.php'; ?>
