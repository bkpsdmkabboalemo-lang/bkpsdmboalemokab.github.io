<?php
require_once __DIR__ . '/../inc/db.php';
include 'header.php';
?>

<div class="container my-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold text-success">Regulasi Kepegawaian</h2>
    <p class="text-muted">Kumpulan peraturan, surat edaran, dan dokumen resmi terkait kepegawaian.</p>
  </div>

  <div class="row g-4">
    <!-- Undang-Undang -->
    <div class="col-md-6 col-lg-3">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body text-center">
          <div class="display-4 text-success mb-3">⚖️</div>
          <h5 class="fw-bold">Undang-Undang</h5>
          <p class="text-muted small">Kumpulan undang-undang yang menjadi dasar hukum kepegawaian.</p>
          <a href="uu.php" class="btn btn-success btn-sm w-100">Lihat Daftar</a>
        </div>
      </div>
    </div>

    <!-- Peraturan Pemerintah -->
    <div class="col-md-6 col-lg-3">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body text-center">
          <div class="display-4 text-success mb-3">📜</div>
          <h5 class="fw-bold">Peraturan Pemerintah</h5>
          <p class="text-muted small">Daftar peraturan pemerintah yang mengatur bidang kepegawaian.</p>
          <a href="pp.php" class="btn btn-success btn-sm w-100">Lihat Daftar</a>
        </div>
      </div>
    </div>

    <!-- Peraturan Kepala BKN -->
    <div class="col-md-6 col-lg-3">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body text-center">
          <div class="display-4 text-success mb-3">🏛️</div>
          <h5 class="fw-bold">Peraturan Kepala BKN</h5>
          <p class="text-muted small">Kumpulan Peraturan Kepala Badan Kepegawaian Negara (BKN).</p>
          <a href="perka-bkn.php" class="btn btn-success btn-sm w-100">Lihat Daftar</a>
        </div>
      </div>
    </div>

    <!-- Surat Edaran -->
    <div class="col-md-6 col-lg-3">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body text-center">
          <div class="display-4 text-success mb-3">✉️</div>
          <h5 class="fw-bold">Surat Edaran</h5>
          <p class="text-muted small">Daftar surat edaran resmi dari instansi terkait kepegawaian.</p>
          <a href="surat-edaran.php" class="btn btn-success btn-sm w-100">Lihat Daftar</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
