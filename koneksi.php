<?php
// koneksi.php
$host     = "localhost";
$username = "root";        // sesuaikan dengan konfigurasi XAMPP kamu
$password = "";            // default XAMPP: kosong
$database = "faceapi";  // GANTI dengan nama database kamu

$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
