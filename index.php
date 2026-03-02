<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>rasyaPOS - Sistem Point of Sale Modern</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">
        <i class="fas fa-cash-register"></i> rasyaPOS
    </a>
    <div>
      <?php if(isset($_SESSION['user_id'])): ?>
        <a href="dashboard.php" class="btn btn-success">Dashboard</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-outline-light me-2">Login</a>
        <a href="register.php" class="btn btn-light">Daftar</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container text-center text-white">
        <h1 class="hero-title">Sistem Kasir Modern & Mudah Digunakan</h1>
        <p class="hero-subtitle">
            Kelola produk, transaksi, dan laporan penjualan dengan cepat menggunakan rasyaPOS.
        </p>

        <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="btn btn-hero btn-lg mt-3">
                <i class="fas fa-rocket"></i> Mulai Sekarang
            </a>
        <?php endif; ?>
    </div>
</section>

<!-- FITUR -->
<section class="features-section py-5">
    <div class="container">
        <div class="row text-center">

            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <i class="fas fa-box fa-3x mb-3 text-primary"></i>
                    <h5>Manajemen Produk</h5>
                    <p>Tambah, ubah, dan hapus produk dengan sistem CRUD yang aman.</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <i class="fas fa-lock fa-3x mb-3 text-success"></i>
                    <h5>Sistem Login Aman</h5>
                    <p>Password terenkripsi dengan hashing dan session aman.</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <i class="fas fa-chart-line fa-3x mb-3 text-warning"></i>
                    <h5>Dashboard Interaktif</h5>
                    <p>Tampilan statistik modern dan responsif untuk kemudahan monitoring.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer text-center text-white py-3">
    <div class="container">
        © <?php echo date('Y'); ?> rasyaPOS - Sistem Point of Sale | Tugas Akhir
    </div>
</footer>

</body>
</html>