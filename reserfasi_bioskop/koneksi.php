<?php
// Konfigurasi server database MySQL
$host = "localhost"; // Nama host server (default XAMPP adalah localhost)
$user = "root";      // Username database (default XAMPP adalah root)
$pass = "";          // Password database (default XAMPP adalah kosong/tanpa password)
$db   = "db_bioskop"; // Nama database yang disesuaikan dengan script SQL sebelumnya

// Membuat koneksi ke database menggunakan fungsi mysqli_connect
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Memeriksa apakah koneksi berhasil atau gagal
if (!$koneksi) {
    // Jika gagal, hentikan proses halaman dan tampilkan pesan error
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>