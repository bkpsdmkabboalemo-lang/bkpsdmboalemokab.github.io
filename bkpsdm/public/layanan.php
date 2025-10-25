<?php
require_once __DIR__ . '/../inc/config.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Layanan Digital BKPSDM Boalemo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <style>
    body { background-color: #f2f2f2; font-family: 'Segoe UI', sans-serif; }
    .card { border: none; transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .card:hover { transform: translateY(-5px); box-shadow: 0 6px 15px rgba(0,0,0,0.1); }
    .icon-box {
      width: 80px; height: 80px;
      display: flex; align-items: center; justify-content: center;
      background-color: #e0e0e0; border-radius: 50%;
      margin: 0 auto 15px; font-size: 40px; color: #027a52;
    }
  </style>
</head>
<body>

<?php include __DIR__ . '/navbar.php'; ?>

<div class="container py-5">
  <div class="text-center mb-5" data-aos="fade-up">
    <h2 class="fw-bold text-success">Layanan Digital BKPSDM Boalemo</h2>
    <p class="text-muted">Pusat informasi dan sistem layanan kepegawaian terintegrasi</p>
  </div>

  <div class="row g-4">
    <!-- SIMPEG -->
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
      <div class="card text-center bg-white p-4 rounded-4 shadow-sm">
        <div class="icon-box"><i class="bi bi-person-badge"></i></div>
        <h5 class="fw-bold">SIMPEG</h5>
        <p class="text-muted">Sistem Informasi Kepegawaian</p>
        <a href="simpeg.php" class="btn btn-success btn-sm">Lihat Detail</a>
      </div>
    </div>

    <!-- SIASN -->
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
      <div class="card text-center bg-white p-4 rounded-4 shadow-sm">
        <div class="icon-box"><i class="bi bi-diagram-3"></i></div>
        <h5 class="fw-bold">SIASN</h5>
        <p class="text-muted">Sistem Informasi ASN Nasional</p>
        <a href="siasn.php" class="btn btn-success btn-sm">https://siasn-instansi.bkn.go.id/</a>
      </div>
    </div>

    <!-- E-Kinerja -->
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
      <div class="card text-center bg-white p-4 rounded-4 shadow-sm">
        <div class="icon-box"><i class="bi bi-clipboard-check"></i></div>
        <h5 class="fw-bold">E-Kinerja</h5>
        <p class="text-muted">Pelaporan Kinerja ASN</p>
        <a href="ekinerja.php" class="btn btn-success btn-sm">Lihat Detail</a>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../inc/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 1000, once: true });</script>
</body>
</html>
