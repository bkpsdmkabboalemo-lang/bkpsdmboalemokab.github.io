<?php
require_once __DIR__ . '/../inc/db.php';
include 'header.php';

// Ambil data berita
$result = $conn->query("SELECT * FROM berita ORDER BY id DESC");
?>

<!-- Favicon -->
<link rel="icon" href="http://localhost/bkpsdm/public/asset/img/logo_boalemo.png" type="image/png">

<div class="card shadow-sm">
  <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Kelola Berita</h5>
    <a href="news_tambah.php" class="btn btn-light btn-sm">+ Tambah Berita</a>
  </div>

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-success">
          <tr class="text-center">
            <th width="5%">No</th>
            <th width="20%">Judul</th>
            <th width="35%">Isi</th>
            <th width="15%">Tanggal</th>
            <th width="15%">Gambar</th>
            <th width="10%">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['judul']); ?></td>
                <td><?= nl2br(htmlspecialchars(substr($row['isi'], 0, 100))) . '...'; ?></td>
                <td class="text-center"><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                <td class="text-center">
                  <?php if (!empty($row['gambar'])): ?>
                    <img src="../uploads/<?= htmlspecialchars($row['gambar']); ?>" alt="Gambar" width="80" height="60" class="rounded">
                  <?php else: ?>
                    <span class="text-muted">Tidak ada</span>
                  <?php endif; ?>
                </td>
                <td class="text-center">
                  <a href="news_edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                  <a href="news_hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus berita ini?')">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center text-muted">Belum ada berita.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
