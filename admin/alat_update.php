<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$id          = $_POST['id'];
$nama_alat   = $_POST['nama_alat'];
$jumlah      = $_POST['jumlah'];
$kondisi     = $_POST['kondisi'];
$gambar_lama = $_POST['gambar_lama'];

if (!empty($_FILES['gambar']['name'])) {

    $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $nama_gambar = uniqid() . '.' . $ext;
    $path = "../uploads/alat/" . $nama_gambar;

    move_uploaded_file($_FILES['gambar']['tmp_name'], $path);

    // hapus gambar lama
    if ($gambar_lama && file_exists("../uploads/alat/" . $gambar_lama)) {
        unlink("../uploads/alat/" . $gambar_lama);
    }

} else {
    $nama_gambar = $gambar_lama;
}

mysqli_query($conn, "
  UPDATE alat SET
    nama_alat = '$nama_alat',
    jumlah = $jumlah,
    kondisi = '$kondisi',
    gambar = '$nama_gambar'
  WHERE id = $id
");

header("Location: alat.php");
exit;
