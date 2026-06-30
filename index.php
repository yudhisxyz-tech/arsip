<?php
session_start();
// Kalau sudah login, langsung ke admin
if (isset($_SESSION['username'])) {
  header('location: admin.php');
  exit;
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Savedoc - Login</title>

  <!-- Bootstrap CSS dulu -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS setelah Bootstrap biar tidak di-override -->
  <link href="assets/css/label.css" rel="stylesheet">

  <style>
    body {
      background-color: #1F1D1D !important;
    }

    .bd-placeholder-img {
      font-size: 1.125rem;
      text-anchor: middle;
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
    }

    @media (min-width: 768px) {
      .bd-placeholder-img-lg {
        font-size: 3.5rem;
      }
    }
  </style>
</head>

<body style="background-color: #f5f5f5 !important;">
  <form class="form-signin" method="post" action="cek_login.php">
    <div class="text-center mb-4">
      <img class="mb-4" src="assets/logo.png" alt="" width="150" height="150">
      <h1 class="h3 mb-3 font-weight-normal">Login Savedoc</h1>
      <p>Masukkan Username dan Password anda terlebih dahulu.</p>
    </div>

    <div class="form-label-group">
      <input type="text" id="username" name="username" class="form-control" placeholder="Username" required autofocus>
      <label for="username">Username</label>
    </div>

    <div class="form-label-group" style="position: relative;">
      <input type="password" id="password" name="password" class="form-control" placeholder="Password" required
        style="padding-right: 40px;">
      <label for="password">Password</label>

      <span id="iconMata" onclick="togglePassword()" style="position: absolute; 
                 right: 10px; 
                 top: 35%; 
                 cursor: pointer; 
                 font-size: 18px;
                 user-select: none;">
        👁️
      </span>
    </div>

    <script>
      function togglePassword() {
        var input = document.getElementById('password');
        var icon = document.getElementById('iconMata');

        if (input.type === 'password') {
          input.type = 'text';
          icon.innerHTML = '🙈';
        } else {
          input.type = 'password';
          icon.innerHTML = '👁️';
        }
      }
    </script>

    <center>
      <p>Haraf isi username dan password dengan benar.</p>
    </center>

    <button class="btn btn-lg btn-primary btn-block" type="submit">Sign in</button>

    <a href="register.php" class="btn btn-lg btn-outline-secondary btn-block">Belum punya akun? Daftar</a>

    <center>
      <p class="text-muted" style="font-size: 15px;">
        ⚠️ Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol agar akun Anda lebih aman dari ancaman
        peretasan. Minimal 8 karakter. Jangan gunakan kata sandi yang sama dengan akun lain.
      </p>
    </center>

    <p class="mt-5 mb-3 text-muted text-center">&copy; 2026 - <?= date('Y') ?> Yudhistira</p>
  </form>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>