<?php
include 'koneksi.php';
$kode_matkul = $_GET['kode_matkul'];

$query = "DELETE FROM matkul WHERE kode_matkul='$kode_matkul'";
if (mysqli_query($conn, $query)) {
  echo "<script>alert('Data mata kuliah berhasil dihapus!'); window.location='index.php?page=matkul_tampil';</script>";
} else {
  echo "Gagal menghapus data: " . mysqli_error($conn);
}