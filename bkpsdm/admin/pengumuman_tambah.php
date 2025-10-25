<?php
require_once __DIR__ . '/../inc/db.php';
$page_title = "Tambah Pengumuman";
include 'header.php';

// Proses simpan pengumuman
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = $_POST['tanggal']; // input tanggal dari form

    // === Upload Gambar ===
    $gambar = '';
    if (!empty($_FILES['gambar']['name'])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $gambar = time() . '_' . basename($_FILES["gambar"]["name"]);
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_dir . $gambar);
    }

    // === Upload File Lampiran ===
    $file = '';
    if (!empty($_FILES['file']['name'])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $file = time() . '_' . basename($_FILES["file"]["name"]);
        move_uploaded_file($_FILES["file"]["tmp_name"], $target_dir . $file);
    }

    // === Simpan ke database ===
    $sql = "INSERT INTO pengumuman (judul, isi, tanggal, gambar, file) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sssss", $judul, $isi, $tanggal, $gambar, $file);

        if ($stmt->execute()) {
            echo "<script>alert('✅ Pengumuman berhasil ditambahkan!'); window.location='pengumuman_crud.php';</script>";
        } else {
            echo "<div class='alert alert-danger'>Terjadi kesalahan saat menyimpan: " . htmlspecialchars($stmt->error) . "</div>";
        }

        $stmt->close();
    } else {
        echo "<div class='alert alert-danger'>Query gagal disiapkan: " . htmlspecialchars($conn->error) . "</div>";
    }
}
?>

<div class="card shadow-sm">
  <div class="card-header bg-success text-white">
    <h5>Tambah Pengumuman</h5>
  </div>
  <div class="card-body">
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label fw-bold">Judul Pengumuman</label>
        <input type="text" name="judul" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Isi Pengumuman</label>
        <textarea name="isi" class="form-control" rows="6" required></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Tanggal Pengumuman</label>
        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Upload Gambar (opsional)</label>
        <input type="file" name="gambar" class="form-control" accept="image/*">
        <small class="text-muted">Format yang didukung: JPG, PNG, JPEG</small>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Lampiran / File Dokumen (opsional)</label>
        <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx">
        <small class="text-muted">Format yang didukung: PDF, DOC, DOCX, XLS, XLSX</small>
      </div>

      <div class="text-end">
        <button type="submit" class="btn btn-success px-4">💾 Simpan</button>
        <a href="pengumuman_crud.php" class="btn btn-secondary px-4">Kembali</a>
      </div>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
