<?php
require 'config.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $stmt = $pdo->prepare("UPDATE products SET nama=?, harga=?, stok=? WHERE id=?");
    $stmt->execute([$nama, $harga, $stok, $id]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow">
<div class="card-header bg-warning">Edit Produk</div>
<div class="card-body">

<form method="POST">
    <input type="text" name="nama" value="<?= $data['nama']; ?>" class="form-control mb-3">
    <input type="number" name="harga" value="<?= $data['harga']; ?>" class="form-control mb-3">
    <input type="number" name="stok" value="<?= $data['stok']; ?>" class="form-control mb-3">
    <button class="btn btn-warning">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

</div>
</div>
</div>

</body>
</html>