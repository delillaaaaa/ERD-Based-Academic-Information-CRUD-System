<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM matkul ORDER BY kode_matkul DESC");
?>
<div class="container-fluid">
  <div class="card card-info card-outline mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title mb-0">Data Mata Kuliah</h3>
      <div class="ms-auto">
        <a href="index.php?page=matkul" class="btn btn-sm btn-primary">
          <i class="bi bi-plus-circle"></i> Tambah Matkul
        </a>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-info text-center">
          <tr>
            <th>No</th>
            <th>Kode Matkul</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['kode_matkul']); ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td class="text-center"><?= htmlspecialchars($row['sks']); ?></td>
            <td class="text-center">
              <a href="index.php?page=matkul_edit&kode_matkul=<?= $row['kode_matkul']; ?>" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-square"></i>
              </a>
              <a href="index.php?page=matkul_hapus&kode_matkul=<?= $row['kode_matkul']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data mata kuliah ini?');">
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