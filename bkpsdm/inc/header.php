<?php
require_once 'db.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BKPSDM Kabupaten Boalemo</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


  <!-- CSS Utama -->
  <link href="<?php echo $base_url; ?>asset/css/style.css" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" href="<?php echo $base_url; ?>asset/img/logo_boalemo.png" type="image/png">
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top" style="background-color: #0d5c3d;">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="<?php echo $base_url; ?>index.php">
      <img src="<?php echo $base_url; ?>asset/img/logo_boalemo.png" alt="Logo Boalemo" width="40" height="40" class="me-2 rounded-circle bg-light p-1">
      <span class="fw-bold">BKPSDM Kab. Boalemo</span>
    </a>

    <!-- Toggle untuk mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link <?= ($current_page=='index.php'?'active':'') ?>" href="<?php echo $base_url; ?>index.php">Home</a>
        </li>

        <!-- Dropdown PROFIL -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="profilDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
  Profil <i class="bi bi-caret-down-fill ms-1 small"></i>
</a>

          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?php echo $base_url; ?>visi-misi.php">Visi & Misi BKPSDM</a></li>
            <li><a class="dropdown-item" href="<?php echo $base_url; ?>struktur.php">Struktur Organisasi</a></li>
            <li><a class="dropdown-item" href="<?php echo $base_url; ?>mars-korpri.php">Mars Korpri</a></li>
          </ul>
        </li>

        <!-- Dropdown PUBLIKASI -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center <?= ($current_page=='berita.php' || $current_page=='pengumuman.php' ? 'active' : '') ?>" 
             href="#" id="publikasiDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Publikasi <i class="bi bi-caret-down-fill ms-1 small"></i>
          </a>
          <ul class="dropdown-menu" aria-labelledby="publikasiDropdown">
            <li><a class="dropdown-item" href="<?php echo $base_url; ?>berita.php">Berita</a></li>
            <li><a class="dropdown-item" href="<?php echo $base_url; ?>pengumuman.php">Pengumuman</a></li>
          </ul>
        </li>

        <!-- Dropdown REGULASI -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center <?= ($current_page=='uu.php' || $current_page=='pp.php' || $current_page=='perka-bkn.php' || $current_page=='surat-edaran.php' ? 'active' : '') ?>" 
             href="#" id="regulasiDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Regulasi <i class="bi bi-caret-down-fill ms-1 small"></i>
          </a>
          <ul class="dropdown-menu" aria-labelledby="regulasiDropdown">
            <li><a class="dropdown-item" href="<?php echo $base_url; ?>uu.php">Undang-Undang</a></li>
            <li><a class="dropdown-item" href="<?php echo $base_url; ?>pp.php">Peraturan Pemerintah</a></li>
            <li><a class="dropdown-item" href="<?php echo $base_url; ?>perka-bkn.php">Peraturan Kepala BKN</a></li>
            <li><a class="dropdown-item" href="<?php echo $base_url; ?>surat-edaran.php">Surat Edaran</a></li>
          </ul>
        </li>
     
        <!-- Dropdown LAYANAN -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center" 
             href="#" id="layananDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Layanan <i class="bi bi-caret-down-fill ms-1 small"></i>
          </a>
          <ul class="dropdown-menu" aria-labelledby="layananDropdown">
            <li><a class="dropdown-item" href="https://simpeg.bkpsdmboalemo.go.id" target="_blank">SIMPEG</a></li>
            <li><a class="dropdown-item" href="https://siasn.bkn.go.id" target="_blank">SIASN</a></li>
            <li><a class="dropdown-item" href="https://ekinerja.bkpsdmboalemo.go.id" target="_blank">E-Kinerja</a></li>
          </ul>
        </li>
      </ul>

      <!-- 🔍 FORM PENCARIAN -->
      <form class="d-flex ms-3 my-2 my-lg-0" role="search" method="GET" action="<?php echo $base_url; ?>search.php">
        <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Cari..." aria-label="Cari">
        <button class="btn btn-light btn-sm" type="submit"><i class="bi bi-search"></i></button>
      </form>

      <!-- Tombol Login -->
      <a class="nav-link btn btn-light text-success fw-bold ms-lg-3 py-1 px-3" href="<?php echo $base_url; ?>../admin/login.php">
        <i class="bi bi-person-circle"></i> Login
      </a>
    </div>
  </div>
</nav>

<!-- Script agar dropdown muncul saat hover -->
<script>
document.addEventListener("DOMContentLoaded", function(){
  if (window.innerWidth > 991) { // hanya di desktop
    document.querySelectorAll('.navbar .dropdown').forEach(function(dropdown){
      dropdown.addEventListener('mouseenter', function(){
        const toggle = this.querySelector('.dropdown-toggle');
        const menu = this.querySelector('.dropdown-menu');
        toggle.classList.add('show');
        menu.classList.add('show');
      });
      dropdown.addEventListener('mouseleave', function(){
        const toggle = this.querySelector('.dropdown-toggle');
        const menu = this.querySelector('.dropdown-menu');
        toggle.classList.remove('show');
        menu.classList.remove('show');
      });
    });
  }
});
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
