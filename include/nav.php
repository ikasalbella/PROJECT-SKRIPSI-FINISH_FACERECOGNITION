<!-- Navbar Admin -->
<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand text-white d-flex align-items-center" href="/">
            <img src="../assets/images/idcloudhost.png" class="logo-navbar" alt="Logo">
        </a>

        <!-- Toggle (mobile) -->
        <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Isi Menu -->
        <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
            <!-- Menu kiri (Admin Only) -->
            <ul class="navbar-nav me-auto">
                <?php if (isset($_SESSION['akses_level']) && $_SESSION['akses_level'] === 'admin'): ?>
                    <li class="nav-item">
                        <a href="index.php" class="nav-link<?php echo $page_name == 'index.php' ? ' active text-white bg-primary rounded px-2' : ' text-white'; ?>">
                            <img src="../assets/images/home.png" alt="Dashboard" class="icon-navbar"> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="karyawan.php" class="nav-link<?php echo $page_name == 'karyawan.php' ? ' active text-white bg-primary rounded px-2' : ' text-white'; ?>">
                            <img src="../assets/images/karyawan.png" alt="Karyawan" class="icon-navbar"> Karyawan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="shift.php" class="nav-link<?php echo $page_name == 'shift.php' ? ' active text-white bg-primary rounded px-2' : ' text-white'; ?>">
                            <img src="../assets/images/shift.png" alt="Shift" class="icon-navbar"> Shift
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="absensi.php" class="nav-link<?php echo $page_name == 'absensi.php' ? ' active text-white bg-primary rounded px-2' : ' text-white'; ?>">
                            <img src="../assets/images/absensi.png" alt="Absensi" class="icon-navbar"> Absensi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="lokasi_kantor.php" class="nav-link<?php echo $page_name == 'lokasi_kantor.php' ? ' active text-white bg-primary rounded px-2' : ' text-white'; ?>">
                            <img src="../assets/images/lokasi.png" alt="Lokasi" class="icon-navbar"> Lokasi Kantor
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="jabatan.php" class="nav-link<?php echo $page_name == 'jabatan.php' ? ' active text-white bg-primary rounded px-2' : ' text-white'; ?>">
                            <img src="../assets/images/jabatan.png" alt="Jabatan" class="icon-navbar"> Data Jabatan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="setting.php" class="nav-link<?php echo $page_name == 'setting.php' ? ' active text-white bg-primary rounded px-2' : ' text-white'; ?>">
                            <i class="fa fa-gear"></i> Setting
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- Menu kanan -->
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-2">
                    <span class="nav-link text-white fw-semibold"><?php echo $_SESSION['nama']; ?></span>
                </li>
                <li class="nav-item">
                    <a href="../include/logout.php" class="btn btn-light btn-sm px-3 rounded-pill fw-bold">
                        LOGOUT
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>


<!-- notif pesan success -->
<?php if (!empty($_SESSION['pesan'])) { ?>
    <div class="alert alert-success">
        <i class="fa fa-check"></i>
        <?php echo $_SESSION['pesan']; ?>
        <?php $_SESSION['pesan'] = ''; ?>
    </div>
    <br>
<?php } ?>
<!-- end notif pesan success -->
<!-- notif pesan ewrror -->
<?php if (!empty($_SESSION['error'])) { ?>
    <div class="alert alert-danger">
        <i class="fa fa-check"></i>
        <?php echo $_SESSION['error']; ?>
        <?php $_SESSION['error'] = ''; ?>
    </div>
    <br>
<?php } ?>
<!-- end notif pesan ewrror -->

<!-- Tambahkan CSS -->
<style>
    .custom-navbar {
        background-color: #009cdc;
        border-bottom: 1px solid #dee2e6;
        height: 70px;
        display: flex;
        align-items: center;
    }

    .logo-navbar {
        width: 160px;
        height: auto;
        object-fit: contain;
    }

    .custom-toggler {
        border-color: white;
    }

    .nav-link.text-white {
        color: white !important;
    }

    /* Style ikon PNG */
    .icon-navbar {
        width: 20px;
        height: 20px;
        margin-right: 5px;
        vertical-align: middle;
    }
</style>