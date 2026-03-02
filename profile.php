<?php
require 'config.php';
require 'functions.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $stmt = $pdo->prepare("UPDATE users SET username=?, email=? WHERE id=?");
    $stmt->execute([$username,$email,$user_id]);
    $_SESSION['username'] = $username;
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Profil - rasyaPOS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<h2>Edit Profil</h2>
<form method="POST" class="mt-3">
    <div class="mb-3"><input type="text" name="username" class="form-control" value="<?= $user['username'] ?>" required></div>
    <div class="mb-3"><input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required></div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="dashboard.php" class="btn btn-secondary">Batal</a>
</form>
</div>
</body>
</html>