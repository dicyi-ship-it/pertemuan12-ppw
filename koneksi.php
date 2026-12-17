<?php
// Sesuaikan host, username, password, nama database dan port MySQL.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$koneksi = mysqli_connect('127.0.0.1', 'root', '', 'db_toko_kampus', 3306);
mysqli_set_charset($koneksi, 'utf8mb4');

function teksHtml($teks) {
    return htmlspecialchars($teks ?? '-', ENT_QUOTES, 'UTF-8');
}
