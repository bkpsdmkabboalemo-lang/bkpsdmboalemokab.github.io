<?php
include '../includes/db.php';
include '../includes/header.php';

// Ambil data dari tabel profil
$query = mysqli_query($koneksi, "SELECT * FROM profil WHERE id = 1");
$data = mysqli_fetch_assoc($query);
?>

<div class="container mt-5 mb-5">
    <h2 class="text-center mb-4">Profil BKPSDM Kabupaten Boalemo</h2>

    <!-- Navigasi Tab -->
    <ul class="nav nav-tabs justify-content-center" id="profilTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" id="visi-tab" data-bs-toggle="tab" data-bs-target="#visi" type="button" role="tab">Visi & Misi</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="struktur-tab" data-bs-toggle="tab" data-bs-target="#struktur" type="button" role="tab">Struktur Organisasi</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="mars-tab" data-bs-toggle="tab" data-bs-target="#mars" type="button" role="tab">Mars Korpri</button>
        </li>
    </ul>

    <!-- Isi Tab -->
    <div class="tab-content p-4 shadow bg-white rounded-bottom" id="profilTabContent">
        <div class="tab-pane fade show active" id="visi" role="tabpanel">
            <h4>Visi</h4>
            <p><?php echo nl2br($data['visi']); ?></p>
            <h4 class="mt-4">Misi</h4>
            <p><?php echo nl2br($data['misi']); ?></p>
        </div>

        <div class="tab-pane fade" id="struktur" role="tabpanel">
            <h4>Struktur Organisasi</h4>
            <p><?php echo nl2br($data['struktur']); ?></p>
        </div>

        <div class="tab-pane fade" id="mars" role="tabpanel">
            <h4>Mars Korpri</h4>
            <p><?php echo nl2br($data['mars']); ?></p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
