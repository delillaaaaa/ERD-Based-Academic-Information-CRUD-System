<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $npm      = $_POST['npm'];
  $nama      = $_POST['nama'];
  $gender    = $_POST['gender'];
  $nomor_hp  = $_POST['nomor_hp'];
  $nidn      = $_POST['nidn'];

  if (empty($npm) || empty($nama) || empty($gender) || empty($nomor_hp) || empty($nidn)) {
    echo "<script>alert('Semua field wajib diisi!');</script>";
  } else {
    $query = "INSERT INTO mahasiswa (npm, nama, gender, nomor_hp, nidn) 
              VALUES ('$npm', '$nama', '$gender', '$nomor_hp', '$nidn')";
    $hasil = mysqli_query($conn, $query);

    if ($hasil) {
      echo "<script>alert('✅ Data mahasiswa berhasil disimpan!'); window.location='index.php?page=mahasiswa_tampil';</script>";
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
      <div class="card-title">Form Input Data Mahasiswa</div>
    </div>

    <form method="post">
      <div class="card-body">
        <div class="row g-3">
          <!-- NIM -->
          <div class="col-md-6">
            <label class="form-label">NIM</label>
            <input type="text" class="form-control" name="npm" required>
          </div>

          <!-- Nama -->
          <div class="col-md-6">
            <label class="form-label">Nama Mahasiswa</label>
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

          <!-- NIDN -->
          <div class="col-md-6">
            <label class="form-label">NIDN Dosen</label>
            <input type="text" class="form-control" name="nidn" required>
          </div>
        </div>
      </div>

      <div class="card-footer text-end">
        <button class="btn btn-info" type="submit">Tambah Data</button>
      </div>
    </form>
  </div>
</div>