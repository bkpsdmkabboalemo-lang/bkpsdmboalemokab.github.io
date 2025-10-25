<?php
require_once __DIR__ . '/../inc/db.php';
include __DIR__ . '/../inc/header.php';

// Pastikan koneksi berhasil
if (!$conn) {
    die("Koneksi ke database gagal.");
}

// Ambil data profil
$query = $conn->query("SELECT visi, misi FROM profil LIMIT 1");

// Cek apakah query berhasil
if (!$query) {
    die("Query error: " . $conn->error);
}

$data = $query->fetch_assoc();
?>

<div class="container mt-5 mb-5">
    <h2 class="text-center mb-4 fw-bold">Visi & Misi BKPSDM Kabupaten Boalemo</h2>

    <?php if (!empty($data['visi']) || !empty($data['misi'])): ?>
        <div class="mb-4">
            <h4>Visi</h4>
            <p><?= nl2br(htmlspecialchars($data['visi'])) ?></p>
        </div>

        <div>
            <h4>Misi</h4>
            <p><?= nl2br(htmlspecialchars($data['misi'])) ?></p>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            Data visi dan misi belum tersedia di database.
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../inc/footer.php'; ?>
