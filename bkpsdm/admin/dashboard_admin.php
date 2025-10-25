<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../inc/db.php';

// Hitung jumlah data untuk statistik
$berita = $conn->query("SELECT COUNT(*) as jml FROM berita")->fetch_assoc()['jml'];
$pengumuman = $conn->query("SELECT COUNT(*) as jml FROM pengumuman")->fetch_assoc()['jml'];
$regulasi = $conn->query("SELECT COUNT(*) as jml FROM regulasi")->fetch_assoc()['jml'];
$profil = $conn->query("SELECT COUNT(*) as jml FROM profil")->fetch_assoc()['jml'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - BKPSDM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Favicon -->
<link rel="icon" href="http://localhost/bkpsdm/public/asset/img/logo_boalemo.png" type="image/png">

    <style>
        body {
            background: #f5f6f8;
        }
        .sidebar {
            height: 100vh;
            background-color: #0d5c3d;
            color: #fff;
            position: fixed;
            width: 230px;
            padding-top: 20px;
        }
        .sidebar img {
            width: 80px;
            display: block;
            margin: 0 auto 10px;
        }
        .sidebar h5 {
            text-align: center;
            font-weight: bold;
            color: #fff;
            margin-bottom: 30px;
        }
        .sidebar a {
            color: #fff;
            display: block;
            padding: 10px 20px;
            text-decoration: none;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #198754;
            text-decoration: none;
        }
        .content {
            margin-left: 230px;
            padding: 20px;
        }
        .card-stats {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .card-stats:hover {
            transform: translateY(-3px);
        }
    </style>

    
</head>
<body>
<div class="sidebar">
    <!-- 🔰 Tambahkan logo Boalemo di sini -->
    <img src="../public/asset/img/logo_boalemo.png" alt="Logo Boalemo">
    <h5>BKPSDM BOALEMO</h5>

    <a href="dashboard_admin.php" class="active">🏠 Dashboard</a>
    <a href="news_crud.php">📰 Kelola Berita</a>
    <a href="pengumuman_crud.php">📢 Kelola Pengumuman</a>
    <a href="regulasi_crud.php">📘 Kelola Regulasi</a>
    <a href="profil_crud.php">🏛 Profil Instansi</a>
    <hr>
    <a href="logout.php" class="text-danger">🚪 Logout</a>
</div>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">📊 Dashboard Admin</h4>
        <div>👋 Halo, <strong>admin</strong></div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card card-stats text-center border-success">
                <div class="card-body">
                    <h5 class="text-success">Berita</h5>
                    <h2><?= $berita ?></h2>
                    <a href="news_crud.php" class="btn btn-outline-success btn-sm">Kelola</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-stats text-center border-primary">
                <div class="card-body">
                    <h5 class="text-primary">Pengumuman</h5>
                    <h2><?= $pengumuman ?></h2>
                    <a href="pengumuman_crud.php" class="btn btn-outline-primary btn-sm">Kelola</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-stats text-center border-warning">
                <div class="card-body">
                    <h5 class="text-warning">Regulasi</h5>
                    <h2><?= $regulasi ?></h2>
                    <a href="regulasi_crud.php" class="btn btn-outline-warning btn-sm">Kelola</a>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center mt-4 text-muted small">
        © 2025 BKPSDM Kabupaten Boalemo. Semua hak dilindungi.
    </footer>
</div>
</body>
</html>
