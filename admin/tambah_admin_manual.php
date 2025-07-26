<?php
include '../include/database.php';


// Data admin baru
$nama = "Admin 2";
$username = "admin new";
$email = "admin2@cloud.com";
$telepon = "081234567890";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$akses = "admin";
$jk = "P";
$alamat = "Kantor Pusat";
$foto = "12307.jpg";

// Cek apakah username sudah dipakai
$cek = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");
if (mysqli_num_rows($cek) > 0) {
    echo "❌ Username sudah digunakan!";
} else {
    $query = mysqli_query($conn, "INSERT INTO user 
    (nama_user, username, email, telp, password, akses_level, jenis_kelamin, alamat, foto)
    VALUES 
    ('$nama', '$username', '$email', '$telepon', '$password', '$akses', '$jk', '$alamat', '$foto')");

    if ($query) {
        echo "✅ Admin berhasil ditambahkan!";
    } else {
        echo "❌ Gagal menambahkan admin.";
    }
}
?>
