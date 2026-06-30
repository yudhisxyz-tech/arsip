<div style="color: #262323;">
  <div class="card mt-4">
    <div class="card-header bg-info text-white">
      Data Arsip Surat
    </div>

    <div class="card-body">
      <a href="?halaman=arsip_surat&hal=tambahdata" class="btn btn-info mb-4">Tambah Data</a>

      <?php
      // ambil id user dari session
      $id_user = $_SESSION['id_user'];

      // Ambil keyword pencarian
      $cari = isset($_GET['cari']) ? $_GET['cari'] : '';

      if ($cari != '') {
        $tampil = mysqli_query(
          $koneksi,
          "SELECT 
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
                tbl_arsip.id_user = '$id_user'
              AND (
                tbl_arsip.no_surat LIKE '%$cari%' OR
                tbl_arsip.perihal LIKE '%$cari%' OR
                tbl_pengirim_surat.nama_pengirim LIKE '%$cari%' OR
                tbl_departemen.nama_departemen LIKE '%$cari%'
              )"
        );
      } else {
        $tampil = mysqli_query(
          $koneksi,
          "SELECT 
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
                tbl_arsip.id_user = '$id_user'"
        );
      }

      $jumlah = mysqli_num_rows($tampil);
      ?>

      <!-- Info hasil pencarian -->
      <?php if ($cari != ''): ?>
        <small class="text-muted mb-2 d-block">
          Hasil pencarian "<b><?= $cari ?></b>": <b><?= $jumlah ?></b> data ditemukan
        </small>
      <?php endif; ?>

      <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
          <tr>
            <th>No</th>
            <th>No Surat</th>
            <th>Tanggal Surat</th>
            <th>Tanggal Diterima</th>
            <th>Perihal</th>
            <th>Departemen tujuan</th>
            <th>Pengirim</th>
            <th>File</th>
            <th>Kelola</th>
          </tr>

          <?php
          $no = 1;
          while ($data = mysqli_fetch_array($tampil)):
            ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $data['no_surat'] ?></td>
              <td><?= $data['tanggal_surat'] ?></td>
              <td><?= $data['tanggal_diterima'] ?></td>
              <td><?= $data['perihal'] ?></td>
              <td><?= $data['nama_departemen'] ?></td>
              <td><?= $data['nama_pengirim'] ?> / <?= $data['no_hp'] ?></td>
              <td>
                <?php if (empty($data['file'])): ?>
                  -
                <?php else: ?>
                  <a href="file/<?= $data['file'] ?>" target="_blank" class="btn btn-sm"
                    style="background-color: #0F134C; color: #EDEDF2;">Lihat File</a>
                <?php endif; ?>
              </td>
              <td>
                <a href="?halaman=arsip_surat&hal=edit&id=<?= $data['id_arsip'] ?>" class="btn btn-success">Edit</a>
                <a href="?halaman=arsip_surat&hal=hapus&id=<?= $data['id_arsip'] ?>" class="btn btn-danger"
                  onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>

          <!-- Jika data tidak ditemukan -->
          <?php if ($jumlah == 0): ?>
            <tr>
              <td colspan="9" class="text-center">
                <?= $cari != '' ? "Data '<b>$cari</b>' tidak ditemukan!" : "Belum ada data!" ?>
              </td>
            </tr>
          <?php endif; ?>

        </table>
      </div>
    </div>
  </div>
</div>