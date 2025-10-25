<?php
require_once __DIR__ . '/../inc/db.php';

if (!isset($_GET['id'])) {
    die("<script>alert('ID tidak ditemukan.'); window.location='regulasi_crud.php';</script>");
}

$id = intval($_GET['id']);

// Hapus file lama
$stmt = $conn->prepare("SELECT file FROM regulasi WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if ($data && !empty($data['file']) && file_exists("../uploads/" . $data['file'])) {
    unlink("../uploads/" . $data['file']);
}

// Hapus dari database
$stmt = $conn->prepare("DELETE FROM regulasi WHERE id=?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    echo "<script>alert('✅ Regulasi berhasil dihapus!'); window.location='regulasi_crud.php';</script>";
} else {
    echo "<script>alert('❌ Gagal menghapus regulasi!'); window.location='regulasi_crud.php';</script>";
}
?>
