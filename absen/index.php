<?php
session_start();
require __DIR__ . '/../include/header.php';

// Cek login (boleh admin atau karyawan)
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit();
}

// (Opsional) Batasi: kalau akses_level = admin, boleh; atau kalau khusus karyawan, cek value lain.
?>

<div class="container py-4">
    <h2 class="text-center mb-3">Absensi Wajah</h2>

    <form id="absenForm" method="POST" action="proses_absen.php">
        <div class="text-center mb-3">
            <video id="video" width="320" height="240" autoplay muted style="border:3px solid #365885; border-radius:12px;"></video>
        </div>

        <div class="text-center mb-3">
            <select name="jenis_absen" required class="form-select" style="max-width:240px; margin:0 auto;">
                <option value="">Pilih Jenis Absen</option>
                <option value="Masuk">Masuk</option>
                <option value="Pulang">Pulang</option>
            </select>
        </div>

        <input type="hidden" name="face_descriptor" id="face_descriptor">
        <input type="hidden" name="waktu_client" id="waktu_client">

        <div class="text-center">
            <button type="button" id="btnSubmit" class="btn btn-primary" disabled onclick="cekLokasiSebelumAbsen()">Absen Sekarang</button>
</div>

        <div id="statusBox" class="mt-3 text-center" style="font-weight:600;"></div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/face-api.js"></script>
<script>
const video = document.getElementById('video');
const statusBox = document.getElementById('statusBox');
const btnSubmit = document.getElementById('btnSubmit');

Promise.all([
    faceapi.nets.tinyFaceDetector.loadFromUri('../models'),
    faceapi.nets.faceLandmark68Net.loadFromUri('../models'),
    faceapi.nets.faceRecognitionNet.loadFromUri('../models')
]).then(startVideo).catch(e => {
    statusBox.innerHTML = "Gagal load model.";
    console.error(e);
});

function startVideo() {
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => {
            video.srcObject = stream;
            statusBox.innerHTML = "Kamera aktif. Arahkan wajah.";
        })
        .catch(err => {
            statusBox.innerHTML = "Izin kamera ditolak.";
            console.error(err);
        });
}

video.addEventListener('play', async () => {
    // Buat canvas overlay (opsional)
    const canvas = faceapi.createCanvasFromMedia(video);
    canvas.style.position = 'absolute';
    canvas.style.left = video.offsetLeft + "px";
    canvas.style.top = video.offsetTop + "px";
    video.parentNode.appendChild(canvas);

    const displaySize = { width: video.width, height: video.height };
    faceapi.matchDimensions(canvas, displaySize);

    // Load daftar wajah (nanti kita ganti supaya dinamis)
    const labeledDescriptors = await loadLabeledImages();
    const faceMatcher = new faceapi.FaceMatcher(labeledDescriptors, 0.55); // makin kecil = lebih ketat

    const interval = setInterval(async () => {
        const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions())
            .withFaceLandmarks().withFaceDescriptors();

        const resized = faceapi.resizeResults(detections, displaySize);
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0,0,canvas.width,canvas.height);
        faceapi.draw.drawDetections(canvas, resized);

        if (detections.length > 0) {
            const bestMatch = faceMatcher.findBestMatch(detections[0].descriptor);
            if (bestMatch.label !== 'unknown') {
                statusBox.innerHTML = "✅ Wajah dikenali: " + bestMatch.label;
                // Simpan descriptor ke hidden (serialisasi)
                document.getElementById('face_descriptor').value = Array.from(detections[0].descriptor).join(',');
                document.getElementById('waktu_client').value = new Date().toISOString();
                btnSubmit.disabled = false;
                btnSubmit.innerText = "Absen Sekarang";
                clearInterval(interval);
            } else {
                statusBox.innerHTML = "❌ Wajah tidak dikenali";
            }
        } else {
            statusBox.innerHTML = "Mencari wajah...";
        }
    }, 1000);
});

async function loadLabeledImages() {
    // SEMENTARA: ambil satu foto sesuai nama user login
    const labels = ['<?= isset($_SESSION["nama"]) ? addslashes($_SESSION["nama"]) : "User" ?>'];
    return Promise.all(
        labels.map(async label => {
            try {
                const img = await faceapi.fetchImage('../wajah/' + label + '.jpg');
                const det = await faceapi.detectSingleFace(img).withFaceLandmarks().withFaceDescriptor();
                if (!det) throw new Error("Deteksi gagal untuk " + label);
                return new faceapi.LabeledFaceDescriptors(label, [det.descriptor]);
            } catch (e) {
                console.error(e);
                return new faceapi.LabeledFaceDescriptors(label, []);
            }
        })
    );
}
</script>

<?php
// Ambil lokasi dari DB
include '../admin/database.php';
$result = mysqli_query($conn, "SELECT * FROM lokasi_kantor WHERE status = 'aktif' LIMIT 1");
$lokasi = mysqli_fetch_assoc($result);
?>

<script>
const kantorLat = <?= $lokasi['latitude'] ?>;
const kantorLng = <?= $lokasi['longitude'] ?>;
const radiusMeter = <?= $lokasi['radius'] ?>;
</script>

<script>
function getDistance(lat1, lon1, lat2, lon2) {
  const R = 6371e3; // meter
  const toRad = (deg) => deg * Math.PI / 180;
  const dLat = toRad(lat2 - lat1);
  const dLon = toRad(lon2 - lon1);

  const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
            Math.sin(dLon / 2) * Math.sin(dLon / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

  return R * c; // in meter
}

function cekLokasiSebelumAbsen() {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(position) {
      const userLat = position.coords.latitude;
      const userLng = position.coords.longitude;

      const jarak = getDistance(userLat, userLng, kantorLat, kantorLng);

      if (jarak <= radiusMeter) {
        // boleh absen
        document.getElementById("absenForm").submit();
      } else {
        alert("❌ Kamu berada di luar radius lokasi absen.");
      }
    }, function(error) {
      alert("❌ Gagal mengambil lokasi: " + error.message);
    });
  } else {
    alert("❌ Browser tidak mendukung Geolocation.");
  }
}

</script>


<?php require __DIR__ . '/../include/footer.php'; ?>
