# Toko Kampus

Latihan menampilkan data MySQL dalam tabel HTML menggunakan PHP dan MySQLi. Buka [produk.php](produk.php) untuk melihat cara mengambil data dengan `mysqli_query()` dan menampilkan setiap baris dengan `mysqli_fetch_assoc()`.

Pilih salah satu panduan sesuai aplikasi yang digunakan. Jika XAMPP dan Laragon terpasang di komputer yang sama, jalankan salah satunya saja agar port web dan database tidak bentrok.

## Menjalankan di XAMPP Windows

1. Instal Git dan XAMPP. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
2. Buka PowerShell dan jalankan perintah berikut untuk membuat folder `toko` di dalam `htdocs`.

   ```powershell
   cd C:\xampp\htdocs
   git clone https://github.com/dicyi-ship-it/pertemuan12-ppw.git toko
   ```

3. Buka [phpMyAdmin](http://localhost/phpmyadmin/) dan pilih **Import** dari halaman utama. Pilih file `C:\xampp\htdocs\toko\db_toko_kampus.sql`, lalu klik **Import**. File ini membuat database dan mengisi data contoh. Lewati langkah ini jika database `db_toko_kampus` sudah berisi data latihan.
4. Buka [halaman login](http://localhost/toko/login.php). Gunakan email `admin@example.com` dan kata sandi `admin123`.

## Menjalankan di Laragon Windows

1. Instal Git dan Laragon. Buka Laragon, klik **Start All**, lalu pastikan server web dan MySQL berjalan.
2. Buka **Terminal** di Laragon. Jalankan kedua perintah berikut satu per satu. Jika Laragon terpasang di lokasi lain, sesuaikan jalurnya.

   ```shell
   cd C:\laragon\www
   git clone https://github.com/dicyi-ship-it/pertemuan12-ppw.git toko
   ```

3. Klik **Reload** di Laragon agar folder `toko` bisa diakses melalui [toko.test](http://toko.test/). Lihat [panduan alamat lokal Laragon](https://laragon.org/docs/pretty-urls) jika domain lokal sudah diubah.
4. Kembali ke Terminal Laragon dan masuk ke MySQL. Jika pengguna `root` memiliki kata sandi, tambahkan `-p` di akhir perintah.

   ```shell
   mysql -h 127.0.0.1 -u root
   ```

5. Setelah muncul prompt `mysql>`, jalankan perintah berikut untuk membuat database dan mengisi data contoh. Lewati perintah `SOURCE` jika database `db_toko_kampus` sudah berisi data latihan.

   ```sql
   SOURCE C:/laragon/www/toko/db_toko_kampus.sql;
   EXIT;
   ```

6. Buka [halaman login Laragon](http://toko.test/login.php). Jika alamat tersebut belum bisa dibuka, coba [localhost/toko/login.php](http://localhost/toko/login.php). Masuk dengan email `admin@example.com` dan kata sandi `admin123`.

## Memeriksa hasil

Setelah login, pastikan dashboard menampilkan 100 produk, 20 pelanggan, dan 50 pesanan.

## Pengaturan koneksi

[koneksi.php](koneksi.php) menggunakan MySQL di `127.0.0.1`, port `3306`, dengan pengguna `root` dan kata sandi kosong. Sesuaikan dengan pengaturan komputer masing-masing. Jangan unggah kata sandi pribadi ke GitHub.

Akun dan data contoh hanya untuk latihan lokal.
