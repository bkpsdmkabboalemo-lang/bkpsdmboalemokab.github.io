<?php
require_once __DIR__ . '/../inc/db.php';
include __DIR__ . '/../inc/header.php';

// Cek koneksi dulu
if (!$conn) {
    die("Koneksi ke database gagal.");
}

// Ambil data Mars Korpri
$query = $conn->query("SELECT mars_korpri FROM profil LIMIT 1");

// Cek apakah query berhasil
if (!$query) {
    die("Query error: " . $conn->error);
}

$data = $query->fetch_assoc();
?>

<div class="container mt-5 mb-5">
    <h2 class="text-center mb-4">Mars Korpri</h2>

    <?php if (!empty($data['mars_korpri'])): ?>
        <p><?= nl2br(htmlspecialchars($data['mars_korpri'])) ?></p>
    <?php else: ?>
        <p>Data Mars Korpri belum tersedia.</p>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../inc/footer.php'; ?>
