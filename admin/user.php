<?php
$title = 'Admin';
require __DIR__ . '/../../include/header.php';

// cek akses level
if ($_SESSION['akses_level'] !== 'admin') {
    header('Location:../login.php');
    exit;
}

?>

<?php
$xcrud->table('user');
$xcrud->table_name('Data Admin');

$xcrud->change_type('password', 'password', 'sha1', array('maxlength' => 100, 'placeholder' => 'Masukan password'));
$xcrud->change_type('foto', 'image');
$xcrud->change_type('akses_level', 'select', '', 'admin,user,interviewer');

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
require __DIR__ . '/../../include/footer.php';
?>