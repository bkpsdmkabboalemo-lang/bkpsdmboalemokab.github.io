<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Panggil koneksi database
require_once __DIR__ . '/../inc/db.php';

// Inisialisasi variabel error agar tidak undefined
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Query cek user
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    if (!$stmt) {
        die("Query error: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verifikasi password hash
        if (password_verify($password, $user['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_name'] = $user['username'];

            header("Location: dashboard_admin.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - BKPSDM Kab. Boalemo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
<!-- Favicon -->
<link rel="icon" href="http://localhost/bkpsdm/public/asset/img/logo_boalemo.png" type="image/png">


</head>
<body class="bg-success bg-opacity-10">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-4">

                <div class="text-center mb-3">
                    <!-- 🛡️ Gambar Logo Boalemo -->
                    <img src="../public/asset/img/logo_boalemo.png" 
         alt="Logo Boalemo" 
         style="width:90px; height:auto;">
    <h5 class="fw-bold text-success mt-2 mb-0">BKPSDM KABUPATEN BOALEMO</h5>
</div>
                <div class="card shadow border-0">
                    <div class="card-header bg-success text-white text-center">
                        <h5 class="mb-0">Login Admin</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Login</button>
                        </form>
                    </div>
                    <div class="card-footer text-center text-muted small">
                        &copy; <?= date('Y') ?> BKPSDM Kab. Boalemo
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
