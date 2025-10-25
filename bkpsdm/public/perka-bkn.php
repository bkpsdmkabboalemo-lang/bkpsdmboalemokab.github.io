<?php
require_once __DIR__ . '/../inc/db.php';
include('../inc/header.php');

// Ambil data regulasi kategori Perka BKN
$result = $conn->query("SELECT * FROM regulasi WHERE kategori='Perka BKN' ORDER BY tahun DESC, id DESC");
?>

<div class="container my-5">
  <div class="text-center mb-4">
    <h2 class="fw-bold text-success">Peraturan Kepala BKN</h2>
    <p class="text-muted">Daftar peraturan Kepala Badan Kepegawaian Negara.</p>
  </div>

  <?php if ($result && $result->num_rows > 0): ?>
    <div class="table-responsive shadow-sm">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-success text-center">
          <tr>
            <th>No</th>
            <th>Nomor</th>
            <th>Tahun</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Berkas</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; while($row=$result->fetch_assoc()): ?>
          <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td class="text-center"><?= htmlspecialchars($row['nomor']) ?></td>
            <td class="text-center"><?= htmlspecialchars($row['tahun']) ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= nl2br(htmlspecialchars(substr($row['deskripsi'],0,100))) ?>...</td>
            <td class="text-center">
              <?php if(!empty($row['file'])): ?>
                <a href="../uploads/<?= htmlspecialchars($row['file']) ?>" target="_blank" class="btn btn-primary btn-sm">📄 Lihat</a>

              <?php else: ?>
                <span class="text-muted">Tidak ada</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="alert alert-warning text-center">Belum ada data Perka BKN.</div>
  <?php endif; ?>
</div>

<?php include('../inc/footer.php'); ?>

