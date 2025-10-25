<?php
// hash_generator.php
// Akses: http://localhost/bkpsdm/admin/hash_generator.php
$hash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    $pw = $_POST['password'];
    if ($pw !== '') {
        $hash = password_hash($pw, PASSWORD_DEFAULT);
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Hash Generator - BKPSDM</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card mx-auto" style="max-width:640px;">
    <div class="card-body">
      <h5 class="card-title">Password Hash Generator</h5>
      <p class="text-muted">Masukkan password lalu tekan <strong>Generate</strong>. Salin hasil hash ke phpMyAdmin atau gunakan file register_admin.php.</p>

      <form method="post" class="mb-3">
        <div class="mb-2">
          <label class="form-label">Password</label>
          <input type="text" name="password" class="form-control" required placeholder="misal: admin123">
        </div>
        <button class="btn btn-success">Generate</button>
        <a href="register_admin.php" class="btn btn-outline-primary ms-2">Langsung buat admin</a>
      </form>

      <?php if ($hash): ?>
        <div class="mb-2">
          <label class="form-label">Hash (salin ke database)</label>
          <textarea class="form-control" rows="3" readonly onclick="this.select()"><?= htmlspecialchars($hash) ?></textarea>
        </div>
        <div class="alert alert-warning small">
          **Tip:** Simpan hash ini. Setelah selesai, hapus file <code>hash_generator.php</code> dari server agar tidak disalahgunakan.
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
