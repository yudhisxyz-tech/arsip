<?php
session_start();
include "config/koneksi.php";

$username = mysqli_escape_string($koneksi, $_POST['username']);
$password = $_POST['password'];
$konfirmasi = $_POST['konfirmasi'];

// Cek password minimal 8 karakter
if (strlen($password) < 8) {
  echo "<script>
            alert('Password minimal 8 karakter!');
            window.history.back();
          </script>";
  exit;
}

// Cek password sama dengan konfirmasi
if ($password !== $konfirmasi) {
  echo "<script>
            alert('Password dan Konfirmasi Password tidak sama!');
            window.history.back();
          </script>";
  exit;
}

// Cek username sudah ada atau belum
$cek = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
  echo "<script>
            alert('Username sudah digunakan! Silakan pilih username lain.');
            window.history.back();
          </script>";
  exit;
}

// Hash password
$hash = password_hash($password, PASSWORD_BCRYPT);

// Simpan ke database
$simpan = mysqli_query($koneksi, "INSERT INTO tbl_user (username, password) 
                                   VALUES ('$username', '$hash')");

if ($simpan) {
  echo "<script>
            alert('Registrasi berhasil! Silakan login.');
            window.location.href='index.php';
          </script>";
} else {
  echo "<script>
            alert('Registrasi GAGAL! Coba lagi.');
            window.history.back();
          </script>";
}
?>