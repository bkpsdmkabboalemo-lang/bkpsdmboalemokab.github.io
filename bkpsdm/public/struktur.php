<?php
require_once __DIR__ . '/../inc/db.php';
include __DIR__ . '/../inc/header.php';

$query = "SELECT struktur_gambar FROM profil LIMIT 1";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $profil = $result->fetch_assoc();
} else {
    $profil = null;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struktur Organisasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4 text-center">
    <h3 class="fw-bold mb-4 text-success">Struktur Organisasi</h3>

    <?php if ($profil && !empty($profil['struktur_gambar'])): ?>
        <div class="card p-4 shadow-sm bg-white">
            <img src="../uploads/<?= htmlspecialchars($profil['struktur_gambar']) ?>" class="img-fluid" alt="Struktur Organisasi BKPSDM">
        </div>
    <?php else: ?>
        <div class="alert alert-warning mt-3">Gambar struktur organisasi belum tersedia.</div>
    <?php endif; ?>
</div>
</body>
</html>
<?php include __DIR__ . '/../inc/footer.php'; ?>