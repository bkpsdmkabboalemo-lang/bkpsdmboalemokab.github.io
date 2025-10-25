<?php
require_once __DIR__ . '/../inc/db.php';
$page_title = "Tambah Regulasi";
include 'header.php';

// Proses simpan regulasi baru
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kategori = $_POST['kategori'];
    $nomor = $_POST['nomor'];
    $tahun = $_POST['tahun'];
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];

    // Upload file (opsional)
    $file = '';
    if (!empty($_FILES['file']['name'])) {
        $allowed_ext = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);

        $file_name = $_FILES["file"]["name"];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_ext)) {
            $file = time() . '_' . basename($file_name);
            move_uploaded_file($_FILES["file"]["tmp_name"], $target_dir . $file);
        } else {
            echo "<div class='alert alert-danger'>Format file tidak didukung!</div>";
        }
    }

    $sql = "INSERT INTO regulasi (kategori, nomor, tahun, judul, deskripsi, tanggal, file) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sssssss", $kategori, $nomor, $tahun, $judul, $deskripsi, $tanggal, $file);
        if ($stmt->execute()) {
            echo "<script>alert('✅ Regulasi berhasil ditambahkan!'); window.location='regulasi_crud.php';</script>";
        } else {
            echo "<div class='alert alert-danger'>Gagal menyimpan data: " . htmlspecialchars($stmt->error) . "</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Kesalahan query: " . htmlspecialchars($conn->error) . "</div>";
    }
}
?>

<div class="card shadow-sm">
  <div class="card-header bg-success text-white"><h5>Tambah Regulasi</h5></div>
  <div class="card-body">
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label fw-bold">Kategori</label>
        <select name="kategori" class="form-select" required>
          <option value="">-- Pilih Kategori --</option>
          <option value="UU">Undang-Undang</option>
          <option value="PP">Peraturan Pemerintah</option>
          <option value="Perka BKN">Peraturan Kepala BKN</option>
          <option value="Surat Edaran">Surat Edaran</option>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label fw-bold">Nomor</label>
          <input type="text" name="nomor" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label fw-bold">Tahun</label>
          <input type="text" name="tahun" class="form-control" maxlength="4" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Judul</label>
        <input type="text" name="judul" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="6" required></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Tanggal Upload</label>
        <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Upload File (PDF/DOC/XLS)</label>
        <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx">
      </div>

      <div class="text-end">
        <button type="submit" class="btn btn-success px-4">💾 Simpan</button>
        <a href="regulasi_crud.php" class="btn btn-secondary px-4">Kembali</a>
      </div>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
