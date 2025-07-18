<?php
require __DIR__ . '../../include/database.php';

// Cek apakah semua parameter tersedia
if (
    isset($_GET['id_karyawan']) &&
    isset($_GET['tanggal_absensi']) &&
    isset($_GET['tipe_absensi'])
) {
    // Ambil dan sanitasi parameter
    $id_karyawan = mysqli_real_escape_string($conn, $_GET['id_karyawan']);
    $tanggal_absensi = mysqli_real_escape_string($conn, $_GET['tanggal_absensi']);
    $tipe_absensi = mysqli_real_escape_string($conn, $_GET['tipe_absensi']);

    // Query update
    $query = "INSERT INTO absensi (tipe_absensi, id_karyawan, tanggal_absensi) 
          VALUES ('$tipe_absensi', '$id_karyawan', '$tanggal_absensi')";

    if (mysqli_query($conn, $query)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Data absensi berhasil diperbarui.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal memperbarui data: ' . mysqli_error($conn)
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Parameter id_karyawan, tanggal_absensi, dan tipe_absensi harus disediakan.'
    ]);
}
session_start();
$_SESSION['pesan'] = 'Sukses Absensi';
header('Location:index.php');
