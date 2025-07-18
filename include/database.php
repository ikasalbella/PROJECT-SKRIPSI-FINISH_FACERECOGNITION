<?php
$host     = 'localhost';
$dbname   = 'faceapi';
$username = 'root';
$password = '';

// Membuat Koneksi
$conn = mysqli_connect($host, $username, $password, $dbname);

// mengecek Koneksi

if (!$conn) {
	die("Gagal Koneksi ke database" . mysqli_connect_error());
}
