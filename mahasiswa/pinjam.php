<?php
include "../layout/header_mahasiswa.php";
include "../config/koneksi.php";
  $alat_id = $_GET['alat_id'] ?? null;

  $alat = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM alat WHERE id = '$alat_id'")
  );
  if (!$alat) {
    echo "<div class='container mt-4 alert alert-danger'>Alat tidak ditemukan</div>";
    exit;
  }
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Alat</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  </head>
  <body>
    <div class="container mt-4">
      <h3>Form Peminjaman Alat</h3>
      <div class="row">
        <div class="col-md-4">
          <img src="../uploads/alat/<?= $alat['gambar']; ?>" class="img-fluid rounded shadow">
        </div>
        <div class="col-md-8">
          <form method="POST">
            <div class="mb-2">
              <label>Nama</label>
              <input type="text" class="form-control" value="<?= $_SESSION['nama']; ?>" readonly>
            </div>
            <div class="mb-2">
              <label>Kelas</label>
              <input type="text" class="form-control" value="<?= $_SESSION['kelas']; ?>" readonly>
            </div>
            <div class="mb-2">
              <label>Jumlah</label>
              <input type="number" name="jumlah" min="1" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Durasi Peminjaman (Jam)</label>
              <select name="durasi" class="form-select" required>
                <option value="">-- Pilih Durasi --</option>
                <option value="1">1 Jam</option>
                <option value="2">2 Jam</option>
                <option value="3">3 Jam</option>
                <option value="4">4 Jam</option>
                <option value="5">5 Jam</option>
                <option value="6">6 Jam</option>
              </select>
              <small class="text-muted">
                Peminjaman tidak boleh melewati pukul 16:00
              </small>
            </div>
            <div class="mb-3">
              <label>Alasan Peminjaman</label>
              <textarea name="alasan" class="form-control" placeholder="Contoh: Praktikum jaringan komputer" required></textarea>
            </div>
            <button class="btn btn-primary w-100" name="pinjam">Ajukan Peminjaman</button>
          </form>
        </div>
      </div>
    </div>
    <?php
      if (isset($_POST['pinjam'])) {

        $user_id = $_SESSION['id'];
        $kelas   = $_SESSION['kelas'];
        $jumlah  = (int)$_POST['jumlah'];
        $durasi  = (int) $_POST['durasi'];
        $alasan  = $_POST['alasan'];
        $tanggal = date('Y-m-d');

        // cek jam kembali
    $jam_kembali = date('H:i', strtotime("+$durasi hours"));
    if ($jam_kembali > '16:00') {
        echo "<div class='alert alert-danger mt-3'>
                Peminjaman tidak boleh melewati pukul 16:00
              </div>";
        exit;
    }

    // cek stok alat
    $stok = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT jumlah FROM alat WHERE id = $alat_id")
    );

    if ($jumlah > $stok['jumlah']) {
        echo "<div class='alert alert-danger mt-3'>
                Stok tidak mencukupi. Sisa stok: {$stok['jumlah']}
              </div>";
        exit;
    }

    // simpan peminjaman
    mysqli_query($conn, "INSERT INTO peminjaman (user_id, tanggal_pinjam, durasi, alasan, status)
        VALUES ($user_id, '$tanggal', '$durasi', '$alasan', 'menunggu')");

    $peminjaman_id = mysqli_insert_id($conn);

    mysqli_query($conn, "INSERT INTO detail_peminjaman (peminjaman_id, alat_id, jumlah)
        VALUES ($peminjaman_id, $alat_id, $jumlah)");

    echo "<div class='alert alert-success mt-3'>
            Peminjaman berhasil diajukan
          </div>";
}
    ?>
  <?php include "../layout/footer.php"; ?>
  </body>
</html>