<?php
session_start();
// Mengatasi user login lewat link
if (empty($_SESSION['id_user']) || empty($_SESSION['username'])) {
  echo "<script>
            alert('Untuk mengakses website silahkan Login terlebih dahulu!');
            document.location='index.php';
          </script>";
  exit;
}
?>

<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">

  <title>Savedoc</title>
</head>

<body>
  <div class="p-3 mb-2 text-white" style="background-color: #1F1D1D" ; color: #FAF7F7>
    <!-- awal menu nav -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
      <div class="container">

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav mr-auto">
            <li class="nav-item active">
              <a class="nav-link" href="?" style="transition: opacity 0.3s ease;" onmouseover="this.style.opacity='0.5'"
                onmouseout="this.style.opacity='1'">Beranda <span class="sr-only">(current)</span></a>
            </li>

            <li class="nav-item active">
              <a class="nav-link" href="?halaman=departemen" style="transition: opacity 0.3s ease;"
                onmouseover="this.style.opacity='0.5'" onmouseout="this.style.opacity='1'">Data Departemen</a>
            </li>

            <li class="nav-item active">
              <a class="nav-link" href="?halaman=pengirim_surat" style="transition: opacity 0.3s ease;"
                onmouseover="this.style.opacity='0.5'" onmouseout="this.style.opacity='1'">Data Pengirim Surat</a>
            </li>

            <li class="nav-item active">
              <a class="nav-link" href="?halaman=arsip_surat" style="transition: opacity 0.3s ease;"
                onmouseover="this.style.opacity='0.5'" onmouseout="this.style.opacity='1'">Arsip Surat</a>
            </li>
          </ul>

          <form class="form-inline my-2 my-lg-0" method="GET" action="">
            <input type="hidden" name="halaman" value="arsip_surat">
            <input class="form-control mr-0" type="search" name="cari" placeholder="Cari File..."
              value="<?= @$_GET['cari'] ?>" style="width: 180px; 
                  border: 2px solid #ccc; 
                  border-radius: 20px 0 0 20px; 
                  background-color: white; 
                  color: #333;
                  outline: none;">
            <button type="submit" style="border: 2px solid #28a745; 
                   border-radius: 0 20px 20px 0; 
                   background-color: #28a745; 
                   color: white;
                   padding: 6px 12px;
                   cursor: pointer;"
              onmouseover="this.style.backgroundColor='#218838'; this.style.borderColor='#218838';"
              onmouseout="this.style.backgroundColor='#28a745'; this.style.borderColor='#28a745';">
              🔍 Search
            </button>
          </form>

        </div>
    </nav>
    <!-- akhir menu nav -->

    <!-- awal container-->
    <div class="container">