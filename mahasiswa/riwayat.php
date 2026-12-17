<?php
include "../config/koneksi.php";
include "../layout/header_mahasiswa.php";
include "../helpers/status_helper.php";
  $user_id = $_SESSION['id'];
  $query = mysqli_query($conn, "SELECT p.id, a.nama_alat, d.jumlah, p.tanggal_pinjam, p.durasi, p.status, p.alasan
  FROM peminjaman p
  JOIN detail_peminjaman d ON d.peminjaman_id = p.id
  JOIN alat a ON d.alat_id = a.id
  WHERE p.user_id = {$_SESSION['id']}
  ORDER BY p.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  </head>
  <body>
    <div class="container mt-4">
      <h3>Riwayat Peminjaman Saya</h3>
      <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>Alat</th>
            <th>Jumlah</th>
            <th>Tgl Pinjam</th>
            <th>Durasi</th>
            <th>Perkiraan Kembali</th>
            <th>Status</th>
            <th>Alasan</th>
          </tr>
        <tbody>
          <?php $no = 1; ?>
          <?php while ($row = mysqli_fetch_assoc($query)): ?>
          <?php $tgl_kembali = date('Y-m-d', strtotime($row['tanggal_pinjam'].' +'.$row['durasi'].' days')); ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_alat']; ?></td>
            <td><?= $row['jumlah']; ?></td>
            <td><?= $row['tanggal_pinjam']; ?></td>
            <td><?= $row['durasi']; ?> Jam</td>
            <td><?= $tgl_kembali; ?></td>
            <td><span class="badge bg-<?= badgeStatus($row['status']); ?>"><?= $row['status']; ?></span></td>
            <td><small><?= nl2br($row['alasan']); ?></small></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <?php include "../layout/footer.php"; ?>
  </body>
</html>
