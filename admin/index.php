<?php
session_start();
require_once '../include/database.php'; // Pastikan path ini sesuai

include '../include/header.php';
?>

<div class="row text-center mb-4">
    <?php
    // Query data
    $jumlahKaryawan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM karyawan"));
    $jumlahShift    = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM shift"));
    $absensiHariIni = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM absensi WHERE DATE(tanggal_absensi) = CURDATE()"));
    ?>

    <!-- Data Karyawan -->
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <img src="../assets/images/karyawan1.png" width="50" class="mb-2" alt="Icon Karyawan">
                <h4><?= $jumlahKaryawan ?></h4>
                <p class="mb-0">Data Karyawan</p>
            </div>
        </div>
    </div>

    <!-- Shift -->
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <img src="../assets/images/shift1.png" width="50" class="mb-2" alt="Icon Shift">
                <h4><?= $jumlahShift ?></h4>
                <p class="mb-0">Shift</p>
            </div>
        </div>
    </div>

    <!-- Absensi Hari Ini -->
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <img src="../assets/images/absensi1.png" width="50" class="mb-2" alt="Icon Absensi">
                <h4><?= $absensiHariIni ?></h4>
                <p class="mb-0">Absensi Hari Ini</p>
            </div>
        </div>
    </div>
</div>

<!-- Waktu -->
<div class="row">
    <div class="col-lg-12 text-center">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 id="clock" class="mb-0"></h4>
                <p>Current Date & Time</p>
            </div>
        </div>
    </div>
</div>

<!-- Script Jam -->
<script>
    function updateClock() {
        const now = new Date();
        const formatted = now.getFullYear() + "-" +
            String(now.getMonth() + 1).padStart(2, '0') + "-" +
            String(now.getDate()).padStart(2, '0') + " " +
            String(now.getHours()).padStart(2, '0') + ":" +
            String(now.getMinutes()).padStart(2, '0') + ":" +
            String(now.getSeconds()).padStart(2, '0');
        document.getElementById('clock').innerText = formatted;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

<!-- Menambahkan Script Face API JS -->
<script defer src="../assets/face-api.js/face-api.min.js"></script>

<script>
    async function loadModels() {
        await faceapi.nets.ssdMobilenetv1.loadFromUri('../models'); // Ganti dengan path models yang sesuai
        await faceapi.nets.faceLandmark68Net.loadFromUri('../models');
        await faceapi.nets.faceRecognitionNet.loadFromUri('../models');

        startVideo(); // Mulai video setelah model dimuat
    }

    async function startVideo() {
        const stream = await navigator.mediaDevices.getUserMedia({
            video: {}
        });
        inputVideo.srcObject = stream;
        inputVideo.onloadeddata = () => {
            setInterval(detectFace, 100); // Deteksi wajah setiap 100ms
        };
    }

    async function detectFace() {
        const detections = await faceapi.detectAllFaces(inputVideo)
            .withFaceLandmarks()
            .withFaceDescriptors();

        const faceDescriptors = detections.map(d => d.descriptor);

        sendFaceDescriptorToServer(faceDescriptors);
    }

    async function sendFaceDescriptorToServer(faceDescriptors) {
        const response = await fetch('proses_absensi.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                faceDescriptors: faceDescriptors
            })
        });

        const result = await response.json();
        if (result.status === 'success') {
            alert('Absen berhasil');
        } else {
            alert('Wajah tidak terdeteksi atau tidak cocok');
        }
    }

    loadModels(); // Memulai video dan model setelah halaman dimuat
</script>

<!-- Video dan Canvas untuk Deteksi Wajah -->
<video id="inputVideo" width="720" height="560" autoplay muted></video>
<canvas id="overlay" width="720" height="560"></canvas>

<?php include '../include/footer.php'; ?>