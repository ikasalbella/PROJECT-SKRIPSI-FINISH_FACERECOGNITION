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
            <div class="card-header">Absensi</div>
            <div class="card-body">
                <div class="alert alert-danger">
                    Silahkan scan wajah anda untuk bisa melakukan presensi
                </div>
                <div style="position: relative;">
                    <video id="video" width="100%" height="400" autoplay muted></video>
                    <canvas id="overlay" style="position: absolute; top: 0; left: 0;"></canvas>
                </div>

                <script>
                    const video = document.getElementById('video');
                    const canvas = document.getElementById('overlay');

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
                            const stream = await navigator.mediaDevices.getUserMedia({
                                video: {}
                            });
                            video.srcObject = stream;
                        } catch (err) {
                            alert("Tidak bisa akses kamera: " + err);
                        }
                    }

                    async function runFaceCompare() {
                        await faceapi.nets.tinyFaceDetector.loadFromUri('models');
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
                            faceapi.matchDimensions(canvas, video);

                            const labeledDescriptor = new faceapi.LabeledFaceDescriptors('Dikenal', [imgDescriptor.descriptor]);
                            const matcher = new faceapi.FaceMatcher(labeledDescriptor, 0.4);

                            const interval = setInterval(async () => {
                                const detections = await faceapi
                                    .detectAllFaces(video, new faceapi.TinyFaceDetectorOptions())
                                    .withFaceLandmarks()
                                    .withFaceDescriptors();

                                const resizedDetections = faceapi.resizeResults(detections, {
                                    width: video.videoWidth,
                                    height: video.videoHeight
                                });

                                canvas.width = video.videoWidth;
                                canvas.height = video.videoHeight;
                                const ctx = canvas.getContext('2d');
                                ctx.clearRect(0, 0, canvas.width, canvas.height);

                                faceapi.draw.drawDetections(canvas, resizedDetections);
                                faceapi.draw.drawFaceLandmarks(canvas, resizedDetections);

                                if (resizedDetections.length > 0) {
                                    const detection = resizedDetections[0];
                                    const bestMatch = matcher.findBestMatch(detection.descriptor);
                                    const box = detection.detection.box;
                                    const confidence = detection.detection.score;

                                    // Tampilkan confidence score
                                    ctx.font = '16px Arial';
                                    ctx.fillStyle = 'red';
                                    ctx.fillText(`Confidence: ${(confidence * 100).toFixed(2)}%`, box.x, box.y - 10);

                                    if (bestMatch.label === 'Dikenal') {
                                        clearInterval(interval);
                                        navigator.geolocation.getCurrentPosition(function(position) {
                                            const userLat = position.coords.latitude;
                                            const userLon = position.coords.longitude;

                                            const centerLat = -6.200000; // Lokasi kantor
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

                                                // Kirim ke backend
                                                // window.location.href = `set_kehadiran.php?id_karyawan=${id_karyawan}&tanggal_absensi=${tanggal_absensi}&tipe_absensi=${tipe_absensi}&latitude=${userLat}&longitude=${userLon}`;
                                            }

                                        }, function(error) {
                                            alert("❌ Gagal ambil lokasi: " + error.message);
                                        });
                                    } else {
                                        console.log("❌ Wajah tidak cocok.");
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