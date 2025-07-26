<?php
require __DIR__ . '/../include/auth.php';
require __DIR__ . '/../include/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_jabatan'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query($conn, "INSERT INTO jabatan (nama_jabatan, deskripsi) VALUES ('$nama', '$deskripsi')");
    header('Location: jabatan.php');
    exit;
}
?>

<?php include __DIR__ . '/../include/header.php'; ?>
<div class="container mt-4">
    <h2>Tambah Jabatan</h2>
    <form method="post">
        <div class="mb-3">
            <label>Nama Jabatan</label>
            <input type="text" name="nama_jabatan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control"></textarea>
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="jabatan.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<?php include __DIR__ . '/../include/footer.php';
 ?>
