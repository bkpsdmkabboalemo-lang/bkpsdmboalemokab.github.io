<?php
require_once __DIR__ . '/../inc/db.php';
include 'header.php';

if (!isset($_GET['id'])) {
    header("Location: profil_crud.php");
    exit;
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM profil WHERE id=$id");
$profil = $result->fetch_assoc();

if (!$profil) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='profil_crud.php';</script>";
    exit;
}

if (isset($_POST['update'])) {
    $visi = $_POST['visi'];
    $misi = $_POST['misi'];
    $mars_korpri = $_POST['mars_korpri'];
    $struktur_gambar = $profil['struktur_gambar'];

    // Upload baru jika ada
    if (!empty($_FILES['struktur_gambar']['name'])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = time() . "_" . basename($_FILES["struktur_gambar"]["name"]);
        $target_file = $target_dir . $file_name;
        move_uploaded_file($_FILES["struktur_gambar"]["tmp_name"], $target_file);

        // Hapus lama
        if (!empty($profil['struktur_gambar']) && file_exists("../uploads/" . $profil['struktur_gambar'])) {
            unlink("../uploads/" . $profil['struktur_gambar']);
        }

        $struktur_gambar = $file_name;
    }

    $stmt = $conn->prepare("UPDATE profil SET visi=?, misi=?, struktur_gambar=?, mars_korpri=? WHERE id=?");
    $stmt->bind_param("ssssi", $visi, $misi, $struktur_gambar, $mars_korpri, $id);
    $stmt->execute();

    echo "<script>alert('Profil berhasil diperbarui!'); window.location='profil_crud.php';</script>";
}
?>

<div class="container py-4">
  <h3 class="fw-bold text-success mb-4 text-center">Edit Profil BKPSDM</h3>

  <form method="post" enctype="multipart/form-data" class="card p-4 shadow-sm bg-white">
    <div class="mb-3">
      <label class="form-label fw-bold">Visi</label>
      <textarea name="visi" class="form-control" rows="3" required><?= htmlspecialchars($profil['visi']) ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Misi</label>
      <textarea name="misi" class="form-control" rows="4" required><?= htmlspecialchars($profil['misi']) ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Struktur Organisasi (Gambar)</label><br>
      <?php if (!empty($profil['struktur_gambar'])): ?>
        <img src="../uploads/<?= htmlspecialchars($profil['struktur_gambar']) ?>" class="img-fluid rounded shadow-sm mb-2" style="max-width:400px;">
      <?php endif; ?>
      <input type="file" name="struktur_gambar" class="form-control">
      <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Mars Korpri</label>
      <textarea name="mars_korpri" class="form-control" rows="4" required><?= htmlspecialchars($profil['mars_korpri']) ?></textarea>
    </div>

    <div class="text-center">
      <button type="submit" name="update" class="btn btn-success px-4 rounded-pill">
        <i class="bi bi-save"></i> Update
      </button>
      <a href="profil_crud.php" class="btn btn-secondary px-4 rounded-pill">Kembali</a>
    </div>
  </form>
</div>

<?php include 'footer.php'; ?>
