<?php
session_start();
require __DIR__ . '/../include/db.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit();
}

date_default_timezone_set('Asia/Jakarta');

$id_karyawan = $_SESSION['id_user'];
$jenis_absen = isset($_POST['jenis_absen']) ? strtolower($_POST['jenis_absen']) : '';
$descriptor = isset($_POST['face_descriptor']) ? $_POST['face_descriptor'] : '';
$tanggal_hari_ini = date('Y-m-d');
$waktu_absen = date('H:i:s');
$now = date('Y-m-d H:i:s');

if ($jenis_absen === '' || $descriptor === '') {
    die("❌ Data tidak lengkap.");
}

// 1️⃣ Cek apakah sudah absen jenis ini hari ini
$cek = mysqli_query($conn, "SELECT id_absensi FROM absensi 
    WHERE id_karyawan = '$id_karyawan' 
    AND tipe_absensi = '$jenis_absen' 
    AND DATE(tanggal_absensi) = '$tanggal_hari_ini'");

if (mysqli_num_rows($cek) > 0) {
    die("❌ Kamu sudah absen $jenis_absen hari ini.");
}

// 2️⃣ Ambil shift karyawan
$getShift = mysqli_query($conn, "SELECT s.jam_masuk, s.jam_pulang FROM users u 
    JOIN shift s ON u.id_shift = s.id_shift 
    WHERE u.id_user = '$id_karyawan'");

if (mysqli_num_rows($getShift) == 0) {
    die("❌ Shift tidak ditemukan.");
}

$dataShift = mysqli_fetch_assoc($getShift);
$jamMasuk = $dataShift['jam_masuk'];
$jamPulang = $dataShift['jam_pulang'];

// 3️⃣ Validasi waktu sesuai shift
$toleransiMasuk = date('H:i:s', strtotime($jamMasuk) + 30 * 60); // 30 menit toleransi

if ($jenis_absen === 'masuk' && $waktu_absen > $toleransiMasuk) {
    die("❌ Terlambat. Absen Masuk hanya sampai $toleransiMasuk");
}

if ($jenis_absen === 'pulang' && $waktu_absen < $jamPulang) {
    die("❌ Belum saatnya. Absen Pulang hanya setelah $jamPulang");
}

// 4️⃣ Simpan ke tabel absensi
$stmt = mysqli_prepare($conn, "INSERT INTO absensi (id_karyawan, tanggal_absensi, tipe_absensi) VALUES (?,?,?)");
mysqli_stmt_bind_param($stmt, 'iss', $id_karyawan, $now, $jenis_absen);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    echo "✅ Absen $jenis_absen berhasil.";
} else {
    echo "❌ Gagal menyimpan absen.";
}
