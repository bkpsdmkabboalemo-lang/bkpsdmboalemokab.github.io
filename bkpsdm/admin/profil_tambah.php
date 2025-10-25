<?php
require_once __DIR__ . '/../inc/db.php';
include 'header.php';

if (isset($_POST['simpan'])) {
    $visi = $_POST['visi'];
    $misi = $_POST['misi'];
    $mars_korpri = $_POST['mars_korpri'];
    $struktur_gambar = "";

    // Upload gambar jika ada
    if (!empty($_FILES['struktur_gambar']['name'])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = time() . "_" . basename($_FILES["struktur_gambar"]["name"]);
        $target_file = $target_dir . $file_name;
        move_uploaded_file($_FILES["struktur_gambar"]["tmp_name"], $target_file);
        $struktur_gambar = $file_name;
    }

    $stmt = $conn->prepare("INSERT INTO profil (visi, misi, struktur_gambar, mars_korpri) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $visi, $misi, $struktur_gambar, $mars_korpri);
    $stmt->execute();

    echo "<script>alert('Profil berhasil ditambahkan!'); window.location='profil_crud.php';</script>";
}
?>

<div class="container py-4">
  <h3 class="fw-bold text-success mb-4 text-center">Tambah Profil BKPSDM</h3>

  <form method="post" enctype="multipart/form-data" class="card p-4 shadow-sm bg-white">
    <div class="mb-3">
      <label class="form-label fw-bold">Visi</label>
      <textarea name="visi" class="form-control" rows="3" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Misi</label>
      <textarea name="misi" class="form-control" rows="4" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Struktur Organisasi (Gambar)</label>
      <input type="file" name="struktur_gambar" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Mars Korpri</label>
      <textarea name="mars_korpri" class="form-control" rows="4" required></textarea>
    </div>

    <div class="text-center">
      <button type="submit" name="simpan" class="btn btn-success px-4 rounded-pill">
        <i class="bi bi-save"></i> Simpan
      </button>
      <a href="profil_crud.php" class="btn btn-secondary px-4 rounded-pill">Kembali</a>
    </div>
  </form>
</div>

<?php include 'footer.php'; ?>
