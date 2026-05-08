// cek_login.php
<?php
session_start();
include "config/koneksi.php";

@$username = mysqli_escape_string($koneksi, $_POST['username']);
@$password = $_POST['password'];

$login = mysqli_query($koneksi, "SELECT * FROM tbl_user 
                                 WHERE username='$username'");
$data = mysqli_fetch_array($login);

if ($data && password_verify($password, $data['password'])) {
    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['username'] = $data['username'];
    header('location: admin.php');
    exit;
} else {
    echo "<script>
            alert('Login GAGAL!, pastikan username dan password anda Benar');
            document.location='index.php';
          </script>";
}
?>