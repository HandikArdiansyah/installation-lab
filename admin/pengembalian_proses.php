<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$id = $_GET['id'];

// ambil detail peminjaman
$detail = mysqli_fetch_assoc(mysqli_query($conn, "SELECT alat_id, jumlah FROM detail_peminjaman WHERE peminjaman_id = '$id'"));
$alat_id = $detail['alat_id'];
$jumlah  = $detail['jumlah'];

// tambah stok alat
mysqli_query($conn, "UPDATE alat SET jumlah = jumlah + $jumlah WHERE id = '$alat_id'");

// update status & tanggal kembali
mysqli_query($conn, "UPDATE peminjaman SET status = 'dikembalikan', tanggal_kembali = CURDATE() WHERE id = '$id'");
header("Location: pengembalian.php");
exit;
?>