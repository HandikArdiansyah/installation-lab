<?php
session_start();
if ($_SESSION['role'] != 'mahasiswa') {
    header("Location: ../auth/login.php");
}
?>

<!DOCTYPE html>
<html>
  <head>
    <title>Installation Lab</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        Installation Lab
      </a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link" href="../<?= $_SESSION['role']; ?>/dashboard.php">
              Dashboard
            </a>
          </li>
        <?php if ($_SESSION['role'] == 'admin'): ?>
          <li class="nav-item">
            <a class="nav-link" href="../admin/alat.php">Manajemen Alat</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../admin/peminjaman.php">Peminjaman</a>
          </li>
        <?php endif; ?>
        <?php if ($_SESSION['role'] == 'mahasiswa'): ?>
          <li class="nav-item">
            <a class="nav-link" href="../mahasiswa/alat.php">Daftar Alat</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../mahasiswa/riwayat.php">Ajukan Peminjaman</a>
          </li>
        <?php endif; ?>
        </ul>
        <span class="navbar-text text-white me-3">
          <?= $_SESSION['nama']; ?> (<?= $_SESSION['role']; ?>)
        </span>
        <a href="../auth/logout.php" class="btn btn-sm btn-danger">
          Logout
        </a>
      </div>
    </div>
    </nav>
    <div class="container mt-4">
