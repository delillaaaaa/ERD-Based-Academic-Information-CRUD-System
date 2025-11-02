<?php
include "koneksi.php";

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$result = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY npm DESC");

if (!$result) {
    $error = mysqli_error($conn);
    echo "<div class='alert alert-danger'>";
    echo "<h4>Error Database:</h4>";
    echo "<p>" . $error . "</p>";
    echo "<p><strong>Solusi:</strong> Pastikan tabel 'mahasiswa' sudah dibuat di database</p>";
    echo "</div>";
    exit;
}

if (mysqli_num_rows($result) == 0) {
    echo "<div class='alert alert-warning'>";
    echo "<h4>Data Kosong</h4>";
    echo "<p>Belum ada data mahasiswa. <a href='index.php?page=mahasiswa' class='alert-link'>Tambah data pertama</a></p>";
    echo "</div>";
} else {

?>
<div class="container-fluid">
  <div class="card card-info card-outline mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title mb-0">Data Mahasiswa</h3>
      <div class="ms-auto"> 
        <a href="index.php?page=mahasiswa" class="btn btn-sm btn-primary">
          <i class="bi bi-plus-circle"></i> Tambah Mahasiswa
        </a>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-info text-center">
          <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Gender</th>
            <th>No HP</th>
            <th>NIDN Dosen</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no = 1; 
          while ($row = mysqli_fetch_assoc($result)) { 
          ?>
          <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['npm']); ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td>
              <?php 
              if ($row['gender'] == 'L') {
                  echo 'Laki-laki';
              } elseif ($row['gender'] == 'P') {
                  echo 'Perempuan';
              } else {
                  echo htmlspecialchars($row['gender']);
              }
              ?>
            </td>
            <td><?= htmlspecialchars($row['nomor_hp']); ?></td>
            <td><?= htmlspecialchars($row['nidn']); ?></td>
            <td class="text-center">
              <a href="index.php?page=mahasiswa_edit&npm=<?= $row['npm']; ?>" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-square"></i> Edit
              </a>
              <a href="index.php?page=mahasiswa_hapus&npm=<?= $row['npm']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?');">
                <i class="bi bi-trash"></i> Hapus
              </a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php
}

mysqli_close($conn);
?>