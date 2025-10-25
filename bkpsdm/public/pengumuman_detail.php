<?php
require_once('../inc/db.php');
include('../inc/header.php');

// --- Ambil data berdasarkan ID ---
if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $query = "SELECT * FROM pengumuman WHERE id = $id";
  $result = $conn->query($query);

  if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
  } else {
    echo "<div class='container my-5 text-center'><h4>Pengumuman tidak ditemukan.</h4></div>";
    include('../inc/footer.php');
    exit;
  }
} else {
  header("Location: pengumuman.php");
  exit;
}
?>

<div class="container my-5" data-aos="fade-up">
  <div class="card border-0 shadow-lg rounded-4">
    <?php if (!empty($row['gambar'])): ?>
      <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" 
           class="card-img-top" 
           alt="<?= htmlspecialchars($row['judul']) ?>" 
           style="max-height: 400px; object-fit: cover;">
    <?php endif; ?>

    <div class="card-body p-4">
      <h2 class="fw-bold text-success"><?= htmlspecialchars($row['judul']) ?></h2>
      <p class="text-muted mb-3"><i class="bi bi-calendar"></i> <?= date("d M Y", strtotime($row['tanggal'])) ?></p>

      <div class="content fs-5" style="line-height: 1.7;">
        <?= nl2br($row['isi']) ?>
      </div>

      <!-- ==== Tombol Lihat File ==== -->
      <?php if (!empty($row['file'])): ?>
        <div class="text-center mt-4">
          <a href="../uploads/<?= htmlspecialchars($row['file']) ?>" 
             target="_blank" 
             class="btn btn-primary rounded-pill px-4 py-2">
             <i class="bi bi-file-earmark-pdf"></i> Lihat File Lampiran
          </a>
        </div>
      <?php endif; ?>

      <hr class="my-4">

      <!-- ==== Bagikan ke Media Sosial ==== -->
      <div class="share-section text-center mb-5">
        <h5 class="fw-bold text-success mb-3">Bagikan Pengumuman Ini</h5>
        <div class="d-flex justify-content-center gap-3">
          <?php
            $url_pengumuman = "http://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
            $judul_pengumuman = urlencode($row['judul']);
          ?>

          <!-- Facebook -->
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($url_pengumuman) ?>" 
             target="_blank" class="btn btn-outline-primary rounded-circle" 
             style="width:45px; height:45px;">
             <i class="fab fa-facebook-f"></i>
          </a>

          <!-- WhatsApp -->
          <a href="https://api.whatsapp.com/send?text=<?= $judul_pengumuman ?>%20<?= urlencode($url_pengumuman) ?>" 
             target="_blank" class="btn btn-outline-success rounded-circle" 
             style="width:45px; height:45px;">
             <i class="fab fa-whatsapp"></i>
          </a>

          <!-- Twitter (X) -->
          <a href="https://twitter.com/intent/tweet?text=<?= $judul_pengumuman ?>&url=<?= urlencode($url_pengumuman) ?>" 
             target="_blank" class="btn btn-outline-info rounded-circle" 
             style="width:45px; height:45px;">
             <i class="fab fa-twitter"></i>
          </a>

          <!-- Telegram -->
          <a href="https://t.me/share/url?url=<?= urlencode($url_pengumuman) ?>&text=<?= $judul_pengumuman ?>" 
             target="_blank" class="btn btn-outline-primary rounded-circle" 
             style="width:45px; height:45px;">
             <i class="fab fa-telegram-plane"></i>
          </a>
        </div>
      </div>

      <a href="pengumuman.php" class="btn btn-outline-success mt-4 rounded-pill px-4">
        ← Kembali ke Daftar Pengumuman
      </a>
    </div>
  </div>
</div>

<?php include('../inc/footer.php'); ?>
