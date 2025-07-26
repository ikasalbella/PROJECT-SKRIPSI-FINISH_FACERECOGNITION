<?php
// Start output buffering
ob_start();
require __DIR__ . '../../include/header.php';
$id_user = $_SESSION['id_user'];
$tipe_absensi = $_GET['tipe_absensi'];
if ($_SESSION['akses_level'] !== 'karyawan') {
    header("Location: index.php");
    exit;
}
ob_end_flush();
?>
<script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>

<?php
$karyawan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM karyawan WHERE id_karyawan = '$id_user' "));
?>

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

                    function getDistanceFromLatLonInMeters(lat1, lon1, lat2, lon2) {
                        const R = 6371000;
                        const dLat = (lat2 - lat1) * Math.PI / 180;
                        const dLon = (lon2 - lon1) * Math.PI / 180;
                        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                            Math.sin(dLon / 2) * Math.sin(dLon / 2);
                        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                        return R * c;
                    }

                    async function startVideo() {
                        try {
                            const stream = await navigator.mediaDevices.getUserMedia({ video: {} });
                            video.srcObject = stream;
                        } catch (err) {
                            alert("Tidak bisa akses kamera: " + err);
                        }
                    }

                    async function runFaceCompare() {
                        await faceapi.nets.tinyFaceDetector.loadFromUri('models');
                        await faceapi.nets.faceRecognitionNet.loadFromUri('models');
                        await faceapi.nets.faceLandmark68Net.loadFromUri('models');
                        await faceapi.nets.faceRecognitionNet.loadFromUri('models');
                        await faceapi.nets.faceLandmark68Net.loadFromUri('models');

                        const img = await faceapi.fetchImage('<?= '../uploads/' . $karyawan['foto'] ?>');
                        const imgDescriptor = await faceapi
                            .detectSingleFace(img, new faceapi.TinyFaceDetectorOptions())
                            .withFaceLandmarks()
                            .withFaceDescriptor();

                        if (!imgDescriptor) {
                            alert("Wajah tidak terdeteksi di foto yang tersimpan.");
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
                                        clearInterval(interval);

                                        navigator.geolocation.getCurrentPosition(function (position) {
                                            const userLat = position.coords.latitude;
                                            const userLon = position.coords.longitude;

                                            const centerLat = -6.200000; // lokasi kantor
                                            const centerLon = 106.816666;
                                            const maxDistance = 100;

                                            const distance = getDistanceFromLatLonInMeters(userLat, userLon, centerLat, centerLon);

                                            if (distance > maxDistance) {
                                                alert(`❌ Gagal absen! Anda berada di luar area absensi (${Math.round(distance)} meter)`);
                                            } else {
                                                const now = new Date();
                                                const tanggal = now.toISOString().split('T')[0];
                                                const jam = now.getHours().toString().padStart(2, '0');
                                                const menit = now.getMinutes().toString().padStart(2, '0');
                                                const detik = now.getSeconds().toString().padStart(2, '0');
                                                const tanggal_absensi = `${tanggal} ${jam}:${menit}:${detik}`;

                                                const id_karyawan = '<?= $karyawan['id_karyawan'] ?>';
                                                const tipe_absensi = '<?= $tipe_absensi ?>';

                                                // Kirim ke backend dengan lokasi
                                                window.location.href = `set_kehadiran.php?id_karyawan=${id_karyawan}&tanggal_absensi=${tanggal_absensi}&tipe_absensi=${tipe_absensi}&latitude=${userLat}&longitude=${userLon}`;
                                            }

                                        }, function (error) {
                                            alert("❌ Gagal ambil lokasi: " + error.message);
                                        });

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

<?php require __DIR__ . '../../include/footer.php'; ?>
