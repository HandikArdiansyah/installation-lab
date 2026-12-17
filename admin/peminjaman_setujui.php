<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
include "../config/koneksi.php";

$id = $_GET['id'];

// ambil detail peminjaman
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT d.alat_id, d.jumlah FROM detail_peminjaman d WHERE d.peminjaman_id = $id"));
$alat_id = $data['alat_id'];
$jumlah  = $data['jumlah'];

// cek stok alat
$alat = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT jumlah FROM alat WHERE id = $alat_id")
);

if ($alat['jumlah'] >= $jumlah) {

    // kurangi stok
    mysqli_query($conn, "UPDATE alat SET jumlah = jumlah - $jumlah WHERE id = $alat_id");

    // update status peminjaman
    mysqli_query($conn, "UPDATE peminjaman SET status = 'dipinjam' WHERE id = $id");
    header("Location: peminjaman.php");
} else {
    echo "Stok alat tidak mencukupi.";
}
?>
