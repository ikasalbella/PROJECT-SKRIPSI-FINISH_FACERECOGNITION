<?php
// Start output buffering
ob_start();
require __DIR__ . '../../include/header.php';
$id_user = $_SESSION['id_user'];
// cek akses level
if ($_SESSION['akses_level'] !== 'karyawan') {
    header("Location: index.php");
    exit;
}

// Output the buffered content
ob_end_flush();
?>
<script type="text/javascript" src="../assets/js/Chart.min.js"></script>

<?php
// $candidate = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM candidate"));
?>

<!-- end query -->
<!-- user -->
<div class="row mb-4">

    <div class="col-lg-3 col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                <div style="font-size: 25px;">
                    <?php echo date('Y-m-d H:i') ?>

                </div>
                <div>
                    <a href="presensi.php?tipe_absensi=Masuk" class="btn btn-primary mb-2"><i class="fa fa-edit"></i> Absen Masuk</a>
                    <a href="presensi.php?tipe_absensi=Pulang" class="btn btn-info"><i class="fa fa-edit"></i> Absen Pulang</a>

                </div>

            </div>
        </div>
    </div>

</div>

<?php
require __DIR__ . '../../include/footer.php';

?>