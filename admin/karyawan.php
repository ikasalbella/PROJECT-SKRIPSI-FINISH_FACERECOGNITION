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
$xcrud->table('karyawan');
$xcrud->table_name('Data Karyawan');
$xcrud->change_type('foto', 'image');
$xcrud->relation('id_shift', 'shift', 'id_shift', 'nama_shift');
$xcrud->unset_view();
$xcrud->unset_csv();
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