<?php
$title = 'Admin';
require __DIR__ . '/../include/header.php';

// cek akses level
if ($_SESSION['akses_level'] !== 'admin') {
    header('Location:../login.php');
    exit;
}

?>

<?php
$xcrud->table('absensi');
$xcrud->table_name('Data Absensi');
$xcrud->relation('id_karyawan', 'karyawan', 'id_karyawan', 'nama');


$xcrud->unset_view();
// $xcrud->unset_csv();
$xcrud->unset_limitlist();
// $xcrud->unset_numbers();
// $xcrud->unset_pagination();
$xcrud->unset_print();
$xcrud->unset_sortable();
$xcrud->hide_button('save_new');
$xcrud->hide_button('save_edit');


echo $xcrud->render();
?>

<?php
require __DIR__ . '/../include/footer.php';
?>