<?php
include "../layout/header_mahasiswa.php";
include "../config/koneksi.php";
$alat = mysqli_query($conn, "SELECT * FROM alat ORDER BY nama_alat ASC");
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
      <h3 class="mb-4">Daftar Alat Lab Installasi</h3>
      <div class="row">
        <?php while ($a = mysqli_fetch_assoc($alat)) { ?>
        <div class="col-md-3 mb-4">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <img src="../uploads/alat/<?= $a['gambar']; ?>" class="card-img-top" style="width: 200px; justify-content: center; align-items: center; display: block; margin: 10px auto;">
            </div>
            <div class="card-footer">
              <h5 class="card-title"><?= $a['nama_alat']; ?></h5>
              <p class="mb-1">Stok:<strong><?= $a['jumlah']; ?></strong></p>
              <p class="mb-2">Kondisi:
                <span class="badge bg-secondary">
                  <?= $a['kondisi']; ?>
                </span>
              </p>
              <?php if ($a['jumlah'] > 0) { ?>
                <a href="pinjam.php?alat_id=<?= $a['id']; ?>" class="btn btn-primary w-100">Ajukan Pinjam</a>
              <?php } else { ?>
                <button class="btn btn-secondary w-100" disabled>Stok Habis</button>
              <?php } ?>
            </div>
          </div>
        </div>
      <?php } ?>
      </div>
    </div>
    <?php include "../layout/footer.php"; ?>
  </body>
</html>
