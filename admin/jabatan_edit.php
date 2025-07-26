<?php
require_once(__DIR__ . '/../include/auth.php');
require __DIR__ . '/../include/database.php';
include(__DIR__ . '/../include/header.php');

// Ambil ID jabatan dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Ambil data jabatan lama
$result = mysqli_query($conn, "SELECT * FROM jabatan WHERE id = $id");

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<div class='alert alert-danger'>ID jabatan tidak ditemukan.</div>";
    exit;
}

$jabatan = mysqli_fetch_assoc($result);

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_jabatan = mysqli_real_escape_string($conn, $_POST['nama_jabatan']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $update = mysqli_query($conn, "UPDATE jabatan SET nama_jabatan='$nama_jabatan', deskripsi='$deskripsi' WHERE id = $id");

    if ($update) {
        echo "<script>alert('Data jabatan berhasil diupdate!'); window.location.href='jabatan.php';</script>";
        exit;
    } else {
        echo "<div class='alert alert-danger'>Gagal mengupdate jabatan.</div>";
    }
}
?>

<div class="container mt-5">
    <h3>Edit Jabatan</h3>
    <form method="post">
        <div class="mb-3">
            <label>Nama Jabatan</label>
            <input type="text" name="nama_jabatan" class="form-control" value="<?= htmlspecialchars($jabatan['nama_jabatan']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required><?= htmlspecialchars($jabatan['deskripsi']) ?></textarea>
        </div>
        <button class="btn btn-success" type="submit">Update</button>
    </form>
</div>

<?php include(__DIR__ . '/../include/footer.php'); ?>
