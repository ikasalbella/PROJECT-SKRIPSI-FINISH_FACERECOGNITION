<?php
require __DIR__ . '../../include/database.php';
session_start();

// Fungsi perhitungan jarak (dalam meter)
function haversineDistance($lat1, $lon1, $lat2, $lon2) {
    $earthRadius = 6371000; // meter
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2) * sin($dLat/2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon/2) * sin($dLon/2);
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $earthRadius * $c;
}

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

    // Lokasi pusat absensi (lokasi kantor)
    $centerLat = -6.200000;
    $centerLon = 106.816666;
    $maxDistance = 100; // meter

    // Hitung jarak dari user ke lokasi kantor
    $distance = haversineDistance($latitude, $longitude, $centerLat, $centerLon);

    if ($distance > $maxDistance) {
        $_SESSION['pesan'] = "❌ Gagal absensi! Anda berada di luar area yang diizinkan (" . round($distance) . " meter).";
        header("Location: index.php");
        exit();
    }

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
