<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Tambah Alat</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <?php include "../layout/header_admin.php"; ?>
    <h3>Tambah Alat Laboratorium</h3>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Nama Alat</label>
        <input type="text" name="nama_alat" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Kondisi</label>
        <select name="kondisi" class="form-select">
          <option value="Baik">Baik</option>
          <option value="Rusak Ringan">Rusak Ringan</option>
          <option value="Rusak Berat">Rusak Berat</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Gambar Alat</label>
        <input type="file" name="gambar" class="form-control" accept="image/*">
        <small class="text-muted">Kosongkan jika tidak ada</small>
      </div>
      <button class="btn btn-primary" name="simpan">Simpan</button>
      <a href="alat.php" class="btn btn-secondary">Kembali</a>
    </form>
    <?php
    if (isset($_POST['simpan'])) {
      $nama    = $_POST['nama_alat'];
      $jumlah  = $_POST['jumlah'];
      $kondisi = $_POST['kondisi'];
      
      $gambar  = null;

      if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = uniqid() . "." . $ext;
        move_uploaded_file(
          $_FILES['gambar']['tmp_name'],
          "../uploads/alat/" . $gambar
        );
      }

    mysqli_query($conn,
      "INSERT INTO alat (nama_alat, jumlah, kondisi, gambar)
      VALUES ('$nama', '$jumlah', '$kondisi', '$gambar')"
    );
    header("Location: alat.php");
    }
    ?>
    <?php include "../layout/footer.php"; ?>
  </body>
</html>