<?php
$id_user = $_SESSION['id_user'];

if (isset($_POST['bsimpan'])) {

  if ($_GET['hal'] == "edit") {
    $ubah = mysqli_query($koneksi, "UPDATE tbl_departemen 
      SET nama_departemen = '$_POST[nama_departemen]' 
      WHERE id_departemen = '$_GET[id]' 
      AND id_user = '$id_user'");

    if ($ubah) {
      echo "<script>window.location.href='?halaman=departemen';</script>";
    }

  } else {
    $simpan = mysqli_query($koneksi, "INSERT INTO tbl_departemen 
      (nama_departemen, id_user) 
      VALUES 
      ('$_POST[nama_departemen]', '$id_user')");

    if ($simpan) {
      echo "<script>window.location.href='?halaman=departemen';</script>";
    }
  }

}

if (isset($_GET['hal'])) {
  if ($_GET['hal'] == "edit") {
    $tampil = mysqli_query($koneksi, "SELECT * FROM tbl_departemen 
      WHERE id_departemen='$_GET[id]' 
      AND id_user='$id_user'");

    $data = mysqli_fetch_array($tampil);

    if ($data) {
      $vnama_departemen = $data['nama_departemen'];
    }

  } elseif ($_GET['hal'] == "hapus") {
    $hapus = mysqli_query($koneksi, "DELETE FROM tbl_departemen 
      WHERE id_departemen='$_GET[id]' 
      AND id_user='$id_user'");

    if ($hapus) {
      echo "<script>window.location.href='?halaman=departemen';</script>";
    }
  }
}
?>

<div style="color: #262323;">
  <div class="card mt-4">
    <div class="card-header bg-info text-white">
      Form Data Departemen
    </div>

    <div class="card-body">
      <form method="post" action="">
        <div class="form-group">
          <label>Nama Departemen</label>
          <input type="text" class="form-control" name="nama_departemen" value="<?= @$vnama_departemen ?>">
        </div>

        <button type="submit" name="bsimpan" class="btn btn-primary">Simpan</button>
        <a href="?halaman=departemen" class="btn btn-danger">Batal</a>
      </form>
    </div>
  </div>

  <div class="card mt-4">
    <div class="card-header bg-info text-white">
      Data Departemen
    </div>

    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">

          <tr>
            <th>No</th>
            <th>Nama Departemen</th>
            <th>Kelola</th>
          </tr>

          <?php
          $tampil = mysqli_query($koneksi, "SELECT * FROM tbl_departemen 
          WHERE id_user='$id_user' 
          ORDER BY id_departemen DESC");

          $jumlah = mysqli_num_rows($tampil);

          $no = 1;
          while ($data = mysqli_fetch_array($tampil)):
            ?>

            <tr>
              <td><?= $no++ ?></td>
              <td><?= $data['nama_departemen'] ?></td>
              <td>
                <a href="?halaman=departemen&hal=edit&id=<?= $data['id_departemen'] ?>" class="btn btn-success">Edit</a>
                <a href="?halaman=departemen&hal=hapus&id=<?= $data['id_departemen'] ?>" class="btn btn-danger"
                  onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
              </td>
            </tr>

          <?php endwhile; ?>

          <?php if ($jumlah == 0): ?>
            <tr>
              <td colspan="3" class="text-center">
                Belum ada data!
              </td>
            </tr>
          <?php endif; ?>

        </table>
      </div>
    </div>
  </div>
</div>