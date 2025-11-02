<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kode_matkul = $_POST['kode_matkul'];
  $nama        = $_POST['nama'];
  $sks         = $_POST['sks'];

  if (empty($kode_matkul) || empty($nama) || empty($sks)) {
    echo "<script>alert('Semua field wajib diisi!');</script>";
  } else {
    $query = "INSERT INTO matkul (kode_matkul, nama, sks) 
              VALUES ('$kode_matkul', '$nama', '$sks')";
    $hasil = mysqli_query($conn, $query);

    if ($hasil) {
      echo "<script>alert('✅ Data mata kuliah berhasil disimpan!'); window.location='index.php?page=matkul_tampil';</script>";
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
      <div class="card-title">Form Input Data Mata Kuliah</div>
    </div>

    <form method="post">
      <div class="card-body">
        <div class="row g-3">
          <!-- Kode Mata Kuliah -->
          <div class="col-md-6">
            <label class="form-label">Kode Mata Kuliah</label>
            <input type="text" class="form-control" name="kode_matkul" required>
          </div>

          <!-- Nama Mata Kuliah -->
          <div class="col-md-6">
            <label class="form-label">Nama Mata Kuliah</label>
            <input type="text" class="form-control" name="nama" required>
          </div>

          <!-- SKS -->
          <div class="col-md-6">
            <label class="form-label">SKS</label>
            <input type="number" class="form-control" name="sks" min="1" max="8" required>
          </div>
        </div>
      </div>

      <div class="card-footer text-end">
        <button class="btn btn-info" type="submit">Tambah Data</button>
      </div>
    </form>
  </div>
</div>