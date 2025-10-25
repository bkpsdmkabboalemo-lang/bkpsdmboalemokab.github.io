<?php
require_once __DIR__ . '/../inc/db.php';

if (!isset($_GET['id'])) {
  echo "<script>alert('ID tidak ditemukan!'); window.location='pengumuman_crud.php';</script>";
  exit;
}

$id = $_GET['id'];

// Ambil data untuk hapus file
$res = $conn->query("SELECT * FROM pengumuman WHERE id='$id'");
$data = $res->fetch_assoc();

if ($data) {
  $target_dir = "../uploads/";
  if ($data['gambar'] && file_exists($target_dir . $data['gambar'])) unlink($target_dir . $data['gambar']);
  if ($data['file'] && file_exists($target_dir . $data['file'])) unlink($target_dir . $data['file']);
  $conn->query("DELETE FROM pengumuman WHERE id='$id'");
  echo "<script>alert('✅ Pengumuman berhasil dihapus!'); window.location='pengumuman_crud.php';</script>";
} else {
  echo "<script>alert('Data tidak ditemukan!'); window.location='pengumuman_crud.php';</script>";
}
?>
