<?php
require_once __DIR__ . '/../inc/db.php';
$page_title = "Edit Berita";
include 'header.php';

// Pastikan ada parameter ID
if (!isset($_GET['id'])) {
    echo "<script>alert('ID berita tidak ditemukan!'); window.location='news_crud.php';</script>";
    exit;
}

$id = $_GET['id'];

// Ambil data berita lama
$result = $conn->query("SELECT * FROM berita WHERE id = '$id'");
if (!$result || $result->num_rows == 0) {
    echo "<script>alert('Data berita tidak ditemukan!'); window.location='news_crud.php';</script>";
    exit;
}
$data = $result->fetch_assoc();

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = $_POST['tanggal'];
    $gambar = $data['gambar'];

    // Upload gambar baru (jika ada)
    if (!empty($_FILES['gambar']['name'])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);

        $new_gambar = time() . '_' . basename($_FILES["gambar"]["name"]);
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_dir . $new_gambar);

        // Hapus gambar lama jika ada
        if ($gambar && file_exists($target_dir . $gambar)) unlink($target_dir . $gambar);

        $gambar = $new_gambar;
    }

    // Update database
    $sql = "UPDATE berita SET judul=?, isi=?, tanggal=?, gambar=? WHERE id=?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssssi", $judul, $isi, $tanggal, $gambar, $id);
        if ($stmt->execute()) {
            echo "<script>alert('✅ Berita berhasil diperbarui!'); window.location='news_crud.php';</script>";
        } else {
            echo "<div class='alert alert-danger'>Gagal memperbarui berita: " . htmlspecialchars($stmt->error) . "</div>";
        }
        $stmt->close();
    } else {
        echo "<div class='alert alert-danger'>Kesalahan query: " . htmlspecialchars($conn->error) . "</div>";
    }
}
?>

<div class="card shadow-sm">
  <div class="card-header bg-warning text-white">
    <h5>Edit Berita</h5>
  </div>

  <div class="card-body">
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label fw-bold">Judul Berita</label>
        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Isi Berita</label>
        <textarea name="isi" class="form-control" rows="7" required><?= htmlspecialchars($data['isi']); ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Tanggal Berita</label>
        <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($data['tanggal']); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Gambar Saat Ini:</label><br>
        <?php if ($data['gambar']): ?>
          <img src="../uploads/<?= htmlspecialchars($data['gambar']); ?>" width="100" height="80" class="rounded mb-2">
        <?php else: ?>
          <span class="text-muted">Tidak ada</span>
        <?php endif; ?>
        <input type="file" name="gambar" class="form-control mt-2" accept="image/*">
        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
      </div>

      <div class="text-end">
        <button type="submit" class="btn btn-warning px-4">💾 Update</button>
        <a href="news_crud.php" class="btn btn-secondary px-4">Kembali</a>
      </div>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
