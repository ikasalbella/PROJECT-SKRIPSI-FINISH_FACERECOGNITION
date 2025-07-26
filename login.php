<?php
ob_start();
$title = 'Login';
require __DIR__ . '/include/header_public.php';

if (isset($_SESSION['akses_level'])) {
    if ($_SESSION['akses_level'] == 'admin') {
        header("Location: admin/index.php");
        exit;
    }
    if ($_SESSION['akses_level'] == 'karyawan') {
        header("Location: karyawan/index.php");
        exit;
    }
}

if (isset($_POST['submit'])) {
    $user = mysqli_real_escape_string($conn, $_POST["user"]);
    $raw_pass = $_POST['pass'];

    // Admin login
    $stmt = mysqli_prepare($conn, "SELECT * FROM user WHERE username = ? OR email = ?");
    mysqli_stmt_bind_param($stmt, "ss", $user, $user);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    // Karyawan login
    $stmt2 = mysqli_prepare($conn, "SELECT * FROM karyawan WHERE email = ? AND password = ?");
    mysqli_stmt_bind_param($stmt2, "ss", $user, $raw_pass);
    mysqli_stmt_execute($stmt2);
    $result2 = mysqli_stmt_get_result($stmt2);
    $row2 = mysqli_fetch_assoc($result2);

    if ($row && password_verify($raw_pass, $row['password'])) {
        $_SESSION['username'] = $user;
        $_SESSION['id_user'] = $row['id_user'];
        $_SESSION['foto'] = $row['foto'];
        $_SESSION['nama'] = $row['nama_user'];
        $_SESSION['akses_level'] = $row['akses_level'];
        $_SESSION['pesan'] = 'Selamat Datang ' . $row['nama_user'] . '!';
        header("Location: admin/index.php");
        exit;
    } elseif ($row2) {
        $_SESSION['username'] = $user;
        $_SESSION['id_user'] = $row2['id_karyawan'];
        $_SESSION['nama'] = $row2['nama'];
        $_SESSION['akses_level'] = 'karyawan';
        $_SESSION['pesan'] = 'Selamat Datang ' . $row2['nama'] . '!';
        header("Location: karyawan/index.php");
        exit;
    } else {
        $_SESSION['error'] = 'Username atau password salah';
        header("Location: login.php");
        exit;
    }
}
?>

<div class="login-wrapper d-flex align-items-center justify-content-center">
    <div class="login-card shadow-lg">
        <div class="text-center mb-4">
            <img src="assets/images/logo-idcloudhost.png" alt="Logo" style="max-height: 60px;">
        </div>

        <?php if (!empty($_SESSION['sukses'])): ?>
            <div class="alert alert-success shadow-sm"><?php echo htmlspecialchars($_SESSION['sukses']); ?></div>
            <?php $_SESSION['sukses'] = ''; ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger shadow-sm"><?php echo htmlspecialchars($_SESSION['error']); ?></div>
            <?php $_SESSION['error'] = ''; ?>
        <?php endif; ?>

        <form method="post">
            <div class="form-group mb-3">
                <label class="fw-semibold">Username / Email</label>
                <input type="text" name="user" class="form-control input-modern" placeholder="Masukkan Username atau Email" required>
            </div>
            <div class="form-group mb-4">
                <label class="fw-semibold">Password</label>
                <input type="password" name="pass" class="form-control input-modern" placeholder="Masukkan Password" required>
            </div>
            <button type="submit" name="submit" class="btn btn-login w-100 fw-bold">
                <i class="fa fa-sign-in"></i> Login
            </button>
        </form>
    </div>
</div>

<style>
html, body {
    margin: 0;
    padding: 0;
    min-height: 100%;
    background: linear-gradient(-45deg, #1d2b64, #f8cdda, #1d2b64, #f8cdda);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
}

@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.login-wrapper {
    min-height: calc(100vh - 140px); /* tinggi dikurangi navbar dan footer */
    width: 100%;
    padding: 2rem;
}

.login-card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    padding: 2rem;
    border-radius: 1rem;
    max-width: 400px;
    width: 100%;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.login-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}

.input-modern {
    border-radius: 50px;
    padding: 0.75rem 1rem;
    border: 1px solid #ccc;
    transition: all 0.3s ease;
}
.input-modern:focus {
    border-color: #007bff;
    box-shadow: 0 0 8px rgba(0, 123, 255, 0.3);
}

.btn-login {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    padding: 0.75rem;
    border-radius: 50px;
    border: none;
    transition: all 0.3s ease;
}
.btn-login:hover {
    background: linear-gradient(135deg, #0056b3, #003d80);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 86, 179, 0.3);
}
</style>

<?php
require __DIR__ . '/include/footer_public.php';
ob_end_flush();
?>
