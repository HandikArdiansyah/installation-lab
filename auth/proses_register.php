<?php
include "../config/koneksi.php";

$nama  = trim($_POST['nama_lengkap']);
$nim   = trim($_POST['nim']);
$kelas = trim($_POST['kelas']);
$pass  = trim($_POST['password']);

if ($nama === '' || $nim === '' || $kelas === '' || $pass === '') {
    header("Location: register.php?error=1");
    exit;
}

if (!ctype_digit($nim)) {
    header("Location: register.php?error=1");
    exit;
}

// cek NIM
$cek = mysqli_query($conn, "SELECT id FROM users WHERE nim='$nim'");
if (mysqli_num_rows($cek) > 0) {
    header("Location: register.php?error=1");
    exit;
}

// hash password
$hash = password_hash($pass, PASSWORD_DEFAULT);

// simpan user
mysqli_query($conn, "
    INSERT INTO users (nama_lengkap, nim, kelas, password, role)
    VALUES ('$nama', '$nim', '$kelas', '$hash', 'mahasiswa')
");

header("Location: login.php");
exit;
