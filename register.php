<?php
require 'config.php'; // Koneksi PDO

// Jika user sudah login, redirect ke dashboard
session_start();
if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validasi password dan email
    if($password !== $confirm_password){
        $error = "Password dan konfirmasi password tidak cocok!";
    } elseif(strlen($password) < 6){
        $error = "Password minimal 6 karakter!";
    } else {
        // Cek apakah email atau username sudah terdaftar
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? OR username=?");
        $stmt->execute([$email, $username]);
        if($stmt->fetch()){
            $error = "Email atau username sudah terdaftar!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Simpan ke database
            $stmt = $pdo->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
            $stmt->execute([$username, $email, $hashed_password]);

            $success = "Akun berhasil dibuat! Silahkan <a href='login.php'>login</a>.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Akun - rasyaPOS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Daftar Akun Baru</h2>

    <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <?php if($success) echo "<div class='alert alert-success'>$success</div>"; ?>

    <form method="POST" class="mt-3">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="mb-3">
            <input type="password" name="confirm_password" class="form-control" placeholder="Konfirmasi Password" required>
        </div>
        <button type="submit" class="btn btn-primary">Daftar</button>
        <a href="login.php" class="btn btn-link">Sudah punya akun? Login</a>
    </form>
</div>
</body>
</html>