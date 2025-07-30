<?php
$title = 'Admin';
require __DIR__ . '/../include/header.php';

// cek akses level
if ($_SESSION['akses_level'] !== 'admin') {
    header('Location:../login.php');
    exit;
}
?>

<!-- ✅ Tambahan CSS agar tabel terlihat kotak dan modern -->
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

    .xcrud img {
        max-width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 50%;
    }

    .xcrud h2 {
        display: none;
    }

    .xcrud .xcrud-action-btn {
        margin: 2px;
    }
</style>

<div class="container-fluid">
    <h3 class="my-3">Data Karyawan</h3>

    <?php
    $xcrud->table('karyawan');
    $xcrud->change_type('foto', 'image', '', array('width' => 60, 'height' => 60));
    $xcrud->relation('id_shift', 'shift', 'id_shift', 'nama_shift');
    $xcrud->relation('id_jabatan', 'jabatan', 'id_jabatan', 'nama_jabatan');

    // Custom label for columns
    $xcrud->label(array(
        'nama'           => 'Data Karyawan',
        'email'          => 'Email',
        'no_hp'          => 'Hp',
        'alamat'         => 'Alamat',
        'tempat_lahir'   => 'Tempat Lahir',
        'tanggal_lahir'  => 'Tanggal Lahir',
        'password'       => 'Password',
        'id_shift'       => 'Id Shift',
        'foto'           => 'Foto'
    ));

    // Remove unnecessary elements
    $xcrud->unset_view();
    $xcrud->unset_csv();
    $xcrud->unset_limitlist();
    $xcrud->unset_print();
    $xcrud->unset_sortable();
    $xcrud->hide_button('save_new');
    $xcrud->hide_button('save_edit');

    // Render Xcrud output
    $output = $xcrud->render();

    // Replace "#" column with serial number (without "#" sign)
    $output = str_replace('<th>#</th>', '<th>No</th>', $output);
    $output = preg_replace_callback('/<td>#<\/td>/', function ($matches) {
        static $no = 1; // Start numbering from 1
        return '<td>' . $no++ . '</td>'; // Increment the number
    }, $output);

    // Display the rendered Xcrud with customized numbering
    echo '<div class="xcrud-container">';
    echo $output;
    echo '</div>';
    ?>
</div>

<?php
require __DIR__ . '/../include/footer.php';
?>