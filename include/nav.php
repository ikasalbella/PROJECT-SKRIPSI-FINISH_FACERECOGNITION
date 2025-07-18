<nav class="navbar navbar-expand-sm bg-light navbar-light mb-4 border-bottom">
    <div class="container">
        <a class="navbar-brand"
            href="/">
            <img src="/assets/images/logo.png" height="50px">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="collapsibleNavbar">
            <ul class="navbar-nav me-auto">
                <?php if ($_SESSION['akses_level'] == 'admin'): ?>
                    <li class="nav-item"><a href="index.php" class="nav-link"><span class="fa fa-star"></span> Dashboard</a>
                    </li>
                    <li class="nav-item"><a href="karyawan.php" class="nav-link"><span class="fa fa-list"></span> Karyawan</a></li>
                    <li class="nav-item"><a href="shift.php" class="nav-link"><span class="fa fa-list"></span> Shift</a></li>
                    <li class="nav-item"><a href="absensi.php" class="nav-link"><span class="fa fa-star"></span> Absensi</a></li>
                <?php endif ?>

            </ul>
            <ul class="navbar-nav">

                <li class="nav-item">
                    <a href="#" class="nav-link"><span class="fa fa-user"></span> <?php echo $_SESSION['nama'] ?>
                        <span class="text-muted">(<?php echo $_SESSION['akses_level'] ?>)</span>
                    </a>
                </li>
                <li class="nav-item"><a href="../logout.php" onclick="return confirm('Are you sure?')" class="nav-link">
                        <span class="fa fa-sign-out"></span> Logout</a>
                </li>
            </ul>

        </div>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-12">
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