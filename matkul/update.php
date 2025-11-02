<?php
include 'koneksi.php';

// Jika tombol update ditekan
if (isset($_POST['update'])) {
    $kode_matkul_lama = $_POST['kode_matkul_lama']; 
    $kode_matkul      = $_POST['kode_matkul'];
    $nama             = $_POST['nama'];
    $sks              = $_POST['sks'];

    $sql = "UPDATE matkul SET 
              kode_matkul='$kode_matkul',
              nama='$nama', 
              sks='$sks' 
            WHERE kode_matkul='$kode_matkul_lama'";

    $update = mysqli_query($conn, $sql);

    if ($update) {
        echo "<script>alert('✅ Data mata kuliah berhasil diperbarui!'); window.location='index.php?page=matkul_tampil';</script>";
        exit;
    } else {
        echo "<script>alert('❌ Gagal memperbarui data: " . mysqli_error($conn) . "');</script>";
    }
}

// Ambil data matkul berdasarkan kode_matkul
if (isset($_GET['kode_matkul'])) {
    $kode_matkul = $_GET['kode_matkul'];
    $result = mysqli_query($conn, "SELECT * FROM matkul WHERE kode_matkul='$kode_matkul'");
    $data = mysqli_fetch_array($result);
    if (!$data) {
        echo "<script>alert('Data tidak ditemukan!'); window.location='index.php?page=matkul_tampil';</script>";
        exit;
    }
} else {
    echo "<script>window.location='index.php?page=matkul_tampil';</script>";
    exit;
}
?>

<div class="container-fluid">
  <div class="card card-info card-outline mb-4">
    <div class="card-header">
      <div class="card-title">Edit Data Mata Kuliah</div>
    </div>

    <form method="post">
      <div class="card-body">
        <div class="row g-3">
          <!-- Kode Mata Kuliah -->
          <div class="col-md-6">
            <label class="form-label">Kode Mata Kuliah</label>
            <input type="text" class="form-control" name="kode_matkul" value="<?= htmlspecialchars($data['kode_matkul']); ?>" required>
            <input type="hidden" name="kode_matkul_lama" value="<?= htmlspecialchars($data['kode_matkul']); ?>">
          </div>

          <!-- Nama -->
          <div class="col-md-6">
            <label class="form-label">Nama Mata Kuliah</label>
            <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
          </div>

          <!-- SKS -->
          <div class="col-md-6">
            <label class="form-label">SKS</label>
            <input type="number" class="form-control" name="sks" value="<?= htmlspecialchars($data['sks']); ?>" min="1" max="8" required>
          </div>
        </div>
      </div>

      <div class="card-footer">
        <button class="btn btn-success" type="submit" name="update">Update</button>
        <a href="index.php?page=matkul_tampil" class="btn btn-secondary">Kembali</a>
      </div>
    </form>
  </div>
</div>