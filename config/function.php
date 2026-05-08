<?php
function upload()
{
    $namafile = $_FILES['file']['name'];
    $ukuranfile = $_FILES['file']['size'];
    $error = $_FILES['file']['error'];
    $tmpname = $_FILES['file']['tmp_name'];

    // Cek error upload
    if ($error !== 0) {
        echo "<script>alert('Gagal mengupload file! Coba lagi.')</script>";
        return false;
    }

    // Cek ekstensi file
    $eksfilevalid = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt'];
    $eksfile = explode('.', $namafile);
    $eksfile = strtolower(end($eksfile));

    if (!in_array($eksfile, $eksfilevalid)) {
        echo "<script>alert('Format file tidak diizinkan!\nFormat yang diperbolehkan: JPG, JPEG, PNG, PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT')</script>";
        return false;
    }

    // Cek ukuran file (maks 1 GB)
    if ($ukuranfile > 1073741824) {
        echo "<script>alert('Ukuran file terlalu besar! Maksimal 1 GB')</script>";
        return false;
    }

    // Buat folder jika belum ada
    if (!is_dir('file/')) {
        mkdir('file/', 0777, true);
    }

    // Generate nama file baru & upload
    $namafilebaru = uniqid() . '.' . $eksfile;
    move_uploaded_file($tmpname, 'file/' . $namafilebaru);

    return $namafilebaru;
}
?>