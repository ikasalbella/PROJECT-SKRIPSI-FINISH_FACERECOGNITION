<?php
// Start output buffering
ob_start();
require __DIR__ . '../../include/header.php';
$id_user = $_SESSION['id_user'];
$tipe_absensi = $_GET['tipe_absensi'];
// cek akses level
if ($_SESSION['akses_level'] !== 'karyawan') {
    header("Location: index.php");
    exit;
}

// Output the buffered content
ob_end_flush();
?>
<script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>

<?php
$karyawan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM karyawan WHERE id_karyawan = '$id_user' "));

?>

<!-- end query -->
<!-- user -->
<div class="row mb-4">

    <div class="col-lg-6 col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                Absensi
            </div>
            <div class="card-body">

                <div class="alert alert-danger">
                    Silahkan scan wajah anda untuk bisa melakukan presensi
                </div>
                <video id="video" width="auto" height="400" autoplay muted></video>

                <script>
                    const video = document.getElementById('video');

                    async function startVideo() {
                        try {
                            const stream = await navigator.mediaDevices.getUserMedia({
                                video: {}
                            });
                            video.srcObject = stream;
                        } catch (err) {
                            alert("Tidak bisa akses kamera: " + err);
                        }
                    }

                    async function runFaceCompare() {
                        await faceapi.nets.tinyFaceDetector.loadFromUri('/models');
                        await faceapi.nets.faceRecognitionNet.loadFromUri('/models');
                        await faceapi.nets.faceLandmark68Net.loadFromUri('/models');

                        const img = await faceapi.fetchImage('<?= '../uploads/' . $karyawan['foto'] ?>');
                        const imgDescriptor = await faceapi
                            .detectSingleFace(img, new faceapi.TinyFaceDetectorOptions())
                            .withFaceLandmarks()
                            .withFaceDescriptor();

                        if (!imgDescriptor) {
                            alert("Wajah tidak terdeteksi di known.jpg");
                            return;
                        }

                        await startVideo();

                        video.addEventListener('play', async () => {
                            const labeledDescriptor = new faceapi.LabeledFaceDescriptors('Dikenal', [imgDescriptor.descriptor]);
                            const matcher = new faceapi.FaceMatcher(labeledDescriptor, 0.4);

                            const interval = setInterval(async () => {
                                const detection = await faceapi
                                    .detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
                                    .withFaceLandmarks()
                                    .withFaceDescriptor();

                                if (detection) {
                                    const result = matcher.findBestMatch(detection.descriptor);
                                    if (result.label === 'Dikenal') {
                                        alert("✅ Wajah cocok!");
                                        clearInterval(interval);

                                        // Ambil waktu saat ini dalam format YYYY-MM-DD HH:MM:SS
                                        const now = new Date();
                                        const tanggal = now.toISOString().split('T')[0]; // YYYY-MM-DD
                                        const jam = now.getHours().toString().padStart(2, '0');
                                        const menit = now.getMinutes().toString().padStart(2, '0');
                                        const detik = now.getSeconds().toString().padStart(2, '0');
                                        const tanggal_absensi = `${tanggal} ${jam}:${menit}:${detik}`; // YYYY-MM-DD HH:MM:SS


                                        // Asumsikan kamu sudah punya data berikut dari backend atau dari proses sebelumnya
                                        const id_karyawan = '<?= $karyawan['id_karyawan'] ?>'; // Ganti dengan ID sesungguhnya
                                        const tipe_absensi = '<?= $tipe_absensi ?>'; // atau 'Pulang' sesuai kebutuhan

                                        // Redirect dengan parameter ke PHP
                                        window.location.href = `set_kehadiran.php?id_karyawan=${id_karyawan}&tanggal_absensi=${tanggal_absensi}&tipe_absensi=${tipe_absensi}`;
                                    } else {
                                        alert("❌ Wajah tidak cocok!");
                                        clearInterval(interval);
                                    }
                                }

                            }, 1000);
                        });
                    }

                    window.addEventListener('DOMContentLoaded', runFaceCompare);
                </script>

            </div>
        </div>
    </div>

</div>

<?php
require __DIR__ . '../../include/footer.php';

?>