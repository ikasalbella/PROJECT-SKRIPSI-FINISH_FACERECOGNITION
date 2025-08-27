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

     // ✅ Ambil data shift karyawan
    $sqlShift = "SELECT s.mulai_shift, s.selesai_shift 
                 FROM karyawan k 
                 JOIN shift s ON k.id_shift = s.id_shift 
                 WHERE k.id_karyawan = '$id_karyawan'";
    $resultShift = mysqli_query($conn, $sqlShift);
    $shift = mysqli_fetch_assoc($resultShift);

    if (!$shift) {
        $_SESSION['pesan'] = "❌ Shift karyawan tidak ditemukan.";
        header("Location: index.php");
        exit();
    }

    $now = date("H:i:s");
    $mulai_shift = $shift['mulai_shift'];
    $selesai_shift = $shift['selesai_shift'];

    // ✅ Cek apakah waktu sekarang sesuai shift
    $valid = false;
    if ($mulai_shift < $selesai_shift) {
        // Shift normal (contoh: 07:00 - 15:00)
        if ($now >= $mulai_shift && $now <= $selesai_shift) {
            $valid = true;
        }
    } else {
        // Shift malam (contoh: 23:00 - 07:00, melewati tengah malam)
        if ($now >= $mulai_shift || $now <= $selesai_shift) {
            $valid = true;
        }
    }

    if (!$valid) {
        $_SESSION['pesan'] = "❌ Gagal absensi! Anda di luar jam shift ($mulai_shift - $selesai_shift).";
        header("Location: index.php");
        exit();
    }

    
    // Lokasi pusat absensi (lokasi kantor)
    $centerLat =-6.9052817;
    $centerLon =106.8729345;
    $maxDistance = 20000; // meter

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
