<?php
include "../layout/header_admin.php";
include "../config/koneksi.php";
include "../helpers/status_helper.php";

$query = mysqli_query($conn, "SELECT p.id, u.nama_lengkap, u.kelas, a.nama_alat, d.jumlah, p.tanggal_pinjam, p.durasi, p.alasan, p.status
  FROM peminjaman p
  JOIN users u ON p.user_id = u.id
  JOIN detail_peminjaman d ON d.peminjaman_id = p.id
  JOIN alat a ON d.alat_id = a.id
  ORDER BY p.id DESC
");

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Peminjaman</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <h2>Data Peminjaman Alat</h2>
    <table class="table table-bordered">
      <tr>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Alat</th>
        <th>Jumlah</th>
        <th>Tgl Pinjam</th>
        <th>Durasi</th>
        <th>Alasan</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
      <?php while ($row = mysqli_fetch_assoc($query)): ?>
      <tr>
        <td><?= $row['nama_lengkap']; ?></td>
        <td><?= $row['kelas']; ?></td>
        <td><?= $row['nama_alat']; ?></td>
        <td><?= $row['jumlah']; ?></td>
        <td><?= $row['tanggal_pinjam']; ?></td>
        <td><?= $row['durasi']; ?></td>
        <td>
          <small><?= $row['alasan']; ?></small>
        </td>
        <td>
          <span class="badge bg-<?= badgeStatus($row['status']); ?>">
          <?= $row['status']; ?>
          </span>
        </td>
        <td>
          <?php if ($row['status'] == 'menunggu'): ?>
          <a href="peminjaman_setujui.php?id=<?= $row['id']; ?>" 
            class="btn btn-success btn-sm">Setujui</a>
          <a href="peminjaman_tolak.php?id=<?= $row['id']; ?>" 
            class="btn btn-danger btn-sm">Tolak</a>
          <?php else: ?>
            -
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
    <?php include "../layout/footer.php"; ?>
  </body>
</html>
