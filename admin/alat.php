<?php
include "../layout/header_admin.php";
include "../config/koneksi.php";
$query = mysqli_query($conn, "SELECT * FROM alat ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Alat</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  </head>
  <body>
    <div class="container mt-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Alat Lab Installasi</h3>
        <a href="alat_tambah.php" class="btn btn-primary">+ Tambah Alat</a>
      </div>
      <div class="row">
        <?php while ($row = mysqli_fetch_assoc($query)): ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
            <img
              src="../uploads/alat/<?= $row['gambar'] ?: 'default.png'; ?>"
              class="card-img-top"
              style="width: 200px; justify-content: center; align-items: center; display: block; margin: 10px auto;"
            >
            </div>
            <div class="card-footer bg-white">
              <h5 class="card-title"><?= $row['nama_alat']; ?></h5>
              <p class="card-text mb-1">
                <strong>Jumlah:</strong> <?= $row['jumlah']; ?>
              </p>
              <p class="card-text mb-1">
                <strong>Kondisi:</strong> <?= $row['kondisi']; ?>
              </p>
            </div>
            <div class="card-footer bg-white text-center">
              <a href="alat_edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil-square"></i>
              </a>
              <a href="alat_hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus alat ini?')">
                <i class="bi bi-trash"></i>
              </a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
    <?php include "../layout/footer.php"; ?>
  </body>
</html>
