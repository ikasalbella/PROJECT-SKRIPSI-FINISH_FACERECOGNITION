<?php
require __DIR__ . '../../include/database.php';
session_start();


// Cek apakah semua parameter tersedia
if (
    isset($_GET['id_karyawan']) &&
    isset($_GET['tanggal_absensi']) &&
    isset($_GET['tipe_absensi']) &&
    isset($_GET['latitude']) &&
    isset($_GET['longitude'])
) {
    // Ambil dan sanitasi parameter
    $id_karyawan = mysqli_real_escape_string($conn, $_GET['id_karyawan']);
    $tanggal_absensi = mysqli_real_escape_string($conn, $_GET['tanggal_absensi']);
    $tipe_absensi = mysqli_real_escape_string($conn, $_GET['tipe_absensi']);
    $latitude = floatval($_GET['latitude']);
    $longitude = floatval($_GET['longitude']);

    // Simpan data ke database
    $query = "INSERT INTO absensi (tipe_absensi, id_karyawan, tanggal_absensi, latitude, longitude) 
              VALUES ('$tipe_absensi', '$id_karyawan', '$tanggal_absensi', '$latitude', '$longitude')";

    if (mysqli_query($conn, $query)) {
        $_SESSION['pesan'] = "✅ Sukses Absensi!";
        header('Location: index.php');
        exit();
    } else {
        $_SESSION['pesan'] = "❌ Gagal menyimpan absensi: " . mysqli_error($conn);
        header('Location: index.php');
        exit();
    }
} else {
    $_SESSION['pesan'] = "❌ Parameter tidak lengkap.";
    header('Location: index.php');
    exit();
}
