<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$id = $_GET['id'];

// pastikan hanya bisa menolak yang statusnya menunggu
$cek = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT status FROM peminjaman WHERE id = $id")
);

if ($cek && $cek['status'] == 'menunggu') {
    mysqli_query($conn, "UPDATE peminjaman SET status = 'ditolak' WHERE id = $id");
}
header("Location: peminjaman.php");
exit;
?>
