<?php
// Pastikan file ini hanya di-include sekali
if (!defined('FOOTER_INCLUDED')) {
  define('FOOTER_INCLUDED', true);
?>
<!-- FOOTER -->
<footer>
  <div class="container text-center text-md-start">
    <div class="row">
      <div class="col-md-5 mb-4">
        <h5 class="fw-bold text-success">BKPSDM Kabupaten Boalemo</h5>
        <p class="small">
          Badan Kepegawaian dan Pengembangan Sumber Daya Manusia Kabupaten Boalemo berkomitmen meningkatkan kualitas aparatur sipil negara demi pelayanan publik yang prima.
        </p>
      </div>

      <div class="col-md-4 mb-4">
        <h6 class="fw-bold text-success">Kontak Kami</h6>
        <ul class="list-unstyled small">
          <li><i class="bi bi-geo-alt-fill me-2"></i>Jl. Rasjid P.Musa, Hungayonaa, Tilamuta, Boalemo</li>
          <li><i class="bi bi-telephone-fill me-2"></i>0815-4312-1134</li>
          <li><i class="bi bi-envelope-fill me-2"></i>bkpsdmkabboalemo@gmail.com</li>
        </ul>
      </div>

      <div class="col-md-3 mb-4">
        <h6 class="fw-bold text-success">Ikuti Kami</h6>

        <!-- Ganti link di bawah ini sesuai akun resmi -->
        <a href="https://www.facebook.com/bkpsdmboalemo" target="_blank" class="me-3 text-decoration-none text-dark">
          <i class="bi bi-facebook fs-4"></i>
        </a>

        <a href="https://www.instagram.com/bkpsdmboalemo" target="_blank" class="me-3 text-decoration-none text-dark">
          <i class="bi bi-instagram fs-4"></i>
        </a>

        <a href="https://twitter.com/bkpsdmboalemo" target="_blank" class="me-3 text-decoration-none text-dark">
          <i class="bi bi-twitter-x fs-4"></i>
        </a>

        <a href="https://www.youtube.com/@bkpsdmboalemo" target="_blank" class="text-decoration-none text-dark">
          <i class="bi bi-youtube fs-4"></i>
        </a>
      </div>
    </div>

    <hr class="border-secondary">
    <p class="text-center small mb-0">
      &copy; <?= date('Y') ?> BKPSDM Kabupaten Boalemo. All Rights Reserved.
    </p>
  </div>
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ once: true });
</script>

</body>
</html>
<?php } ?>
