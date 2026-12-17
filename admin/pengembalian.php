<?php
include "../layout/header_admin.php";
include "../config/koneksi.php";

  $query = mysqli_query($conn, "SELECT p.id, u.nama_lengkap, a.nama_alat, d.jumlah, p.tanggal_pinjam, p.durasi
    FROM peminjaman p
    JOIN users u ON p.user_id = u.id
    JOIN detail_peminjaman d ON d.peminjaman_id = p.id
    JOIN alat a ON d.alat_id = a.id
    WHERE p.status = 'dipinjam'
    ORDER BY p.id DESC
  ");
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Pengembalian</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="container mt-4">
      <h3>Pengembalian Alat</h3>
      <table class="table table-bordered table-hover">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>Nama Mahasiswa</th>
            <th>Alat</th>
            <th>Jumlah</th>
            <th>Tgl Pinjam</th>
            <th>Durasi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($query) == 0): ?>
            <tr>
              <td colspan="6" class="text-center">Tidak ada alat yang sedang dipinjam</td>
            </tr>
          <?php endif; ?>
          <?php $no=1; while ($row = mysqli_fetch_assoc($query)): ?>
            <tr>
              <td><?= $no++; ?></td>
              <td><?= $row['nama_lengkap']; ?></td>
              <td><?= $row['nama_alat']; ?></td>
              <td><?= $row['jumlah']; ?></td>
              <td><?= $row['tanggal_pinjam']; ?></td>
              <td><?= $row['durasi']; ?></td>
              <td>
                <a href="pengembalian_proses.php?id=<?= $row['id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Yakin alat sudah dikembalikan?')">
                  Kembalikan
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php include "../layout/footer.php"; ?>
  </body>
</html>