<?php
include 'koneksi.php';

if (isset($_POST['update'])) {
    $kode_lama   = $_POST['kode_lama']; 
    $kode        = $_POST['kode'];
    $npm         = $_POST['npm'];
    $kode_matkul = $_POST['kode_matkul'];

    $sql = "UPDATE krs SET 
              kode='$kode',
              npm='$npm', 
              kode_matkul='$kode_matkul' 
            WHERE kode='$kode_lama'";

    $update = mysqli_query($conn, $sql);

    if ($update) {
        echo "<script>alert('✅ Data KRS berhasil diperbarui!'); window.location='index.php?page=krs_tampil';</script>";
        exit;
    } else {
        echo "<script>alert('❌ Gagal memperbarui data: " . mysqli_error($conn) . "');</script>";
    }
}

if (isset($_GET['kode'])) {
    $kode = $_GET['kode'];
    $result = mysqli_query($conn, "SELECT * FROM krs WHERE kode='$kode'");
    $data = mysqli_fetch_array($result);
    if (!$data) {
        echo "<script>alert('Data tidak ditemukan!'); window.location='index.php?page=krs_tampil';</script>";
        exit;
    }
} else {
    echo "<script>window.location='index.php?page=krs_tampil';</script>";
    exit;
}
?>

<div class="container-fluid">
  <div class="card card-info card-outline mb-4">
    <div class="card-header">
      <div class="card-title">Edit Data KRS</div>
    </div>

    <form method="post">
      <div class="card-body">
        <div class="row g-3">
          <!-- Kode KRS -->
          <div class="col-md-6">
            <label class="form-label">Kode KRS</label>
            <input type="text" class="form-control" name="kode" value="<?= htmlspecialchars($data['kode']); ?>" required>
            <input type="hidden" name="kode_lama" value="<?= htmlspecialchars($data['kode']); ?>">
          </div>

          <!-- NPM -->
          <div class="col-md-6">
            <label class="form-label">NPM Mahasiswa</label>
            <input type="text" class="form-control" name="npm" value="<?= htmlspecialchars($data['npm']); ?>" required>
          </div>

          <!-- Kode Matkul -->
          <div class="col-md-6">
            <label class="form-label">Kode Mata Kuliah</label>
            <input type="text" class="form-control" name="kode_matkul" value="<?= htmlspecialchars($data['kode_matkul']); ?>" required>
          </div>
        </div>
      </div>

      <div class="card-footer">
        <button class="btn btn-success" type="submit" name="update">Update</button>
        <a href="index.php?page=krs_tampil" class="btn btn-secondary">Kembali</a>
      </div>
    </form>
  </div>
</div>