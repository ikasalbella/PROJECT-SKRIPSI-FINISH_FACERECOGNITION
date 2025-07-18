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
<script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>

<?php
$karyawan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM karyawan"));

print_r($karyawan);
die();
?>

<!-- end query -->
<!-- user -->
<div class="row mb-4">

    <div class="col-lg-4 col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                Absensi
            </div>
            <div class="card-body">

                <video id="video" width="640" height="480" autoplay muted></video>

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

                        const img = await faceapi.fetchImage('known.jpg');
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