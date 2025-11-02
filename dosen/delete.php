<?php
include 'koneksi.php';
$nidn = $_GET['nidn'];

$query = "DELETE FROM dosen WHERE nidn='$nidn'";
if (mysqli_query($conn, $query)) {
  echo "<script>alert('Data berhasil dihapus!'); window.location='index.php?page=dosen_tampil';</script>";
} else {
  echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>
