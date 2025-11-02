<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kode        = $_POST['kode'];
  $npm         = $_POST['npm'];
  $kode_matkul = $_POST['kode_matkul'];

  if (empty($kode) || empty($npm) || empty($kode_matkul)) {
    echo "<script>alert('Semua field wajib diisi!');</script>";
  } else {
    $query = "INSERT INTO krs (kode, npm, kode_matkul) 
              VALUES ('$kode', '$npm', '$kode_matkul')";
    $hasil = mysqli_query($conn, $query);

    if ($hasil) {
      echo "<script>alert('✅ Data KRS berhasil disimpan!'); window.location='index.php?page=krs_tampil';</script>";
      exit;
    } else {
      echo "<script>alert('❌ Gagal menyimpan data: " . mysqli_error($conn) . "');</script>";
    }
  }
}
?>

<div class="container-fluid">
  <div class="card card-info card-outline mb-4">
    <div class="card-header">
      <div class="card-title">Form Input Data KRS</div>
    </div>

    <form method="post">
      <div class="card-body">
        <div class="row g-3">
          <!-- Kode KRS -->
          <div class="col-md-6">
            <label class="form-label">Kode KRS</label>
            <input type="text" class="form-control" name="kode" required>
          </div>

          <!-- NPM Mahasiswa -->
          <div class="col-md-6">
            <label class="form-label">NPM Mahasiswa</label>
            <input type="text" class="form-control" name="npm" required>
          </div>

          <!-- Kode Mata Kuliah -->
          <div class="col-md-6">
            <label class="form-label">Kode Mata Kuliah</label>
            <input type="text" class="form-control" name="kode_matkul" required>
          </div>
        </div>
      </div>

      <div class="card-footer text-end">
        <button class="btn btn-info" type="submit">Tambah Data</button>
      </div>
    </form>
  </div>
</div>