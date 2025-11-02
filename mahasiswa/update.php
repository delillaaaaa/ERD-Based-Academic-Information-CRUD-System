<?php
include 'koneksi.php';

if (isset($_POST['update'])) {
    $nim_lama  = $_POST['nim_lama']; 
    $npm       = $_POST['npm'];
    $nama      = $_POST['nama'];
    $gender    = $_POST['gender'];
    $nomor_hp  = $_POST['nomor_hp'];
    $nidn      = $_POST['nidn'];

    $sql = "UPDATE mahasiswa SET 
              npm='$npm',
              nama='$nama', 
              gender='$gender', 
              nomor_hp='$nomor_hp',
              nidn='$nidn' 
            WHERE npm='$nim_lama'";

    $update = mysqli_query($conn, $sql);

    if ($update) {
        echo "<script>alert('✅ Data mahasiswa berhasil diperbarui!'); window.location='index.php?page=mahasiswa_tampil';</script>";
        exit;
    } else {
        echo "<script>alert('❌ Gagal memperbarui data: " . mysqli_error($conn) . "');</script>";
    }
}

if (isset($_GET['npm'])) {
    $npm = $_GET['npm'];
    $result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE npm='$npm'");
    $data = mysqli_fetch_array($result);
    if (!$data) {
        echo "<script>alert('Data tidak ditemukan!'); window.location='index.php?page=mahasiswa_tampil';</script>";
        exit;
    }
} else {
    echo "<script>window.location='index.php?page=mahasiswa_tampil';</script>";
    exit;
}
?>

<div class="container-fluid">
  <div class="card card-info card-outline mb-4">
    <div class="card-header">
      <div class="card-title">Edit Data Mahasiswa</div>
    </div>

    <form method="post">
      <div class="card-body">
        <div class="row g-3">
          <!-- NIM -->
          <div class="col-md-6">
            <label class="form-label">NIM</label>
            <input type="text" class="form-control" name="npm" value="<?= htmlspecialchars($data['npm']); ?>" required>
            <input type="hidden" name="nim_lama" value="<?= htmlspecialchars($data['npm']); ?>">
          </div>

          <!-- Nama -->
          <div class="col-md-6">
            <label class="form-label">Nama Mahasiswa</label>
            <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
          </div>

          <!-- Gender -->
          <div class="col-md-6">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
                <option value="L" <?= ($data['gender'] == 'L') ? 'selected' : ''; ?>>Laki-Laki</option>
                <option value="P" <?= ($data['gender'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
            </select>
          </div>

          <!-- Nomor HP -->
          <div class="col-md-6">
            <label class="form-label">No Telp/HP</label>
            <input type="text" class="form-control" name="nomor_hp" value="<?= htmlspecialchars($data['nomor_hp']); ?>" required>
          </div>

          <!-- NIDN -->
          <div class="col-md-6">
            <label class="form-label">NIDN Dosen</label>
            <input type="text" class="form-control" name="nidn" value="<?= htmlspecialchars($data['nidn']); ?>" required>
          </div>
        </div>
      </div>

      <div class="card-footer">
        <button class="btn btn-success" type="submit" name="update">Update</button>
        <a href="index.php?page=mahasiswa_tampil" class="btn btn-secondary">Kembali</a>
      </div>
    </form>
  </div>
</div>