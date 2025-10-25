<?php
require_once __DIR__ . '/../inc/db.php';
$page_title = "Edit Pengumuman";
include 'header.php';

// Pastikan ada ID
if (!isset($_GET['id'])) {
  echo "<script>alert('ID tidak ditemukan!'); window.location='pengumuman_crud.php';</script>";
  exit;
}

$id = $_GET['id'];

// Ambil data lama
$result = $conn->query("SELECT * FROM pengumuman WHERE id='$id'");
$data = $result->fetch_assoc();

if (!$data) {
  echo "<script>alert('Data tidak ditemukan!'); window.location='pengumuman_crud.php';</script>";
  exit;
}

// === Proses Update ===
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = $_POST['tanggal'];

    $gambar = $data['gambar'];
    $file = $data['file'];

    // Update gambar jika upload baru
    if (!empty($_FILES['gambar']['name'])) {
        $target_dir = "../uploads/";
        $new_gambar = time() . '_' . basename($_FILES["gambar"]["name"]);
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_dir . $new_gambar);
        if ($gambar && file_exists($target_dir . $gambar)) unlink($target_dir . $gambar);
        $gambar = $new_gambar;
    }

    // Update file jika upload baru
    if (!empty($_FILES['file']['name'])) {
        $target_dir = "../uploads/";
        $new_file = time() . '_' . basename($_FILES["file"]["name"]);
        move_uploaded_file($_FILES["file"]["tmp_name"], $target_dir . $new_file);
        if ($file && file_exists($target_dir . $file)) unlink($target_dir . $file);
        $file = $new_file;
    }

    // Update ke database
    $sql = "UPDATE pengumuman SET judul=?, isi=?, tanggal=?, gambar=?, file=? WHERE id=?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sssssi", $judul, $isi, $tanggal, $gambar, $file, $id);
        if ($stmt->execute()) {
            echo "<script>alert('✅ Pengumuman berhasil diperbarui!'); window.location='pengumuman_crud.php';</script>";
        } else {
            echo "<div class='alert alert-danger'>Terjadi kesalahan: " . htmlspecialchars($stmt->error) . "</div>";
        }
        $stmt->close();
    } else {
        echo "<div class='alert alert-danger'>Query gagal disiapkan: " . htmlspecialchars($conn->error) . "</div>";
    }
}
?>

<div class="card shadow-sm">
  <div class="card-header bg-warning text-white">
    <h5>Edit Pengumuman</h5>
  </div>
  <div class="card-body">
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label fw-bold">Judul Pengumuman</label>
        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Isi Pengumuman</label>
        <textarea name="isi" class="form-control" rows="6" required><?= htmlspecialchars($data['isi']) ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Tanggal Pengumuman</label>
        <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($data['tanggal']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Gambar Saat Ini:</label><br>
        <?php if ($data['gambar']): ?>
          <img src="../uploads/<?= htmlspecialchars($data['gambar']) ?>" width="100">
        <?php else: ?>
          <em>Tidak ada</em>
        <?php endif; ?>
        <input type="file" name="gambar" class="form-control mt-2" accept="image/*">
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">File Lampiran Saat Ini:</label><br>
        <?php if ($data['file']): ?>
          <a href="../uploads/<?= htmlspecialchars($data['file']) ?>" target="_blank">Lihat File</a>
        <?php else: ?>
          <em>Tidak ada</em>
        <?php endif; ?>
        <input type="file" name="file" class="form-control mt-2" accept=".pdf,.doc,.docx,.xls,.xlsx">
      </div>

      <div class="text-end">
        <button type="submit" class="btn btn-warning px-4">💾 Update</button>
        <a href="pengumuman_crud.php" class="btn btn-secondary px-4">Kembali</a>
      </div>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
