<?php
require_once __DIR__ . '/../inc/db.php';
include 'header.php';

// Ambil semua data regulasi
$result = $conn->query("SELECT * FROM regulasi ORDER BY kategori ASC, tahun DESC, id DESC");
?>

<div class="card shadow-sm">
  <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Kelola Regulasi</h5>
    <a href="regulasi_tambah.php" class="btn btn-light btn-sm">+ Tambah Regulasi</a>
  </div>

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-success text-center">
          <tr>
            <th>No</th>
            <th>Kategori</th>
            <th>Nomor</th>
            <th>Tahun</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Tanggal Upload</th>
            <th>Berkas</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php $no = 1; while($row = $result->fetch_assoc()): ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td class="text-center">
                  <?php
                    switch ($row['kategori']) {
                      case 'UU': echo '<span class="badge bg-primary">UU</span>'; break;
                      case 'PP': echo '<span class="badge bg-info text-dark">PP</span>'; break;
                      case 'Perka BKN': echo '<span class="badge bg-warning text-dark">Perka BKN</span>'; break;
                      case 'Surat Edaran': echo '<span class="badge bg-secondary">Surat Edaran</span>'; break;
                      default: echo htmlspecialchars($row['kategori']);
                    }
                  ?>
                </td>
                <td class="text-center"><?= htmlspecialchars($row['nomor']) ?></td>
                <td class="text-center"><?= htmlspecialchars($row['tahun']) ?></td>
                <td><?= htmlspecialchars($row['judul']) ?></td>
                <td><?= nl2br(htmlspecialchars(substr($row['deskripsi'], 0, 100))) ?>...</td>
                <td class="text-center"><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                <td class="text-center">
                  <?php if (!empty($row['file'])): ?>
                    <a href="../uploads/files/<?= htmlspecialchars($row['file']) ?>" target="_blank" class="btn btn-primary btn-sm">📄 Lihat</a>
                  <?php else: ?>
                    <span class="text-muted">Tidak ada</span>
                  <?php endif; ?>
                </td>
                <td class="text-center">
                  <a href="regulasi_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                  <a href="regulasi_hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus regulasi ini?')">🗑️ Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="9" class="text-center text-muted">Belum ada data regulasi.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
