<?php
require_once __DIR__ . '/../inc/db.php';
$page_title = "Edit Regulasi";
include 'header.php';

if (!isset($_GET['id'])) die("ID tidak ditemukan");
$id = intval($_GET['id']);

// Ambil data lama
$stmt = $conn->prepare("SELECT * FROM regulasi WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) die("<div class='alert alert-danger'>Data tidak ditemukan</div>");

// Update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kategori = $_POST['kategori'];
    $nomor = $_POST['nomor'];
    $tahun = $_POST['tahun'];
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];
    $file = $data['file'];

    // Upload file baru (jika ada)
    if (!empty($_FILES['file']['name'])) {
        $allowed_ext = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);

        $file_name = $_FILES["file"]["name"];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_ext)) {
            if (!empty($data['file']) && file_exists($target_dir . $data['file'])) {
                unlink($target_dir . $data['file']); // hapus file lama
            }
            $file = time() . '_' . basename($file_name);
            move_uploaded_file($_FILES["file"]["tmp_name"], $target_dir . $file);
        } else {
            echo "<div class='alert alert-danger'>Format file tidak valid!</div>";
        }
    }

    $stmt = $conn->prepare("UPDATE regulasi SET kategori=?, nomor=?, tahun=?, judul=?, deskripsi=?, tanggal=?, file=? WHERE id=?");
    $stmt->bind_param("sssssssi", $kategori, $nomor, $tahun, $judul, $deskripsi, $tanggal, $file, $id);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Data berhasil diperbarui!'); window.location='regulasi_crud.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal update: " . htmlspecialchars($stmt->error) . "</div>";
    }
}
?>

<div class="card shadow-sm">
  <div class="card-header bg-warning text-white"><h5>Edit Regulasi</h5></div>
  <div class="card-body">
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label fw-bold">Kategori</label>
        <select name="kategori" class="form-select" required>
          <option value="UU" <?= ($data['kategori']=='UU')?'selected':'' ?>>Undang-Undang</option>
          <option value="PP" <?= ($data['kategori']=='PP')?'selected':'' ?>>Peraturan Pemerintah</option>
          <option value="Perka BKN" <?= ($data['kategori']=='Perka BKN')?'selected':'' ?>>Peraturan Kepala BKN</option>
          <option value="Surat Edaran" <?= ($data['kategori']=='Surat Edaran')?'selected':'' ?>>Surat Edaran</option>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label fw-bold">Nomor</label>
          <input type="text" name="nomor" value="<?= htmlspecialchars($data['nomor']) ?>" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label fw-bold">Tahun</label>
          <input type="text" name="tahun" value="<?= htmlspecialchars($data['tahun']) ?>" class="form-control" maxlength="4" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Judul</label>
        <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="6" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Tanggal</label>
        <input type="date" name="tanggal" value="<?= htmlspecialchars($data['tanggal']) ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">File Regulasi (kosongkan jika tidak diganti)</label><br>
        <?php if($data['file']): ?>
          <a href="../uploads/<?= htmlspecialchars($data['file']) ?>" target="_blank" class="btn btn-outline-primary btn-sm mb-2">📄 Lihat File Lama</a><br>
        <?php endif; ?>
        <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx">
      </div>

      <div class="text-end">
        <button type="submit" class="btn btn-warning px-4">💾 Update</button>
        <a href="regulasi_crud.php" class="btn btn-secondary px-4">Kembali</a>
      </div>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
