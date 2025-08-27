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

<!-- Face API -->
<script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<!-- Leaflet Map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<?php
$karyawan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM karyawan WHERE id_karyawan = '$id_user' "));
$lokasi   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM lokasi_kantor LIMIT 1")); // perbaikan: hilangkan 'result:' yang salah
?>

<div class="container">
    <div class="row mb-4">
        <div class="col-lg-6 col-md-6">
            <div class="card card-primary">
                <div class="card-header">Absensi</div>
                <div class="card-body">
                    <div class="alert alert-danger">
                        Silahkan scan wajah anda. Pastikan <b>berkedip 2×</b> agar sistem yakin bahwa ini wajah live (bukan foto).
                    </div>

                    <!-- Video dan Canvas -->
                    <div style="position: relative;">
                        <video id="video" width="100%" height="400" autoplay muted playsinline></video>
                        <canvas id="overlay" style="position: absolute; top: 0; left: 0;"></canvas>
                        <div id="status" style="position:absolute;left:10px;bottom:10px;background:rgba(0,0,0,.6);color:#fff;padding:6px 10px;border-radius:8px;font-weight:600">
                            Memuat model...
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6">
            <div class="card card-primary">
                <div class="card-header">Lokasi</div>
                <div class="card-body"></div>
                <div id="map" style="height: 300px; margin-top: 20px;"></div>

            </div>
        </div>
    </div>
</div>

<script>
    const video  = document.getElementById('video');
    const canvas = document.getElementById('overlay');
    const statusEl = document.getElementById('status');

    // ---------------------------
    // Fungsi perhitungan jarak (dalam meter)
    // ---------------------------
    function getDistanceFromLatLonInMetersHaversine(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) ** 2 +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLon / 2) ** 2;
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    // ---------------------------
    // Map Leaflet
    // ---------------------------
    const map = L.map('map').setView([-6.2, 106.816666], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
    const marker = L.marker([-6.2, 106.816666]).addTo(map).bindPopup("Lokasi Anda").openPopup();

    if (navigator.geolocation) {
        navigator.geolocation.watchPosition(function (position) {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;
            marker.setLatLng([lat, lon]);
            map.setView([lat, lon], 17);
        }, function (err) {
            alert("❌ Tidak bisa mengakses lokasi: " + err.message);
        }, { enableHighAccuracy: true, maximumAge: 0 });
    } else {
        alert("Geolocation tidak didukung oleh browser.");
    }

    // ---------------------------
    // Kamera
    // ---------------------------
    async function startVideo() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: "user" }, audio: false
            });
            video.srcObject = stream;
        } catch (err) {
            alert("Tidak bisa akses kamera: " + err);
        }
    }

    // ---------------------------
    // EAR (Eye Aspect Ratio) & Blink
    // ---------------------------
    function euclidean(p1, p2) {
        const dx = p1.x - p2.x, dy = p1.y - p2.y;
        return Math.hypot(dx, dy);
    }
    function eyeAspectRatio(eye) {
        // eye = array 6 titik: [p1..p6] (sesuai 68 landmarks: kiri 36-41, kanan 42-47)
        const A = euclidean(eye[1], eye[5]); // p2-p6
        const B = euclidean(eye[2], eye[4]); // p3-p5
        const C = euclidean(eye[0], eye[3]); // p1-p4 (horizontal)
        return (A + B) / (2.0 * C);
    }

    // Parameter blink (silakan sesuaikan jika perlu)
    const EAR_THRESHOLD = 0.27;          // ambang tutup mata
    const MIN_CONSEC_FRAMES = 2;         // berapa frame berturut-turut EAR < ambang untuk dianggap kedipan
    const REQUIRED_BLINKS = 1;           // minimal 2 kedipan
    const LIVENESS_WINDOW_MS = 15000;    // harus terjadi dalam 15 detik

    let consecFramesBelow = 0;
    let blinkCount = 0;
    let firstBlinkTime = null;
    let livenessVerified = false;

    function resetLiveness() {
        consecFramesBelow = 0;
        blinkCount = 0;
        firstBlinkTime = null;
        livenessVerified = false;
    }

    function updateStatus(text, good=false) {
        statusEl.textContent = text;
        statusEl.style.background = good ? 'rgba(0,128,0,.75)' : 'rgba(0,0,0,.6)';
    }

    // ---------------------------
    // Face compare + liveness
    // ---------------------------
    async function runFaceCompare() {
        // Muat model
        await faceapi.nets.tinyFaceDetector.loadFromUri('models');
        await faceapi.nets.faceRecognitionNet.loadFromUri('models');
        await faceapi.nets.faceLandmark68Net.loadFromUri('models');

        updateStatus('Model siap. Memuat foto referensi...');

        const img = await faceapi.fetchImage('<?= '../uploads/' . $karyawan['foto'] ?>');
        const imgDescriptor = await faceapi
            .detectSingleFace(img, new faceapi.TinyFaceDetectorOptions())
            .withFaceLandmarks()
            .withFaceDescriptor();

        if (!imgDescriptor) {
            alert("Wajah tidak terdeteksi di foto yang tersimpan.");
            updateStatus('Wajah referensi tidak ditemukan.');
            return;
        }

        await startVideo();

        video.addEventListener('play', async () => {
            faceapi.matchDimensions(canvas, video);
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const ctx = canvas.getContext('2d');

            const labeledDescriptor = new faceapi.LabeledFaceDescriptors('Dikenal', [imgDescriptor.descriptor]);
            const matcher = new faceapi.FaceMatcher(labeledDescriptor, 0.75);

            resetLiveness();
            updateStatus('Arahkan wajah ke kamera dan berkedip 2×');

            // jalankan ~5×/detik (200ms) agar kedipan terdeteksi
            const interval = setInterval(async () => {
                const detections = await faceapi
                    .detectAllFaces(video, new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.5 }))
                    .withFaceLandmarks()
                    .withFaceDescriptors();

                // Resize hasil ke ukuran video
                const resized = faceapi.resizeResults(detections, { width: video.videoWidth, height: video.videoHeight });

                // Bersihkan & gambar overlay
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                faceapi.draw.drawDetections(canvas, resized);
                faceapi.draw.drawFaceLandmarks(canvas, resized);

                if (resized.length === 0) {
                    updateStatus('Wajah tidak terlihat. Dekatkan/posisikan ulang.');
                    return;
                }

                // Ambil wajah terdekat kamera (index 0 sudah cukup)
                const det = resized[0];
                const bestMatch = matcher.findBestMatch(det.descriptor);
                const box = det.detection.box;
                const confidence = det.detection.score;

                // Tampilkan teks info
                ctx.font = '16px Arial';
                ctx.fillStyle = 'red';
                ctx.fillText(`Confidence: ${(confidence * 100).toFixed(1)}%`, box.x, box.y - 12);
                ctx.fillText(`Match: ${bestMatch.label} (dist ${bestMatch.distance.toFixed(3)})`, box.x, box.y + box.height + 18);

                // -----------------------
                // Hitung EAR untuk kedua mata (landmark 68 titik)
                // -----------------------
                const landmarks = det.landmarks;
                const leftEye  = landmarks.getLeftEye();  // 6 titik
                const rightEye = landmarks.getRightEye(); // 6 titik
                const earLeft  = eyeAspectRatio(leftEye);
                const earRight = eyeAspectRatio(rightEye);
                const ear = (earLeft + earRight) / 2;

                // tampilkan EAR
                ctx.fillText(`EAR: ${ear.toFixed(3)} | Kedipan: ${blinkCount}/${REQUIRED_BLINKS}`, box.x, box.y + box.height + 36);

                // Deteksi kedipan
                const now = Date.now();
                if (ear < EAR_THRESHOLD) {
                    consecFramesBelow++;
                } else {
                    if (consecFramesBelow >= MIN_CONSEC_FRAMES) {
                        // satu kedipan valid
                        blinkCount++;
                        if (!firstBlinkTime) firstBlinkTime = now;
                    }
                    consecFramesBelow = 0;
                }

                // Cek window waktu liveness
                if (firstBlinkTime && now - firstBlinkTime > LIVENESS_WINDOW_MS) {
                    // waktu habis, reset agar user ulangi
                    resetLiveness();
                    updateStatus('Silakan berkedip 2× lagi (waktu habis).');
                }

                if (!livenessVerified && blinkCount >= REQUIRED_BLINKS) {
                    livenessVerified = true;
                    updateStatus('Liveness OK ✅, menunggu pencocokan wajah...', true);
                }

                // Jika cocok & liveness OK → proses geolokasi & redirect
                if (livenessVerified && bestMatch.label === 'Dikenal') {
                    clearInterval(interval);
                    updateStatus('Wajah cocok & live. Mengecek lokasi...', true);

                    navigator.geolocation.getCurrentPosition(function (position) {
                        const userLat = position.coords.latitude;
                        const userLon = position.coords.longitude;

                        const centerLat = <?= $lokasi ? (float)$lokasi['latitude'] : 0 ?>;
                        const centerLon = <?= $lokasi ? (float)$lokasi['longitude'] : 0 ?>;
                        const maxDistance = 100; // meter

                        const jarak = getDistanceFromLatLonInMetersHaversine(userLat, userLon, centerLat, centerLon);

                        if (jarak > maxDistance) {
                            alert(`❌ Gagal absen! Anda berada di luar area absensi (${Math.round(jarak)} meter)`);
                            updateStatus('Di luar area absensi.');
                            resetLiveness();
                        } else {
                            const now = new Date();
                            const tanggal = now.toISOString().split('T')[0];
                            const jam = now.getHours().toString().padStart(2, '0');
                            const menit = now.getMinutes().toString().padStart(2, '0');
                            const detik = now.getSeconds().toString().padStart(2, '0');
                            const tanggal_absensi = `${tanggal} ${jam}:${menit}:${detik}`;

                            const id_karyawan = '<?= $karyawan['id_karyawan'] ?>';
                            const tipe_absensi = '<?= $tipe_absensi ?>';

                            // Redirect submit
                            window.location.href = `set_kehadiran.php?id_karyawan=${id_karyawan}&tanggal_absensi=${tanggal_absensi}&tipe_absensi=${tipe_absensi}&latitude=${userLat}&longitude=${userLon}`;
                        }

                    }, function (error) {
                        alert("❌ Gagal ambil lokasi: " + error.message);
                        updateStatus('Gagal ambil lokasi.');
                        resetLiveness();
                    });
                }

            }, 200); // 200 ms
        });
    }

    window.addEventListener('DOMContentLoaded', runFaceCompare);
</script>

<?php require __DIR__ . '../../include/footer.php'; ?>
