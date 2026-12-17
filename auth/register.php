<!DOCTYPE html>
<html>
  <head>
    <title>Registrasi Mahasiswa</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh">
    <div class="card shadow" style="width: 400px;">
      <div class="card-body">
        <h4 class="text-center mb-4">Registrasi Mahasiswa</h4>
        <?php if (isset($_GET['error'])): ?>
          <div class="alert alert-danger text-center">
            NIM sudah terdaftar
          </div>
        <?php endif; ?>
        <form method="POST" action="proses_register.php">
          <div class="mb-2">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" required>
          </div>
          <div class="mb-2">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" required inputmode="numeric" pattern="[0-9]+" maxlength="10" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
          </div>
          <div class="mb-2">
            <label>Kelas</label>
            <select name="kelas" class="form-select" required>
              <option value="" disabled selected>Pilih Kelas</option>
              <option value="1 Teknik Mesin">1 Teknik Mesin</option>
              <option value="2 Teknik Mesin">2 Teknik Mesin</option>
              <option value="3 Teknik Mesin">3 Teknik Mesin</option>
              <option value="1 Teknik Elektronika">1 Teknik Elektronika</option>
              <option value="2 Teknik Elektronika">2 Teknik Elektronika</option>
              <option value="3 Teknik Elektronika">3 Teknik Elektronika</option>
              <option value="1 Teknologi Industri">1 Teknologi Industri</option>
              <option value="2 Teknologi Industri">2 Teknologi Industri</option>
              <option value="3 Teknologi Industri">3 Teknologi Industri</option>
              <option value="1 Teknologi Informasi">1 Teknologi Informasi</option>
              <option value="2 Teknologi Informasi">2 Teknologi Informasi</option>
              <option value="3 Teknologi Informasi">3 Teknologi Informasi</option>
            </select>
          </div>
          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-success w-100">Daftar</button>
        </form>
        <div class="text-center mt-3">
          <small>Sudah punya akun?
            <a href="login.php">Login</a>
          </small>
        </div>
      </div>
    </div>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
