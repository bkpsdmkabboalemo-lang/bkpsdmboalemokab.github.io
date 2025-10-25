<?php
require_once __DIR__ . '/../inc/db.php';
$page_title = "Tambah Berita";
include 'header.php';


// Proses simpan berita
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = $_POST['tanggal']; // Ambil dari input form

    // Upload gambar jika ada
    $gambar = '';
    if (!empty($_FILES['gambar']['name'])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $gambar = time() . '_' . basename($_FILES["gambar"]["name"]);
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_dir . $gambar);
    }

    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO berita (judul, isi, tanggal, gambar) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $judul, $isi, $tanggal, $gambar);

    if ($stmt->execute()) {
        echo "<script>alert('Berita berhasil ditambahkan!'); window.location='news_crud.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Terjadi kesalahan: " . $conn->error . "</div>";
    }
}
?>

<div class="card shadow-sm">
  <div class="card-header bg-success text-white">
    <h5>Tambah Berita</h5>
  </div>
  <div class="card-body">
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Judul Berita</label>
        <input type="text" name="judul" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Isi Berita</label>
        <textarea name="isi" class="form-control" rows="6" required></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Tanggal Berita</label>
        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Gambar (opsional)</label>
        <input type="file" name="gambar" class="form-control" accept="image/*">
      </div>

      <button type="submit" class="btn btn-success">Simpan</button>
      <a href="news_crud.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
