<?php
include "koneksi.php";

$result = mysqli_query($conn, "SELECT * FROM krs ORDER BY kode DESC");
?>
<div class="container-fluid">
  <div class="card card-info card-outline mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title mb-0">Data KRS</h3>
      <div class="ms-auto">
        <a href="index.php?page=krs" class="btn btn-sm btn-primary">
          <i class="bi bi-plus-circle"></i> Tambah KRS
        </a>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-info text-center">
          <tr>
            <th>No</th>
            <th>Kode KRS</th>
            <th>NPM</th>
            <th>Kode Matkul</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['kode']); ?></td>
            <td><?= htmlspecialchars($row['npm']); ?></td>
            <td><?= htmlspecialchars($row['kode_matkul']); ?></td>
            <td class="text-center">
              <a href="index.php?page=krs_edit&kode=<?= $row['kode']; ?>" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-square"></i>
              </a>
              <a href="index.php?page=krs_hapus&kode=<?= $row['kode']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data KRS ini?');">
                <i class="bi bi-trash"></i>
              </a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>