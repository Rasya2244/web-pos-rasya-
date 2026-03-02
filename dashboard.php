<?php
require 'config.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Ambil data user
$stmt = $pdo->prepare("SELECT username FROM users WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Hitung total produk
$stmt = $pdo->query("SELECT COUNT(*) as total FROM products");
$totalProduk = $stmt->fetch()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard - rasyaPOS</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h3 class="logo">🛒 rasyaPOS</h3>
        <ul>
            <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="products.php"><i class="fas fa-box"></i> Produk</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> Profil</a></li>
            <li><a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <div class="topbar">
            <h4>Selamat Datang, <?php echo htmlspecialchars($user['username']); ?> 👋</h4>
        </div>

        <div class="container-fluid mt-4">

            <div class="row">

                <div class="col-md-4">
                    <div class="dashboard-card bg-primary">
                        <div>
                            <h5>Total Produk</h5>
                            <h2><?php echo $totalProduk; ?></h2>
                        </div>
                        <i class="fas fa-box fa-3x"></i>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="dashboard-card bg-success">
                        <div>
                            <h5>Status Sistem</h5>
                            <h2>Aktif</h2>
                        </div>
                        <i class="fas fa-check-circle fa-3x"></i>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="dashboard-card bg-warning">
                        <div>
                            <h5>User Login</h5>
                            <h2>1</h2>
                        </div>
                        <i class="fas fa-user fa-3x"></i>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>