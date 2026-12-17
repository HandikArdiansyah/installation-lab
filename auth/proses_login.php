<?php
session_start();
include "../config/koneksi.php";

$nim      = trim($_POST['nim']);
$password = trim($_POST['password']);

if ($nim === '' || $password === '') {
    header("Location: login.php?error=1");
    exit;
}

if (!ctype_digit($nim)) {
    header("Location: login.php?error=1");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM users WHERE nim='$nim'");
$user = mysqli_fetch_assoc($query);

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['login'] = true;
    $_SESSION['id']    = $user['id'];
    $_SESSION['nama']  = $user['nama_lengkap'];
    $_SESSION['nim']   = $user['nim'];
    $_SESSION['kelas'] = $user['kelas'];
    $_SESSION['role']  = $user['role'];

    if ($user['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../mahasiswa/dashboard.php");
    }
    exit;

} else {
    header("Location: login.php?error=1");
    exit;
}
