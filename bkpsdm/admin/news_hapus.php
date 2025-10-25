<?php
require_once __DIR__ . '/../inc/db.php';

// Pastikan ada ID
if (!isset($_GET['id'])) {
    echo "<script>alert('ID berita tidak ditemukan!'); window.location='news_crud.php';</script>";
    exit;
}

$id = $_GET['id'];

// Ambil data berita
$result = $conn->query("SELECT * FROM berita WHERE id = '$id'");
if (!$result || $result->num_rows == 0) {
    echo "<script>alert('Data berita tidak ditemukan!'); window.location='news_crud.php';</script>";
    exit;
}
$data = $result->fetch_assoc();

// Hapus file gambar jika ada
$target_dir = "../uploads/";
if (!empty($data['gambar']) && file_exists($target_dir . $data['gambar'])) {
    unlink($target_dir . $data['gambar']);
}

// Hapus data dari database
$delete = $conn->query("DELETE FROM berita WHERE id = '$id'");

if ($delete) {
    echo "<script>alert('✅ Berita berhasil dihapus!'); window.location='news_crud.php';</script>";
} else {
    echo "<script>alert('❌ Gagal menghapus berita!'); window.location='news_crud.php';</script>";
}
?>
