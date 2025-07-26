<?php
require_once(__DIR__ . '/../include/auth.php');
require __DIR__ . '/../include/database.php';
include(__DIR__ . '/../include/header.php');

$title = 'Data Jabatan';

$data = mysqli_query($conn, "SELECT * FROM jabatan");
?>

<!-- ✅ Tambahan CSS agar tabel terlihat kotak dan modern -->
<style>
    .container-fluid {
        background: #f8f9fa;
    }

    /* Tabel untuk Data Jabatan */
    .table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .table th, .table td {
        padding: 15px;
        text-align: center;
        border: 1px solid #dee2e6;
    }

    /* Header tabel dengan background biru */
    .table th {
        background-color: #007bff;
        color: white;
        font-size: 16px;
        font-weight: bold;
    }

    /* Styling untuk cell tabel */
    .table td {
        background-color: #f8f9fa;
    }

    /* Row hover effect */
    .table tr:hover {
        background-color: #e9ecef;
    }

    /* Styling tombol actions */
    .btn-warning {
        background-color: #ffc107;
        border-color: #ffc107;
    }

    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
    }

    /* Styling tombol tambah dan download */
    .btn-primary {
        background-color: #6f42c1;
        border-color: #6f42c1;
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
    }

    .btn-sm {
        padding: 5px 10px;
        font-size: 14px;
        border-radius: 5px;
    }
</style>

<div class="container-fluid">
    <h3 class="my-3">Data Jabatan</h3>
    <a href="jabatan_tambah.php" class="btn btn-primary mb-3">+ Tambah Jabatan</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Jabatan</th>
                <th>Deskripsi</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($d = mysqli_fetch_assoc($data)) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($d['nama_jabatan']); ?></td>
                    <td><?= htmlspecialchars($d['deskripsi']); ?></td>
                    <td>
                        <a href="jabatan_edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="jabatan_hapus.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href="export_absensi.php" class="btn btn-success">
        <i class="fa fa-download"></i> Download Absensi
    </a>
</div>

<?php include(__DIR__ . '/../include/footer.php'); ?>
