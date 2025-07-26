<?php
require_once 'include/header.php';
?>

<div class="container mt-4">
    <h2 class="text-center">Absensi Wajah</h2>
    
    <form id="absen-form">
        <div class="mb-3 text-center">
            <select name="jenis_absen" id="jenis_absen" class="form-select" required>
                <option value="masuk">Masuk</option>
                <option value="pulang">Pulang</option>
            </select>
        </div>

        <div class="text-center">
            <video id="video" width="320" height="240" autoplay muted></video>
        </div>

        <div class="text-center mt-3">
            <button type="button" id="scanWajah" class="btn btn-primary">Scan Wajah</button>
        </div>
    </form>

    <div id="hasil" class="text-center mt-3"></div>
</div>

<script src="assets/js/face-api.min.js"></script>
<script src="assets/js/face-absen.js"></script>

<?php require_once 'include/footer.php'; ?>
