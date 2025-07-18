<?php
ob_start();
$title = 'Login';
require __DIR__ . '/include/header_public.php';
// check login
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
?>
<div class="row my-5">
  <div class="col-md-4 mx-auto">
    <div class="card">

      <div class="card-body">
        <form method="post">
          <p class="text-center"><img class="w3-padding" src="/assets/images/logo.png" style="max-height: 70px"></p>
          <!-- notif pesan success -->
          <?php if (!empty($_SESSION['sukses'])): ?>
            <div class="alert alert-success">
              <i class="fa fa-check"></i>
              <?php echo htmlspecialchars($_SESSION['sukses']); ?>
              <?php $_SESSION['sukses'] = ''; ?>
            </div>
            <br>
          <?php endif ?>
          <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger">
              <i class="fa fa-times"></i>
              <?php echo htmlspecialchars($_SESSION['error']); ?>
              <?php $_SESSION['error'] = ''; ?>
            </div>
            <br>
          <?php endif ?>

          <?php
          if (isset($_POST['submit'])) {
            $user = mysqli_real_escape_string($conn, $_POST["user"]);
            $pass = mysqli_real_escape_string($conn, sha1($_POST['pass']));
            $pass2 = mysqli_real_escape_string($conn, $_POST['pass']);

            $stmt = mysqli_prepare($conn, "SELECT * FROM user WHERE username = ? AND password = ?");
            mysqli_stmt_bind_param($stmt, "ss", $user, $pass);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            $stmt2 = mysqli_prepare($conn, "SELECT * FROM karyawan WHERE email = ? AND password = ?");
            mysqli_stmt_bind_param($stmt2, "ss", $user, $pass2);
            mysqli_stmt_execute($stmt2);
            $result2 = mysqli_stmt_get_result($stmt2);



            $row = mysqli_fetch_assoc($result);
            $row2 = mysqli_fetch_assoc($result2);

            // cek di db user
            if (mysqli_num_rows($result) > 0) {
              $_SESSION['username'] = $user;
              $_SESSION['id_user'] = $row['id_user'];
              $_SESSION['foto'] = $row['foto'];
              $_SESSION['nama'] = $row['nama_user'];
              $_SESSION['akses_level'] = $row['akses_level'];
              $_SESSION['pesan'] = 'Selamat Datang ' . $row['nama_user'] . ' !';
              // Redirect user to login.php
              header("Location: login.php");
              exit;
            } elseif (mysqli_num_rows($result2) > 0) {
              $_SESSION['username'] = $user;
              $_SESSION['id_user'] = $row2['id_karyawan'];
              $_SESSION['nama'] = $row2['name'];
              $_SESSION['akses_level'] = 'karyawan';
              $_SESSION['pesan'] = 'Wellcome ' . $row2['name'] . ' !';
              // Redirect user to login.php
              header("Location: login.php");
              exit;
            } else {
              $_SESSION['error'] = 'username or password invalid';
              mysqli_close(mysql: $conn);
              header("Location: login.php");
              exit;
            }
          }
          ?>
          <div class="form-group">
            <label>Email</label>
            <input class="form-control" type="text" name="user" placeholder="Email" required>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input class="form-control" type="password" name="pass" placeholder="Password" required>
          </div>
          <div class="text-center">
            <button class="btn btn-primary btn-lg" type="submit" name="submit"><i class="fa fa-sign-in"></i>
              Login</button>
          </div>
          <hr class="mt-4">
          <a href="/" class="btn btn-outline-danger btn-sm">
            <i class="fa fa-arrow-left"></i> Back to home
          </a>

          <a href="reset_password.php" class="btn btn-outline-info btn-sm">
            <i class="fa fa-sign-in"></i> Forgot Password? Click Here
          </a>
        </form>
      </div>
    </div>
  </div>
</div>
<div style="margin-bottom:100px"></div>
<?php
require __DIR__ . '/include/footer_public.php';
ob_end_flush();
?>