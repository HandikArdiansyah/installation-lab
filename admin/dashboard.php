<?php
include "../config/koneksi.php";

// total alat
$qAlat = mysqli_query($conn, "SELECT COUNT(*) AS total FROM alat");
$alat = mysqli_fetch_assoc($qAlat);

// alat dipinjam
$qDipinjam = mysqli_query($conn,
  "SELECT COUNT(*) AS total FROM peminjaman WHERE status='dipinjam'"
);
$dipinjam = mysqli_fetch_assoc($qDipinjam);

// pending
$qPending = mysqli_query($conn,
  "SELECT COUNT(*) AS total FROM peminjaman WHERE status='menunggu'"
);
$pending = mysqli_fetch_assoc($qPending);

// mahasiswa
$qMhs = mysqli_query($conn,
  "SELECT COUNT(*) AS total FROM users WHERE role='mahasiswa'"
);
$mhs = mysqli_fetch_assoc($qMhs);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <?php include "../layout/header_admin.php"; ?>
    <h2>Halaman Admin</h2>
    <p>Selamat datang, <?= $_SESSION['nama']; ?></p>
    <div class="row">
      <div class="col-md-3">
        <div class="card text-bg-primary mb-3">
          <div class="card-body">
            <h5>Total Alat</h5>
            <h2><?= $alat['total']; ?></h2>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-bg-warning mb-3">
          <div class="card-body">
            <h5>Dipinjam</h5>
            <h2><?= $dipinjam['total']; ?></h2>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-bg-danger mb-3">
          <div class="card-body">
            <h5>Pending</h5>
            <h2><?= $pending['total']; ?></h2>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-bg-success mb-3">
          <div class="card-body">
            <h5>Mahasiswa</h5>
            <h2><?= $mhs['total']; ?></h2>
          </div>
        </div>
      </div>
    </div>
    <?php include "../layout/footer.php"; ?>
  </body>
</html>