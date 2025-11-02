<?php
include 'koneksi.php';
$kode = $_GET['kode'];

$query = "DELETE FROM krs WHERE kode='$kode'";
if (mysqli_query($conn, $query)) {
  echo "<script>alert('Data KRS berhasil dihapus!'); window.location='index.php?page=krs_tampil';</script>";
} else {
  echo "Gagal menghapus data: " . mysqli_error($conn);
}