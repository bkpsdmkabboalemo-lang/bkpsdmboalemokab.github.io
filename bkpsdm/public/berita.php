<?php
require_once('../inc/db.php');
include('../inc/header.php');
?>

<div class="container my-5">
  <h2 class="text-center mb-4 fw-bold text-success" data-aos="fade-down">
    Berita Terkini
  </h2>
  <div class="row">

    <?php
    $query = "SELECT * FROM berita ORDER BY tanggal DESC";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0):
      while ($row = $result->fetch_assoc()):
    ?>
        <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up">
          <div class="card h-100 shadow-sm">
            <?php if (!empty($row['gambar'])): ?>
              <img src="../uploads/<?= $row['gambar'] ?>" class="card-img-top" alt="<?= $row['judul'] ?>" style="height: 200px; object-fit: cover;">
            <?php endif; ?>
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($row['judul']) ?></h5>
              <p class="text-muted small mb-2"><i class="bi bi-calendar"></i> <?= date("d M Y", strtotime($row['tanggal'])) ?></p>
              <p class="card-text">
                <?= substr(strip_tags($row['isi']), 0, 120) ?>...
              </p>
              <a href="berita_detail.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm rounded-pill px-3">Baca Selengkapnya</a>
            </div>
          </div>
        </div>
    <?php
      endwhile;
    else:
      echo "<p class='text-center text-muted'>Belum ada berita yang tersedia.</p>";
    endif;
    ?>

  </div>
</div>

<?php include('../inc/footer.php'); ?>
