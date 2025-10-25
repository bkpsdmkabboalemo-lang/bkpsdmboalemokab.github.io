<?php
require_once __DIR__ . '/../inc/db.php';
include 'header.php';

// === Hapus data ===
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $data = $conn->query("SELECT struktur_gambar FROM profil WHERE id=$id")->fetch_assoc();

    if (!empty($data['struktur_gambar']) && file_exists("../uploads/" . $data['struktur_gambar'])) {
        unlink("../uploads/" . $data['struktur_gambar']);
    }

    $conn->query("DELETE FROM profil WHERE id=$id");
    echo "<script>alert('Data profil berhasil dihapus!'); window.location='profil_crud.php';</script>";
    exit;
}

// === Ambil data profil ===
$result = $conn->query("SELECT * FROM profil ORDER BY id DESC");
?>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-success mb-0">Kelola Profil BKPSDM</h3>
    <a href="profil_tambah.php" class="btn btn-success rounded-pill">
      <i class="bi bi-plus-circle"></i> Tambah Profil
    </a>
  </div>

  <div class="table-responsive shadow-sm">
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-success text-center">
        <tr>
          <th>No</th>
          <th>Visi</th>
          <th>Misi</th>
          <th>Struktur</th>
          <th>Mars Korpri</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; while($row=$result->fetch_assoc()): ?>
        <tr>
          <td class="text-center"><?= $no++ ?></td>
          <td><?= nl2br(htmlspecialchars(substr($row['visi'],0,100))) ?>...</td>
          <td><?= nl2br(htmlspecialchars(substr($row['misi'],0,100))) ?>...</td>
          <td class="text-center">
            <?php if(!empty($row['struktur_gambar'])): ?>
              <img src="../uploads/<?= htmlspecialchars($row['struktur_gambar']) ?>" style="width:80px;height:auto;" class="rounded shadow-sm">
            <?php else: ?>
              <span class="text-muted">-</span>
            <?php endif; ?>
          </td>
          <td><?= nl2br(htmlspecialchars(substr($row['mars_korpri'],0,80))) ?>...</td>
          <td class="text-center">
            <a href="profil_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm rounded-pill px-3">
              <i class="bi bi-pencil-square"></i> Edit
            </a>
            <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" class="btn btn-danger btn-sm rounded-pill px-3">
              <i class="bi bi-trash"></i> Hapus
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
