<?php
include "../config/koneksi.php";
include "../layout/header_mahasiswa.php";

$user_id = $_SESSION['id'];
// total peminjaman
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE user_id = '$user_id'"));

// sedang dipinjam
$dipinjam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE user_id = '$user_id' AND status = 'dipinjam'"));

// menunggu persetujuan
$menunggu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE user_id = '$user_id' AND status = 'menunggu'"));
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Halaman Mahasiswa</title>
        <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    </head>
    <body>
        <div class="container mt-4">
          <h3>Halaman Mahasiswa</h3>
          <p>Selamat datang, <strong><?= $_SESSION['nama']; ?></strong></p>
          <div class="row mt-4">
            <div class="col-lg-4 col-md-6 mb-3">
              <div class="card shadow-sm">
                <div class="card-body text-center">
                  <h5>Total Peminjaman</h5>
                  <h2><?= $total['total']; ?></h2>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-3">
              <div class="card shadow-sm">
                <div class="card-body text-center">
                  <h5>Sedang Dipinjam</h5>
                  <h2><?= $dipinjam['total']; ?></h2>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-3">
              <div class="card shadow-sm">
                <div class="card-body text-center">
                  <h5>Menunggu Persetujuan</h5>
                  <h2><?= $menunggu['total']; ?></h2>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row justify-content-center mt-4 mb-4">
          <div class="col-md-5 mb-3">
            <a href="alat.php" class="btn btn-primary w-100">
              Ajukan Peminjaman
            </a>
          </div>
          <div class="col-md-5 mb-3">
            <a href="riwayat.php" class="btn btn-secondary w-100">
              Riwayat Peminjaman
            </a>
          </div>
        </div>
      <?php include "../layout/footer.php"; ?>
    </body>
</html>