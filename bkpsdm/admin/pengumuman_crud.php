<?php
require_once __DIR__ . '/../inc/db.php';
include 'header.php';
$result = $conn->query("SELECT * FROM pengumuman ORDER BY id DESC");
?>

<div class="card shadow-sm">
  <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Kelola Pengumuman</h5>
    <a href="pengumuman_tambah.php" class="btn btn-light btn-sm">+ Tambah Pengumuman</a>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-success text-center">
          <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): $no=1; while($row=$result->fetch_assoc()): ?>
            <tr>
              <td class="text-center"><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['judul']) ?></td>
              <td><?= nl2br(substr($row['isi'],0,100)) ?>...</td>
              <td class="text-center"><?= date('d-m-Y',strtotime($row['tanggal'])) ?></td>
              <td class="text-center">
                <a href="pengumuman_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="pengumuman_hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm">Hapus</a>
              </td>
            </tr>
          <?php endwhile; else: ?>
            <tr><td colspan="5" class="text-center text-muted">Belum ada pengumuman.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
