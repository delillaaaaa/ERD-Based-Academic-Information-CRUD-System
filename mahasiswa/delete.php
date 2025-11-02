<?php
include 'koneksi.php';
$npm = $_GET['npm'];

$query = "DELETE FROM mahasiswa WHERE npm='$npm'";
if (mysqli_query($conn, $query)) {
  echo "<script>alert('Data mahasiswa berhasil dihapus!'); window.location='index.php?page=mahasiswa_tampil';</script>";
} else {
  echo "Gagal menghapus data: " . mysqli_error($conn);
}