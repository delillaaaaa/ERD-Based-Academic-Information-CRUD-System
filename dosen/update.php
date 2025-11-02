<?php
include 'koneksi.php';

if (isset($_POST['update'])) {
    $nidn_lama = $_POST['nidn_lama']; 
    $nidn      = $_POST['nidn'];
    $nama      = $_POST['nama'];
    $gender    = $_POST['gender']; 
    $nomor_hp  = $_POST['nomor_hp'];

    $sql = "UPDATE dosen SET 
              nidn='$nidn',
              nama='$nama', 
              gender='$gender', 
              nomor_hp='$nomor_hp' 
            WHERE nidn='$nidn_lama'";

    $update = mysqli_query($conn, $sql);

    if ($update) {
        echo "<script>alert('✅ Data dosen berhasil diperbarui!'); window.location='index.php?page=dosen_tampil';</script>";
        exit;
    } else {
        echo "<script>alert('❌ Gagal memperbarui data: " . mysqli_error($conn) . "');</script>";
    }
}

if (isset($_GET['nidn'])) {
    $nidn = $_GET['nidn'];
    $result = mysqli_query($conn, "SELECT * FROM dosen WHERE nidn='$nidn'");
    $data = mysqli_fetch_array($result);
    if (!$data) {
        echo "<script>alert('Data tidak ditemukan!'); window.location='index.php?page=dosen_tampil';</script>";
        exit;
    }
} else {
    echo "<script>window.location='index.php?page=dosen_tampil';</script>";
    exit;
}
?>

<div class="container-fluid">
  <div class="card card-info card-outline mb-4">
    <div class="card-header">
      <div class="card-title">Edit Data Dosen</div>
    </div>

    <form method="post">
      <div class="card-body">
        <div class="row g-3">
          <!-- NIDN -->
          <div class="col-md-6">
            <label class="form-label">NIDN</label>
            <input type="text" class="form-control" name="nidn" value="<?= htmlspecialchars($data['nidn']); ?>" required>
            <input type="hidden" name="nidn_lama" value="<?= htmlspecialchars($data['nidn']); ?>">
          </div>

          <!-- Nama -->
          <div class="col-md-6">
            <label class="form-label">Nama Dosen</label>
            <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
          </div>

          <!-- Gender -->
          <div class="col-md-6">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
                <option value="L" <?= ($data['gender'] == 'L' || $data['gender'] == 'Laki-Laki') ? 'selected' : ''; ?>>Laki-Laki</option>
                <option value="P" <?= ($data['gender'] == 'P' || $data['gender'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
            </select>
          </div>

          <!-- Nomor HP -->
          <div class="col-md-6">
            <label class="form-label">No Telp/HP</label>
            <input type="text" class="form-control" name="nomor_hp" value="<?= htmlspecialchars($data['nomor_hp']); ?>" required>
          </div>
        </div>
      </div>

      <div class="card-footer">
        <button class="btn btn-success" type="submit" name="update">Update</button>
        <a href="index.php?page=dosen_tampil" class="btn btn-secondary">Kembali</a>
      </div>
    </form>
  </div>
</div>