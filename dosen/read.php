<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM dosen ORDER BY nidn DESC");
?>
<div class="container-fluid">
  <div class="card card-info card-outline mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title mb-0">Data Dosen</h3>
      <div class="ms-auto"> 
        <a href="index.php?page=dosen" class="btn btn-sm btn-primary">
          <i class="bi bi-plus-circle"></i> Tambah Dosen
        </a>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-info text-center">
          <tr>
            <th>No</th>
            <th>NIDN</th>
            <th>Nama</th>
            <th>Gender</th>
            <th>No HP</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nidn']); ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['gender']); ?></td>
            <td><?= htmlspecialchars($row['nomor_hp']); ?></td>
            <td class="text-center">
              <a href="index.php?page=dosen_edit&nidn=<?= $row['nidn']; ?>" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-square"></i>
              </a>
              <a href="index.php?page=dosen_hapus&nidn=<?= $row['nidn']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?');">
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