<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
include "../config/koneksi.php";

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM alat WHERE id=$id");

header("Location: alat.php");
exit;
?>
