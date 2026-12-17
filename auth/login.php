<!DOCTYPE html>
<html>
  <head>
    <title>Login - Installation Lab</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh">
    <div class="card shadow" style="width: 350px;">
      <div class="card-body">
        <h4 class="text-center mb-4">Login Mahasiswa</h4>
        <?php if (isset($_GET['error'])): ?>
          <div class="alert alert-danger text-center">
            NIM atau Password salah
          </div>
        <?php endif; ?>
        <form method="POST" action="proses_login.php">
          <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" name="nim" class="form-control" required inputmode="numeric" pattern="[0-9]+" maxlength="10" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-primary w-100">Login</button>
        </form>
        <div class="text-center mt-3">
          <small>Belum punya akun?
            <a href="register.php">Daftar</a>
          </small>
        </div>
      </div>
    </div>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
