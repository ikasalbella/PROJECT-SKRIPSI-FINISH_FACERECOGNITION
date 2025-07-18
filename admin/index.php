<?php
// Start output buffering
ob_start();
require __DIR__ . '../../include/header.php';
$id_user = $_SESSION['id_user'];
// cek akses level
if (!in_array($_SESSION['akses_level'], ['admin'])) {
    header('Location:../login.php');
    exit();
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

    <?php $karyawan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM karyawan ")); ?>

    <div class="col-lg-3 col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                <div class="d-flex justify-content-between" style="font-size: 50px">
                    <span class="fa fa-users me-2"></span>
                    <span style="">
                        <?php echo $karyawan ?>
                    </span>
                </div>
                <div>
                    <b>Karyawan</b>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                <div style="font-size: 25px;">
                    <?php echo date('Y-m-d H:i') ?>

                </div>
                <div><b>Current Date</b></div>

            </div>
        </div>
    </div>
</div>

<?p../hp
require __DIR__ . '../include/footer.php';

?>