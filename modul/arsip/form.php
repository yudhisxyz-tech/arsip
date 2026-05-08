<?php
include "config/koneksi.php";
include "config/function.php";

$id_user = $_SESSION['id_user'];

if (isset($_GET['hal'])) {

  if ($_GET['hal'] == "edit") {
    $tampil = mysqli_query($koneksi, "SELECT 
                tbl_arsip.*,
                tbl_departemen.nama_departemen,
                tbl_pengirim_surat.nama_pengirim, 
                tbl_pengirim_surat.no_hp
              FROM
                tbl_arsip, tbl_departemen, tbl_pengirim_surat
              WHERE
                tbl_arsip.id_departemen = tbl_departemen.id_departemen
              AND
                tbl_arsip.id_pengirim = tbl_pengirim_surat.id_pengirim_surat 
              AND 
                tbl_arsip.id_arsip='{$_GET['id']}'
              AND
                tbl_arsip.id_user='$id_user'");

    $data = mysqli_fetch_array($tampil);

    if ($data) {
      $vno_surat = $data['no_surat'];
      $vtanggal_surat = $data['tanggal_surat'];
      $vtanggal_diterima = $data['tanggal_diterima'];
      $vperihal = $data['perihal'];
      $vid_departemen = $data['id_departemen'];
      $vnama_departemen = $data['nama_departemen'];
      $vid_pengirim = $data['id_pengirim'];
      $vnama_pengirim = $data['nama_pengirim'];
      $vfile = $data['file'];
    }

  } elseif ($_GET['hal'] == 'hapus') {
    $hapus = mysqli_query($koneksi, "DELETE FROM tbl_arsip 
                                    WHERE id_arsip='{$_GET['id']}' 
                                    AND id_user='$id_user'");
    if ($hapus) {
      echo "<script>window.location.href='?halaman=arsip_surat';</script>";
    } else {
      echo "<script>alert('Gagal menghapus data!');</script>";
    }
  }
}

if (isset($_POST['bsimpan'])) {

  // EDIT
  if (isset($_GET['hal']) && $_GET['hal'] == "edit") {

    $file = (!empty($_FILES['file']['name'])) ? upload() : $vfile;

    $ubah = mysqli_query($koneksi, "UPDATE tbl_arsip SET
                                    no_surat          = '{$_POST['no_surat']}',
                                    tanggal_surat     = '{$_POST['tanggal_surat']}',
                                    tanggal_diterima  = '{$_POST['tanggal_diterima']}',
                                    perihal           = '{$_POST['perihal']}',
                                    id_departemen     = '{$_POST['id_departemen']}',
                                    id_pengirim       = '{$_POST['id_pengirim']}',
                                    file              = '$file'
                                    WHERE id_arsip = '{$_GET['id']}'
                                    AND id_user = '$id_user'");

    if ($ubah) {
      echo "<script>window.location.href='?halaman=arsip_surat';</script>";
    } else {
      echo "<script>alert('Update Data GAGAL!');</script>";
    }

    // TAMBAH
  } else {
    $file = upload();

    $simpan = mysqli_query($koneksi, "INSERT INTO tbl_arsip 
      (no_surat, tanggal_surat, tanggal_diterima, perihal, id_departemen, id_pengirim, file, id_user) 
      VALUES 
      ('{$_POST['no_surat']}',
       '{$_POST['tanggal_surat']}',
       '{$_POST['tanggal_diterima']}',
       '{$_POST['perihal']}',
       '{$_POST['id_departemen']}',
       '{$_POST['id_pengirim']}',
       '$file',
       '$id_user')");

    if ($simpan) {
      echo "<script>window.location.href='?halaman=arsip_surat';</script>";
    } else {
      echo "<script>alert('Simpan Data GAGAL!');</script>";
    }
  }
}
?>

<div style="color: #262323;">
  <div class="card mt-4">
    <div class="card-header bg-info text-white">
      Form Data Arsip Surat
      <p>Format yang diperbolehkan: JPG, JPEG, PNG, PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT</p>
    </div>

    <div class="card-body">
      <form method="post" action="" enctype="multipart/form-data">
        <div class="form-group">
          <label>No. Surat</label>
          <input type="text" class="form-control" name="no_surat" value="<?= @$vno_surat ?>">
        </div>

        <div class="form-group">
          <label>Tanggal Surat</label>
          <input type="date" class="form-control" name="tanggal_surat" value="<?= @$vtanggal_surat ?>">
        </div>

        <div class="form-group">
          <label>Tanggal Diterima</label>
          <input type="date" class="form-control" name="tanggal_diterima" value="<?= @$vtanggal_diterima ?>">
        </div>

        <div class="form-group">
          <label>Perihal</label>
          <input type="text" class="form-control" name="perihal" value="<?= @$vperihal ?>">
        </div>

        <div class="form-group">
          <label>Departemen / Tujuan</label>
          <select class="form-control" name="id_departemen">
            <option value="<?= @$vid_departemen ?>"><?= @$vnama_departemen ?></option>
            <?php
            $tampil = mysqli_query($koneksi, "SELECT * FROM tbl_departemen 
                                              WHERE id_user='$id_user'
                                              ORDER BY nama_departemen ASC");
            while ($d = mysqli_fetch_array($tampil)) {
              echo "<option value='$d[id_departemen]'>$d[nama_departemen]</option>";
            }
            ?>
          </select>
        </div>

        <div class="form-group">
          <label>Pengirim Surat</label>
          <select class="form-control" name="id_pengirim">
            <option value="<?= @$vid_pengirim ?>"><?= @$vnama_pengirim ?></option>
            <?php
            $tampil = mysqli_query($koneksi, "SELECT * FROM tbl_pengirim_surat 
                                              WHERE id_user='$id_user'
                                              ORDER BY nama_pengirim ASC");
            while ($d = mysqli_fetch_array($tampil)) {
              echo "<option value='$d[id_pengirim_surat]'>$d[nama_pengirim]</option>";
            }
            ?>
          </select>
        </div>

        <div class="form-group">
          <label>Pilih File</label>
          <input type="file" class="form-control" name="file">
          <?php if (!empty($vfile)): ?>
            <small class="text-muted">File saat ini: <b><?= $vfile ?></b></small>
          <?php endif; ?>
        </div>

        <button type="submit" name="bsimpan" class="btn btn-primary">Simpan</button>
        <a href="?halaman=arsip_surat" class="btn btn-danger">Batal</a>
      </form>

      <div class="card-header bg-warning text-dark mt-4">
        🚨 Perhatian! Maksimal ukuran file yang dapat diunggah adalah 1 GB.
        <p class="mb-0">Format yang didukung: JPG, JPEG, PNG, PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT</p>
      </div>
    </div>
  </div>
</div>
</div>