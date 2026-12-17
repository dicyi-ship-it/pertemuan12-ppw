# Toko Kampus

Latihan menampilkan data MySQL dalam tabel HTML menggunakan PHP dan MySQLi. Buka [produk.php](produk.php) untuk melihat cara mengambil data dengan `mysqli_query()` dan menampilkan setiap baris dengan `mysqli_fetch_assoc()`.

## Menjalankan di XAMPP Windows

1. Instal Git dan XAMPP. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
2. Buka PowerShell dan jalankan perintah berikut untuk membuat folder `toko` di dalam `htdocs`.

   ```powershell
   cd C:\xampp\htdocs
   git clone https://github.com/dicyi-ship-it/pertemuan12-ppw.git toko
   ```

3. Buka [phpMyAdmin](http://localhost/phpmyadmin/) dan pilih **Import** dari halaman utama. Pilih file `C:\xampp\htdocs\toko\db_toko_kampus.sql`, lalu klik **Import**. File ini membuat database dan mengisi data contoh. Lewati langkah ini jika database `db_toko_kampus` sudah berisi data latihan.
4. Buka [halaman login](http://localhost/toko/login.php). Gunakan email `admin@example.com` dan kata sandi `admin123`.

Jika berhasil, dashboard menampilkan 100 produk, 20 pelanggan, dan 50 pesanan.

## Pengaturan koneksi

[koneksi.php](koneksi.php) menggunakan MySQL di `127.0.0.1`, port `3306`, dengan pengguna `root` dan kata sandi kosong. Sesuaikan dengan pengaturan komputer masing-masing. Jangan unggah kata sandi pribadi ke GitHub.

Akun dan data contoh hanya untuk latihan lokal.
