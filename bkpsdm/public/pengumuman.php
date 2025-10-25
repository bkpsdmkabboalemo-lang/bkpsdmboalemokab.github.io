<?php
require_once('../inc/db.php');
include('../inc/header.php');
?>

<div class="container my-5">
  <h2 class="text-center mb-4 fw-bold text-success" data-aos="fade-down">
    Pengumuman Resmi
  </h2>
  <div class="row">

    <?php
    // Ambil data pengumuman dari database
    $query = "SELECT * FROM pengumuman ORDER BY tanggal DESC";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0):
      while ($row = $result->fetch_assoc()):
    ?>
        <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up">
          <div class="card h-100 shadow-sm border-0 rounded-4">
            <?php if (!empty($row['gambar'])): ?>
              <img src="../uploads/<?= $row['gambar'] ?>" 
                   class="card-img-top rounded-top-4" 
                   alt="<?= htmlspecialchars($row['judul']) ?>" 
                   style="height: 200px; object-fit: cover;">
            <?php endif; ?>
            <div class="card-body">
              <h5 class="card-title text-success fw-bold"><?= htmlspecialchars($row['judul']) ?></h5>
              <p class="text-muted small mb-2">
                <i class="bi bi-calendar"></i> <?= date("d M Y", strtotime($row['tanggal'])) ?>
              </p>
              <p class="card-text">
                <?= substr(strip_tags($row['isi']), 0, 120) ?>...
              </p>

              <div class="d-flex justify-content-between">
                <a href="pengumuman_detail.php?id=<?= $row['id'] ?>" 
                   class="btn btn-success btn-sm rounded-pill px-3">
                   <i class="bi bi-eye"></i> Baca Selengkapnya
                </a>

                <?php if (!empty($row['file'])): ?>
                  <a href="../uploads/<?= $row['file'] ?>" 
                     target="_blank" 
                     class="btn btn-outline-primary btn-sm rounded-pill px-3">
                     <i class="bi bi-file-earmark-pdf"></i> Lihat File
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
    <?php
      endwhile;
    else:
      echo "<p class='text-center text-muted'>Belum ada pengumuman yang tersedia.</p>";
    endif;
    ?>

  </div>
</div>

<?php include('../inc/footer.php'); ?>
