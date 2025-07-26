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

<!-- Tambahkan Script jika dibutuhkan -->
<script type="text/javascript" src="../assets/js/Chart.min.js"></script>

<!-- Konten Utama -->
<div class="text-center mt-5">
    <h2>SELAMAT DATANG, <?php echo strtoupper($_SESSION['nama']); ?>!</h2>
    <!-- Jam realtime format Indonesia -->
    <p id="realtimeClock" class="mt-3 fs-5 fw-semibold text-secondary"></p>

    <!-- Tombol Absen -->
    <div class="d-flex justify-content-center gap-3 mt-4">
        <a href="presensi.php?tipe_absensi=Masuk" class="btn btn-lg btn-purple">
            <i class="fa fa-edit"></i> Absen Masuk
        </a>
        <a href="presensi.php?tipe_absensi=Pulang" class="btn btn-lg btn-info text-white">
            <i class="fa fa-edit"></i> Absen Pulang
        </a>
    </div>
</div>

<!-- Style custom tombol -->
<style>
    .btn-purple {
        background-color: #6f42c1;
        color: white;
    }

    .btn-purple:hover {
        background-color: #5a32a3;
        color: white;
    }
</style>

<!-- Script Realtime Clock Bahasa Indonesia -->
<script>
    const hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const bulanIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    function updateClock() {
        const now = new Date();
        const hari = hariIndo[now.getDay()];
        const tanggal = now.getDate();
        const bulan = bulanIndo[now.getMonth()];
        const tahun = now.getFullYear();
        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');

        const waktuIndonesia = `${hari}, ${tanggal} ${bulan} ${tahun} ${jam}:${menit}:${detik}`;
        document.getElementById('realtimeClock').textContent = waktuIndonesia;
    }

    setInterval(updateClock, 1000);
    updateClock();
</script>

<?php
require __DIR__ . '../../include/footer.php';
?>
