<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - BKPSDM Kab. Boalemo' : 'BKPSDM Admin'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Favicon -->
<link rel="icon" href="http://localhost/bkpsdm/public/asset/img/logo_boalemo.png" type="image/png">
    <style>
        
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
        }
    </style>


</head>
<body>

<!-- ====== HEADER / NAVBAR ====== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard_admin.php">BKPSDM Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link<?= basename($_SERVER['PHP_SELF']) == 'dashboard_admin.php' ? ' active' : '' ?>" href="dashboard_admin.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link<?= basename($_SERVER['PHP_SELF']) == 'news_crud.php' ? ' active' : '' ?>" href="news_crud.php">Kelola Berita</a></li>
                <li class="nav-item"><a class="nav-link<?= basename($_SERVER['PHP_SELF']) == 'pengumuman_crud.php' ? ' active' : '' ?>" href="pengumuman_crud.php">Kelola Pengumuman</a></li>
                <li class="nav-item"><a class="nav-link<?= basename($_SERVER['PHP_SELF']) == 'regulasi_crud.php' ? ' active' : '' ?>" href="regulasi_crud.php">Kelola Regulasi</a></li>
                <li class="nav-item"><a class="nav-link<?= basename($_SERVER['PHP_SELF']) == 'profil_crud.php' ? ' active' : '' ?>" href="profil_crud.php">Profil Instansi</a></li>
                <li class="nav-item"><a class="nav-link text-warning" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-4">
