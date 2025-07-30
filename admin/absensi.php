<?php
$title = 'Admin';
require __DIR__ . '/../include/header.php';

// Cek akses level
if ($_SESSION['akses_level'] !== 'admin') {
    header('Location:../login.php');
    exit;
}
?>

<!-- ✅ Tambahan CSS untuk Desain Konsisten dengan Data Karyawan dan Data Shift -->
<style>
    .xcrud-container {
        background: #ffffff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin-top: 20px;
    }

    .xcrud .xcrud-list-container table {
        border-collapse: separate !important;
        border-spacing: 0 10px !important;
        width: 100% !important;
    }

    .xcrud .xcrud-list-container th {
        background-color: #0d6efd;
        /* Warna biru konsisten */
        color: white;
        text-align: center;
        padding: 12px;
        border-radius: 8px 8px 0 0;
    }

    .xcrud .xcrud-list-container td {
        background-color: #f8f9fa;
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #dee2e6;
        border-top: 1px solid #dee2e6;
    }

    .xcrud .xcrud-list-container tr {
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    .xcrud h2 {
        display: none;
    }

    .xcrud .xcrud-action-btn {
        margin: 2px;
    }

    /* Optional, untuk menambahkan padding di header */
    .xcrud .xcrud-list-container th,
    .xcrud .xcrud-list-container td {
        padding: 12px;
    }
</style>

<!-- Menyertakan Face API JS -->
<script defer src="../assets/face-api.js/face-api.min.js"></script>

<div class="container-fluid">
    <h3 class="my-3">Data Absensi</h3>

    <?php
    $xcrud->table('absensi');
    $xcrud->table_name('Data Absensi');
    $xcrud->relation('id_karyawan', 'karyawan', 'id_karyawan', 'nama'); // Menampilkan nama karyawan

    // Hapus tampilan yang tidak diperlukan
    // $xcrud->unset_view();
    // // $xcrud->unset_csv();
    // $xcrud->unset_limitlist();
    // $xcrud->unset_print();
    // $xcrud->unset_sortable();
    $xcrud->hide_button('save_new');
    $xcrud->hide_button('save_edit');

    // Menampilkan output Xcrud dan mengganti # menjadi nomor urut
    $output = $xcrud->render();

    // Gantikan # menjadi No di header dan nomor urut pada kolom
    $output = str_replace('<th>#</th>', '<th>No</th>', $output);
    $output = preg_replace_callback('/<td>#<\/td>/', function ($matches) {
        static $no = 1;
        return '<td>' . $no++ . '</td>'; // Menampilkan nomor urut
    }, $output);

    // Tampilkan output yang sudah dimodifikasi
    echo '<div class="xcrud-container">';
    echo $output;
    echo '</div>';
    ?>
</div>

<!-- Bagian Video dan Deteksi Wajah -->
<video id="inputVideo" width="720" height="560" autoplay muted></video>
<canvas id="overlay" width="720" height="560"></canvas>

<script>
    async function loadModels() {
        // Memuat model dari folder 'models'
        await faceapi.nets.ssdMobilenetv1.loadFromUri('../models');
        await faceapi.nets.faceLandmark68Net.loadFromUri('../models');
        await faceapi.nets.faceRecognitionNet.loadFromUri('../models');

        startVideo();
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

        const canvas = faceapi.createCanvasFromMedia(inputVideo);
        document.body.append(canvas);
        faceapi.matchDimensions(canvas, inputVideo);
        canvas.drawDetections(detections);
        canvas.drawFaceLandmarks(detections);
    }

    loadModels();
</script>

<?php
require __DIR__ . '/../include/footer.php';
?>