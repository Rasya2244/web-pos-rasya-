<?php
require 'config.php';
require 'functions.php';
redirectIfNotLoggedIn();

// Tambah produk
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $stmt = $pdo->prepare("INSERT INTO products (name, price, stock) VALUES (?,?,?)");
    $stmt->execute([$name,$price,$stock]);
}

// Edit produk
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, stock=? WHERE id=?");
    $stmt->execute([$name,$price,$stock,$id]);
}

// Hapus produk
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
    $stmt->execute([$id]);
}

// Ambil semua produk
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Produk - rasyaPOS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<h2>Daftar Produk</h2>
<form method="POST" class="row g-3 mt-3 mb-3">
  <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="Nama Produk" required></div>
  <div class="col-md-3"><input type="number" step="0.01" name="price" class="form-control" placeholder="Harga" required></div>
  <div class="col-md-3"><input type="number" name="stock" class="form-control" placeholder="Stok" required></div>
  <div class="col-md-2"><button type="submit" name="add" class="btn btn-success w-100">Tambah</button></div>
</form>

<table class="table table-striped">
<tr><th>#</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
<?php foreach($products as $p): ?>
<tr>
<td><?= $p['id'] ?></td>
<td><?= $p['name'] ?></td>
<td><?= $p['price'] ?></td>
<td><?= $p['stock'] ?></td>
<td>
  <form method="POST" class="d-inline">
    <input type="hidden" name="id" value="<?= $p['id'] ?>">
    <input type="hidden" name="name" value="<?= $p['name'] ?>">
    <input type="hidden" name="price" value="<?= $p['price'] ?>">
    <input type="hidden" name="stock" value="<?= $p['stock'] ?>">
    <button type="submit" name="edit" class="btn btn-warning btn-sm">Edit</button>
  </form>
  <a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Hapus produk ini?')" class="btn btn-danger btn-sm">Hapus</a>
</td>
</tr>
<?php endforeach; ?>
</table>

<a href="dashboard.php" class="btn btn-secondary">Kembali Dashboard</a>
</div>
</body>
</html>