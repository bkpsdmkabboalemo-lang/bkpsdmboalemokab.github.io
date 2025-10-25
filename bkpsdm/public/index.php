<?php
require_once('../inc/db.php');
include('../inc/header.php');
?>

<!-- ======= TULISAN BERJALAN ======= -->
<div class="py-2" style="background-color: #222; color: #fff; border-top: 3px solid #006a3e; border-bottom: 3px solid #006a3e;">
  <marquee behavior="scroll" direction="left" scrollamount="5" onmouseover="this.stop();" onmouseout="this.start();">
    <strong>Selamat Datang di Website Resmi BKPSDM Kabupaten Boalemo</strong> &nbsp;&nbsp;
  </marquee>
</div>

<!-- ======= HERO IMAGE ======= -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="asset/img/layar.PNG" class="d-block w-100" style="height: 300px; object-fit: cover;" alt="BKPSDM Boalemo">
    </div>
  </div>
</div>

<!-- ==== SAMBUTAN ==== -->
<section class="py-5" style="background: linear-gradient(to bottom right, #eafaf1, #d4f0df); border-top: 4px solid #00984a; border-bottom: 4px solid #00984a;" data-aos="fade-up">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-4 text-center mb-4 mb-md-0">
        <img src="asset/img/kepala_bkpsdm.png" alt="Kepala BKPSDM" class="img-fluid rounded-circle shadow-sm" style="max-width: 200px;">
        <h6 class="mt-3 fw-bold text-dark">Kepala BKPSDM</h6>
        <p class="text-muted small">Kabupaten Boalemo</p>
      </div>
      <div class="col-md-8">
        <h3 class="fw-bold text-success mb-3">Sambutan Kepala BKPSDM</h3>
        <p class="fs-6 text-dark" style="line-height: 1.8;">
          Assalamu’alaikum warahmatullahi wabarakatuh.<br><br>
          Selamat datang di situs resmi Badan Kepegawaian dan Pengembangan Sumber Daya Manusia (BKPSDM) Kabupaten Boalemo.
          Kami hadir untuk memberikan pelayanan terbaik dalam urusan kepegawaian dan pengembangan kompetensi aparatur.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ==== BERITA TERKINI ==== -->
<section class="py-5" style="background-color: #f9f9f9; border-top: 3px solid #00984a;">
  <div class="container">
    <h3 class="text-center fw-bold text-success mb-4" data-aos="fade-down">Berita Terkini</h3>
    <div class="row">
      <?php
      $query = "SELECT * FROM berita ORDER BY tanggal DESC LIMIT 3";
      $result = $conn->query($query);

      if ($result && $result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
      ?>
          <div class="col-md-4 mb-4" data-aos="fade-up">
            <div class="card h-100 shadow-sm border-0">
              <?php if (!empty($row['gambar'])): ?>
                <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul']) ?>" style="height: 200px; object-fit: cover;">
              <?php endif; ?>
              <div class="card-body">
                <h6 class="fw-bold"><?= htmlspecialchars($row['judul']) ?></h6>
                <p class="text-muted small"><i class="bi bi-calendar"></i> <?= date("d M Y", strtotime($row['tanggal'])) ?></p>
                <p><?= substr(strip_tags($row['isi']), 0, 100) ?>...</p>
                <a href="berita_detail.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm rounded-pill">Baca Selengkapnya</a>
              </div>
            </div>
          </div>
      <?php endwhile; else: ?>
        <p class="text-center text-muted">Belum ada berita terbaru.</p>
      <?php endif; ?>
    </div>
    <div class="text-center mt-3">
      <a href="berita.php" class="btn btn-outline-success rounded-pill px-4">Lihat Semua Berita</a>
    </div>
  </div>
</section>

<!-- ==== PENGUMUMAN TERKINI ==== -->
<section class="py-5" style="background-color: #ffffff; border-top: 3px solid #00984a;">
  <div class="container">
    <h3 class="text-center fw-bold text-success mb-4" data-aos="fade-down">Pengumuman Terkini</h3>
    <div class="row">
      <?php
      $query = "SELECT * FROM pengumuman ORDER BY tanggal DESC LIMIT 3";
      $result = $conn->query($query);

      if ($result && $result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
      ?>
          <div class="col-md-4 mb-4" data-aos="fade-up">
            <div class="card h-100 shadow-sm border-0">
              <?php if (!empty($row['gambar'])): ?>
                <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul']) ?>" style="height: 200px; object-fit: cover;">
              <?php endif; ?>
              <div class="card-body">
                <h6 class="fw-bold"><?= htmlspecialchars($row['judul']) ?></h6>
                <p class="text-muted small"><i class="bi bi-calendar"></i> <?= date("d M Y", strtotime($row['tanggal'])) ?></p>
                <p><?= substr(strip_tags($row['isi']), 0, 100) ?>...</p>
                <a href="pengumuman_detail.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm rounded-pill">Baca Selengkapnya</a>
              </div>
            </div>
          </div>
      <?php endwhile; else: ?>
        <p class="text-center text-muted">Belum ada pengumuman terbaru.</p>
      <?php endif; ?>
    </div>
    <div class="text-center mt-3">
      <a href="pengumuman.php" class="btn btn-outline-success rounded-pill px-4">Lihat Semua Pengumuman</a>
    </div>
  </div>
</section>

<!-- ==== GALERI SLIDE OTOMATIS ==== -->
<section class="container my-5" data-aos="fade-up">
  <h3 class="text-center fw-bold text-success mb-4">Galeri Kegiatan BKPSDM</h3>

  <?php
  $galeri = [];
  $berita = $conn->query("SELECT gambar, judul, tanggal FROM berita WHERE gambar != '' ORDER BY tanggal DESC LIMIT 10");
  $pengumuman = $conn->query("SELECT gambar, judul, tanggal FROM pengumuman WHERE gambar != '' ORDER BY tanggal DESC LIMIT 10");

  if ($berita) {
    while ($b = $berita->fetch_assoc()) {
      $galeri[] = $b;
    }
  }

  if ($pengumuman) {
    while ($p = $pengumuman->fetch_assoc()) {
      $galeri[] = $p;
    }
  }

  usort($galeri, function($a, $b) {
    return strtotime($b['tanggal']) - strtotime($a['tanggal']);
  });
  ?>

  <?php if (!empty($galeri)): ?>
    <div id="galeriCarousel" class="carousel slide shadow-lg border border-success rounded" data-bs-ride="carousel" data-bs-interval="3500">
      <div class="carousel-inner">
        <?php $active = true; foreach ($galeri as $g): ?>
          <div class="carousel-item <?= $active ? 'active' : '' ?>">
            <img src="../uploads/<?= htmlspecialchars($g['gambar']) ?>" 
                 class="d-block w-100 rounded" 
                 style="height: 400px; object-fit: cover;" 
                 alt="<?= htmlspecialchars($g['judul']) ?>">
            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 p-2">
              <h6 class="fw-bold text-light"><?= htmlspecialchars($g['judul']) ?></h6>
              <p class="small text-light"><?= date("d M Y", strtotime($g['tanggal'])) ?></p>
            </div>
          </div>
        <?php $active = false; endforeach; ?>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#galeriCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bg-dark rounded-circle p-2"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#galeriCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon bg-dark rounded-circle p-2"></span>
      </button>
    </div>

    <div class="text-center mt-4">
      <a href="galeri.php" class="btn btn-outline-success rounded-pill px-4">
        <i class="bi bi-images"></i> Lihat Semua Galeri
      </a>
    </div>
  <?php else: ?>
    <p class="text-center text-muted">Belum ada gambar untuk ditampilkan di galeri.</p>
  <?php endif; ?>
</section>

<?php include('../inc/footer.php'); ?>
