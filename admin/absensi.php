<?php
$title = 'Admin';
require __DIR__ . '/../include/header.php';

// Cek akses level
if ($_SESSION['akses_level'] !== 'admin') {
    header('Location:../login.php');
    exit;
}
?>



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

<?php
require __DIR__ . '/../include/footer.php';
?>