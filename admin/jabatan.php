<?php
$title = 'Admin';
require __DIR__ . '/../include/header.php';

// cek akses level
if ($_SESSION['akses_level'] !== 'admin') {
    header('Location:../login.php');
    exit;
}
?>

<div class="container-fluid">
    <h3 class="my-3">Data Jabatan</h3>

    <?php
    $xcrud->table('jabatan');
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
    echo $output;
    ?>
</div>

<?php
require __DIR__ . '/../include/footer.php';
?>