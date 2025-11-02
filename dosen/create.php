<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nidn      = $_POST['nidn'];
  $nama      = $_POST['nama'];
  $gender    = $_POST['gender'];  
  $nomor_hp  = $_POST['nomor_hp'];

  if (empty($nidn) || empty($nama) || empty($gender) || empty($nomor_hp)) {
    echo "<script>alert('Semua field wajib diisi!');</script>";
  } else {
    $query = "INSERT INTO dosen (nidn, nama, gender, nomor_hp) 
              VALUES ('$nidn', '$nama', '$gender', '$nomor_hp')";
    $hasil = mysqli_query($conn, $query);

    if ($hasil) {
      echo "<script>alert('✅ Data dosen berhasil disimpan!'); window.location='index.php?page=dosen_tampil';</script>";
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
      <div class="card-title">Form Input Data Dosen</div>
    </div>

    <form method="post">
      <div class="card-body">
        <div class="row g-3">

          <!-- NIDN -->
          <div class="col-md-6">
            <label class="form-label">NIDN</label>
            <input type="text" class="form-control" name="nidn" required>
          </div>

          <!-- Nama -->
          <div class="col-md-6">
            <label class="form-label">Nama Dosen</label>
            <input type="text" class="form-control" name="nama" required>
          </div>

          <!-- Gender -->
          <div class="col-md-6">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
              <option value="">Pilih...</option>
              <option value="L">Laki-laki</option>
              <option value="P">Perempuan</option>
            </select>
          </div>

          <!-- Nomor HP -->
          <div class="col-md-6">
            <label class="form-label">No Telp/HP</label>
            <input type="text" class="form-control" name="nomor_hp" required>
          </div>
        </div>
      </div>

      <div class="card-footer text-end">
        <button class="btn btn-info" type="submit">Tambah Data</button>
      </div>
    </form>
  </div>
</div>