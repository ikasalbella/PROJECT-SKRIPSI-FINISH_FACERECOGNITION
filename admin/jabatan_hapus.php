<?php
require_once(__DIR__ . '/../include/auth.php');
require __DIR__ . '/../include/database.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "ID jabatan tidak ditemukan.";
    exit;
}

$id = intval($_GET['id']);

// Hapus dari tabel jabatan
$query = mysqli_query($conn, "DELETE FROM jabatan WHERE id = $id");

if ($query) {
    echo "<script>
        alert('Jabatan berhasil dihapus.');
        window.location.href = 'jabatan.php';
    </script>";
} else {
    echo "Gagal menghapus jabatan: " . mysqli_error($conn);
}
