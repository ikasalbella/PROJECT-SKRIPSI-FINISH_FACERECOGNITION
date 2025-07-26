<?php
require __DIR__ . '../../include/header.php';

// Cek akses admin
if ($_SESSION['akses_level'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil data lokasi dari database (cuma 1 lokasi disimpan)
$lokasi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM lokasi_kantor LIMIT 1"));

// Jika form disubmit
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_lokasi'];
    $lat = $_POST['latitude'];
    $lon = $_POST['longitude'];
    $radius = $_POST['radius'];

    $cek = mysqli_query($conn, "SELECT * FROM lokasi_kantor");
    if (mysqli_num_rows($cek) > 0) {
        // update
        mysqli_query($conn, "UPDATE lokasi_kantor SET nama_lokasi='$nama', latitude='$lat', longitude='$lon', radius='$radius'");
    } else {
        // insert
        mysqli_query($conn, "INSERT INTO lokasi_kantor (nama_lokasi, latitude, longitude, radius) VALUES ('$nama', '$lat', '$lon', '$radius')");
    }

    echo "<script>alert('Lokasi berhasil disimpan'); window.location='lokasi_kantor.php';</script>";
}
?>

<div class="container mt-4">
    <h4 class="mb-4">📍 Pengaturan Lokasi Kantor</h4>
    <form method="post" class="card p-4 shadow-sm">
        <div class="form-group mb-3">
            <label>Nama Lokasi</label>
            <input type="text" name="nama_lokasi" class="form-control" value="<?= $lokasi['nama_lokasi'] ?? '' ?>" required>
        </div>
        <div class="form-group mb-3">
            <label>Latitude</label>
            <input type="text" name="latitude" class="form-control" value="<?= $lokasi['latitude'] ?? '' ?>" required>
        </div>
        <div class="form-group mb-3">
            <label>Longitude</label>
            <input type="text" name="longitude" class="form-control" value="<?= $lokasi['longitude'] ?? '' ?>" required>
        </div>
        <div class="form-group mb-3">
            <label>Radius (meter)</label>
            <input type="number" name="radius" class="form-control" value="<?= $lokasi['radius'] ?? '100' ?>" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan Lokasi</button>
    </form>

    <?php if ($lokasi): ?>
    <div class="card mt-4 p-3">
        <h5>📌 Lokasi Kantor Saat Ini</h5>
        <ul>
            <li><strong>Nama:</strong> <?= $lokasi['nama_lokasi'] ?></li>
            <li><strong>Latitude:</strong> <?= $lokasi['latitude'] ?></li>
            <li><strong>Longitude:</strong> <?= $lokasi['longitude'] ?></li>
            <li><strong>Radius:</strong> <?= $lokasi['radius'] ?> meter</li>
        </ul>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '../../include/footer.php'; ?>
