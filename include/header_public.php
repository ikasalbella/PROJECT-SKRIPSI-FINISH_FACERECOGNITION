<?php
session_start();
require __DIR__ . '/../include/database.php';
// query setting
$setting = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT * FROM setting LIMIT 1'));
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="noindex">
    <title>
        <?= $title ?? '' ?> | <?php echo $setting['deskripsi']; ?>
    </title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


    <!-- include libraries(jQuery, bootstrap) -->
    <link href="https://bootswatch.com/5/pulse/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css"
        integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/assets/css/custom.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<style type="text/css">
    body {
        background: #f5f9ff;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        font-family: 'Poppins', sans-serif;

    }

    main {
        flex: 1;
    }

    .container-form {
        max-width: 550px;
        margin-top: 150px;
        margin: auto;
        margin-top: 50px;
        background: white;
        padding: 10px;
        border-radius: 10px;
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    }
</style>

<body>
    <nav class="navbar navbar-expand-sm border-bottom bg-white">
        <div class="container">
            <a href="/"><img class="w3-padding" src="assets/images/logo-idcloudhost.png" style="width: 200px"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="collapsibleNavbar">
                <ul class="navbar-nav me-auto">

                </ul>
            </div>

<a href="/login.php" class="btn btn-success my-2 my-sm-0 d-none"><i class="fa fa-sign-in"></i> LOGIN</a>
        </div>
    </nav>