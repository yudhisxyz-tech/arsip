<?php
session_start();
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
    <title>Savedoc - Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/label.css" rel="stylesheet">
</head>

<body>
    <form class="form-signin" method="post" action="cek_register.php">
        <div class="text-center mb-4">
            <img class="mb-4" src="assets/logo.png" alt="" width="150" height="150">
            <h1 class="h3 mb-3 font-weight-normal">Daftar Akun Savedoc</h1>
            <p>Isi form berikut untuk membuat akun baru.</p>
        </div>

        <div class="form-label-group">
            <input type="text" id="username" name="username" class="form-control" placeholder="Username" required
                autofocus>
            <label for="username">Username</label>
        </div>

        <div class="form-label-group" style="position: relative;">
            <input type="password" id="password" name="password" class="form-control" placeholder="Password" required
                style="padding-right: 40px;">
            <label for="password">Password</label>
            <span id="iconMata" onclick="togglePassword()" style="position: absolute; 
                 right: 10px; top: 35%; cursor: pointer; 
                 font-size: 18px; user-select: none;">👁️</span>
        </div>

        <div class="form-label-group" style="position: relative;">
            <input type="password" id="konfirmasi" name="konfirmasi" class="form-control"
                placeholder="Konfirmasi Password" required minlength="8" style="padding-right: 40px;">
            <label for="konfirmasi">Konfirmasi Password</label>
            <span id="iconMata2" onclick="togglePassword2()" style="position: absolute; 
                 right: 10px; top: 35%; cursor: pointer; 
                 font-size: 18px; user-select: none;">👁️</span>
        </div>

        <script>
            function togglePassword() {
                var input = document.getElementById('password');
                var icon = document.getElementById('iconMata');
                if (input.type === 'password') {
                    input.type = 'text'; icon.innerHTML = '🙈';
                } else {
                    input.type = 'password'; icon.innerHTML = '👁️';
                }
            }
            function togglePassword2() {
                var input = document.getElementById('konfirmasi');
                var icon = document.getElementById('iconMata2');
                if (input.type === 'password') {
                    input.type = 'text'; icon.innerHTML = '🙈';
                } else {
                    input.type = 'password'; icon.innerHTML = '👁️';
                }
            }
        </script>

        <center><p>Gunakan username dan password yang mudah diingat namun sulit ditebak.</p></center>


        <button class="btn btn-lg btn-success btn-block" type="submit">Daftar</button>
        <a href="index.php" class="btn btn-lg btn-secondary btn-block">Sudah punya akun? Login</a>
        <p class="mt-5 mb-3 text-muted text-center">&copy; 2026 - <?= date('Y') ?> Yudhistira</p>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>