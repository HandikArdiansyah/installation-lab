<?php
include "../config/koneksi.php";

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM alat WHERE id = $id");
$alat = mysqli_fetch_assoc($query);

if (!$alat) {
    echo "Data alat tidak ditemukan";
    exit;
}
include "../layout/header_admin.php";
?>

<!DOCTYPE html>
<html>
  <head>
    <title>Edit Alat</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="container mt-4">
      <h3>Edit Alat</h3>
      <form action="alat_update.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $alat['id']; ?>">
        <input type="hidden" name="gambar_lama" value="<?= $alat['gambar']; ?>">
        <div class="mb-3">
          <label class="form-label">Nama Alat</label>
          <input type="text" name="nama_alat" class="form-control" value="<?= $alat['nama_alat']; ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Jumlah</label>
          <input type="number" name="jumlah" class="form-control" value="<?= $alat['jumlah']; ?>" required>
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
          <label class="form-label">Gambar Lama</label><br>
          <img src="../uploads/alat/<?= $alat['gambar']; ?>" width="150" class="img-thumbnail mb-2">
        </div>
        <div class="mb-3">
          <label class="form-label">Ganti Gambar (Opsional)</label>
          <input type="file" name="gambar" class="form-control">
        </div>
        <button class="btn btn-primary">Update</button>
          <a href="alat.php" class="btn btn-secondary">Batal</a>
      </form>
    </div>
    <?php include "../layout/footer.php"; ?>
  </body>
</html>